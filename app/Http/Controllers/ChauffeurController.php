<?php

namespace App\Http\Controllers;

use App\Models\HeureTravail;
use App\Models\Planning;
use App\Models\Reclamation;
use App\Models\Transports;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChauffeurController extends Controller
{
    private function parseTrajet($rawTrajet): array
    {
        $data = is_string($rawTrajet) ? json_decode($rawTrajet, true) : $rawTrajet;
        if (is_string($data)) {
            $data = json_decode($data, true);
        }
        if (!is_array($data)) {
            return [];
        }

        if (isset($data['type']) && $data['type'] === 'Feature' && isset($data['geometry'])) {
            $data = $data['geometry'];
        }
        if (isset($data['type']) && $data['type'] === 'LineString' && isset($data['coordinates']) && is_array($data['coordinates'])) {
            $pts = [];
            foreach ($data['coordinates'] as $coord) {
                if (is_array($coord) && count($coord) >= 2 && is_numeric($coord[0]) && is_numeric($coord[1])) {
                    $pts[] = [(float) $coord[1], (float) $coord[0]];
                }
            }
            return $pts;
        }

        $pts = [];
        foreach ($data as $point) {
            if (is_array($point) && count($point) >= 2 && is_numeric($point[0]) && is_numeric($point[1])) {
                $lat = (float) $point[0];
                $lng = (float) $point[1];
                if ($lat < 0 && $lng > 0) {
                    [$lat, $lng] = [$lng, $lat];
                }
                $pts[] = [$lat, $lng];
            } elseif (is_array($point) && isset($point['lat'], $point['lng']) && is_numeric($point['lat']) && is_numeric($point['lng'])) {
                $pts[] = [(float) $point['lat'], (float) $point['lng']];
            }
        }

        return $pts;
    }

    public function index(Request $request)
    {
        $chauffeurs = DB::table('chauffeurs')->get();

        $chauffeurId = $request->input('chauffeur_id')
            ?? ($chauffeurs->first()->id ?? 1);

        $chauffeur = $chauffeurs->firstWhere('id', $chauffeurId) ?? $chauffeurs->first();

        $plannings = Planning::with('transport')
            ->where('chauffeur_id', $chauffeurId)
            ->orderByDesc('date_service')
            ->get();

        // Temps planifié / à travailler (calculé à partir de heure_debut et heure_fin dans plannings)
        $heuresPlanifiees = 0.0;
        foreach ($plannings as $p) {
            if (!empty($p->heure_debut) && !empty($p->heure_fin)) {
                $debut = strtotime($p->heure_debut);
                $fin = strtotime($p->heure_fin);
                if ($fin > $debut) {
                    $heuresPlanifiees += ($fin - $debut) / 3600;
                }
            }
        }

        $trajets = Transports::where('chauffeurs_id', $chauffeurId)->get();
        if ($trajets->isEmpty()) {
            $trajets = Transports::all();
        }

        $trajetsFormates = $trajets->map(function ($t) {
            return [
                'id'                    => $t->id,
                'code'                  => $t->code ?? ('#' . $t->id),
                'type'                  => $t->type ?? 'Transport',
                'ligne'                 => $t->ligne ?? 'Ligne non définie',
                'localisation_actuelle' => $t->localisation_actuelle ?? 'Casablanca',
                'etat_service'          => $t->etat_service ?? 'En service',
                'trajet'                => $this->parseTrajet($t->map_trajet ?? null),
            ];
        })->values();

        $heures = HeureTravail::where('chauffeur_id', $chauffeurId)
            ->orderByDesc('date_travail')
            ->get();

        $heuresNormales = (float) $heures->sum('heures_normales');
        $heuresSupplementaires = (float) $heures->sum('heures_supplementaires');
        $totalHeuresTravaillees = $heuresNormales + $heuresSupplementaires;
        $salaireEstime = (float) $heures->sum('salaire_estime');

        $reclamations = Reclamation::where('chauffeur_id', $chauffeurId)
            ->latest()
            ->get();

        return view('chauffeur', compact(
            'chauffeurs',
            'chauffeur',
            'chauffeurId',
            'plannings',
            'heuresPlanifiees',
            'trajets',
            'trajetsFormates',
            'heures',
            'heuresNormales',
            'heuresSupplementaires',
            'totalHeuresTravaillees',
            'salaireEstime',
            'reclamations'
        ));
    }

    public function storeReclamation(Request $request)
    {
        $validated = $request->validate([
            'chauffeur_id' => ['required'],
            'transport_id' => ['nullable'],
            'objet'        => ['required', 'string', 'max:255'],
            'description'  => ['required', 'string'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('reclamations', 'public');
        }

        Reclamation::create([
            'chauffeur_id' => $validated['chauffeur_id'],
            'transport_id' => $validated['transport_id'] ?: null,
            'objet'        => $validated['objet'],
            'description'  => $validated['description'],
            'image_path'   => $imagePath,
            'etat'         => 'En attente',
        ]);

        return redirect()
            ->route('chauffeur.index', ['chauffeur_id' => $validated['chauffeur_id']])
            ->with('success', 'Réclamation enregistrée avec succès.');
    }
}