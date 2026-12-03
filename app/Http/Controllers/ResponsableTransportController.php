<?php

namespace App\Http\Controllers;

use App\Models\Chauffeurs;
use App\Models\HeureTravail;
use App\Models\MessageTransport;
use App\Models\Reclamation;
use App\Models\Transports;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ResponsableTransportController extends Controller
{
    public function index()
    {
        $transports = Transports::all();
        $chauffeurs = Chauffeurs::all();
        $heuresTravail = HeureTravail::orderByDesc('date_travail')->get();
        $reclamations = Reclamation::latest()->get();
        $messages = MessageTransport::orderBy('id')->get();
        $responsableActifId = auth()->id() ?? 1;

        $statsTransports = [
            'en_service'     => $transports->where('etat_service', 'En service')->count(),
            'en_maintenance' => $transports->where('etat_service', 'En maintenance')->count(),
            'arret'          => $transports->whereNotIn('etat_service', ['En service', 'En maintenance'])->count(),
        ];

        $heuresParChauffeur = $chauffeurs->map(function ($c) use ($heuresTravail) {
            $items = $heuresTravail->where('chauffeur_id', $c->id);
            $heures = (float) $items->sum('heures_normales') + (float) $items->sum('heures_supplementaires');
            $salaire = (float) ($c->salaire_total ?? $items->where('statut_responsable', 'Confirmé')->sum('salaire_estime'));

            return [
                'nom'     => trim(($c->nom ?? '') . ' ' . ($c->prenom ?? '')) ?: ('Chauffeur #' . $c->id),
                'heures'  => round($heures, 2),
                'salaire' => round($salaire, 2),
            ];
        })->values();

        return view('responsableTransport', compact(
            'transports',
            'chauffeurs',
            'heuresTravail',
            'reclamations',
            'messages',
            'responsableActifId',
            'statsTransports',
            'heuresParChauffeur'
        ));
    }

    public function ajouterChauffeur(Request $request)
    {
        $validated = $request->validate([
            'matricule' => 'required|string|unique:chauffeurs,matricule',
            'nom'       => 'required|string|max:255',
            'prenom'    => 'required|string|max:255',
            'gmail'     => 'required|email|unique:chauffeurs,gmail',
            'password'  => 'required|string|min:6',
        ]);

        Chauffeurs::create([
            'matricule' => $validated['matricule'],
            'nom'       => $validated['nom'],
            'prenom'    => $validated['prenom'],
            'gmail'     => $validated['gmail'],
            'password'  => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('responsableTransport', ['tab' => 'chauffeurs'])
            ->with('success', 'Chauffeur embauché avec succès !');
    }

    public function modifierChauffeur(Request $request, $id)
    {
        $chauffeur = Chauffeurs::findOrFail($id);

        $validated = $request->validate([
            'matricule' => 'required|string|unique:chauffeurs,matricule,' . $id,
            'nom'       => 'required|string|max:255',
            'prenom'    => 'required|string|max:255',
            'gmail'     => 'required|email|unique:chauffeurs,gmail,' . $id,
            'password'  => 'nullable|string|min:6',
        ]);

        $data = [
            'matricule' => $validated['matricule'],
            'nom'       => $validated['nom'],
            'prenom'    => $validated['prenom'],
            'gmail'     => $validated['gmail'],
        ];

        if (!empty($request->password)) {
            $data['password'] = Hash::make($request->password);
        }

        $chauffeur->update($data);

        return redirect()
            ->route('responsableTransport', ['tab' => 'chauffeurs'])
            ->with('success', 'Informations du chauffeur modifiées avec succès !');
    }

    public function assignerBus(Request $request, $id)
    {
        $request->validate([
            'bus_id' => 'required|exists:transports,id',
        ]);

        $transport = Transports::findOrFail($request->bus_id);

        if ($transport->etat_service !== 'En service') {
            return redirect()
                ->route('responsableTransport', ['tab' => 'chauffeurs'])
                ->withErrors(['bus_id' => 'Seuls les véhicules "En service" peuvent être assignés.']);
        }

        $chauffeur = Chauffeurs::findOrFail($id);

        if ($transport->chauffeurs_id && $transport->chauffeurs_id != $chauffeur->id) {
            Chauffeurs::where('id', $transport->chauffeurs_id)
                ->where('bus_assigne', $transport->id)
                ->update(['bus_assigne' => null]);
        }

        $chauffeur->update([
            'bus_assigne' => $transport->id,
        ]);

        $transport->update([
            'chauffeurs_id' => $chauffeur->id,
        ]);

        return redirect()
            ->route('responsableTransport', ['tab' => 'chauffeurs'])
            ->with('success', 'Bus (' . $transport->code . ') assigné à ' . $chauffeur->nom . ' ' . $chauffeur->prenom . ' avec succès !');
    }

    public function enregistrerTrajet(Request $request, $id)
    {
        $validated = $request->validate([
            'map_trajet' => 'required|string',
        ]);

        $points = json_decode($validated['map_trajet'], true);

        if (!is_array($points) || count($points) < 2) {
            return redirect()->route('responsableTransport')
                ->withErrors(['map_trajet' => 'Veuillez cliquer sur au moins 2 points sur la carte pour tracer une ligne.']);
        }

        $cleanPoints = [];
        foreach ($points as $pt) {
            if (is_array($pt) && count($pt) >= 2 && is_numeric($pt[0]) && is_numeric($pt[1])) {
                $cleanPoints[] = [(float) $pt[0], (float) $pt[1]];
            }
        }

        if (count($cleanPoints) < 2) {
            return redirect()->route('responsableTransport')
                ->withErrors(['map_trajet' => 'Les coordonnées tracées sont invalides.']);
        }

        $transport = Transports::findOrFail($id);
        $transport->update([
            'map_trajet' => json_encode($cleanPoints),
        ]);

        return redirect()->route('responsableTransport')
            ->with('success', 'Trajet enregistré avec succès pour le véhicule ' . $transport->code . ' !');
    }

    public function storeHeuresTravail(Request $request)
    {
        $validated = $request->validate([
            'chauffeur_id'           => ['required', 'exists:chauffeurs,id'],
            'date_travail'           => ['required', 'date'],
            'heures_normales'        => ['required', 'numeric', 'min:0'],
            'heures_supplementaires' => ['nullable', 'numeric', 'min:0'],
            'taux_horaire'           => ['required', 'numeric', 'min:0'],
        ]);

        $heuresSup = (float) ($validated['heures_supplementaires'] ?? 0);
        $salaireEstime = ((float) $validated['heures_normales'] + $heuresSup) * (float) $validated['taux_horaire'];

        HeureTravail::create([
            'chauffeur_id'           => $validated['chauffeur_id'],
            'date_travail'           => $validated['date_travail'],
            'heures_normales'        => $validated['heures_normales'],
            'heures_supplementaires' => $heuresSup,
            'taux_horaire'           => $validated['taux_horaire'],
            'salaire_estime'         => $salaireEstime,
            'statut_chauffeur'       => 'En attente',
            'statut_responsable'     => 'En attente',
        ]);

        return redirect()
            ->route('responsableTransport', ['tab' => 'heures'])
            ->with('success', 'Heures de travail affectées au chauffeur avec succès.');
    }

    public function validerHeures(Request $request, $id)
    {
        $validated = $request->validate([
            'action' => ['required', 'in:confirmer,annuler'],
        ]);

        $heure = HeureTravail::findOrFail($id);
        $ancienStatut = $heure->statut_responsable;

        if ($validated['action'] === 'confirmer') {
            $heure->update([
                'statut_responsable'      => 'Confirmé',
                'confirme_responsable_at' => now(),
            ]);

            if ($ancienStatut !== 'Confirmé') {
                DB::table('chauffeurs')
                    ->where('id', $heure->chauffeur_id)
                    ->increment('salaire_total', (float) $heure->salaire_estime);
            }

            $message = 'Heures confirmées et salaire ajouté au salaire total du chauffeur.';
        } else {
            if ($ancienStatut === 'Confirmé') {
                DB::table('chauffeurs')
                    ->where('id', $heure->chauffeur_id)
                    ->decrement('salaire_total', (float) $heure->salaire_estime);
            }

            $heure->update([
                'statut_responsable'      => 'Annulé',
                'confirme_responsable_at' => now(),
            ]);

            $message = 'Confirmation des heures annulée.';
        }

        return redirect()
            ->route('responsableTransport', ['tab' => 'heures'])
            ->with('success', $message);
    }

    public function updateReclamation(Request $request, $id)
    {
        $validated = $request->validate([
            'etat'          => ['required', 'string', 'max:100'],
            'reponse_admin' => ['nullable', 'string'],
        ]);

        $reclamation = Reclamation::findOrFail($id);
        $reclamation->update([
            'etat'          => $validated['etat'],
            'reponse_admin' => $validated['reponse_admin'] ?? null,
        ]);

        return redirect()
            ->route('responsableTransport', ['tab' => 'reclamations'])
            ->with('success', 'La réclamation a été mise à jour.');
    }

    public function envoyerMessage(Request $request)
    {
        $validated = $request->validate([
            'expediteur_id'   => ['required'],
            'destinataire_id' => ['required'],
            'contenu'         => ['required', 'string'],
        ]);

        MessageTransport::create([
            'expediteur_type'   => 'responsable',
            'expediteur_id'     => $validated['expediteur_id'],
            'destinataire_type' => 'chauffeur',
            'destinataire_id'   => $validated['destinataire_id'],
            'contenu'           => $validated['contenu'],
        ]);

        return redirect()
            ->route('responsableTransport', [
                'tab' => 'chat',
                'chauffeur_chat_id' => $validated['destinataire_id'],
            ])
            ->with('success', 'Message envoyé au chauffeur.');
    }
}