<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\Transports;
use App\Models\Chauffeurs;

class ResponsableTransportController extends Controller
{
   public function index()
    {
        $transports = Transports::all();
        $chauffeurs = Chauffeurs::all();
        return view('responsableTransport', compact('transports','chauffeurs'));
    }

    public function ajouterChauffeur(Request $request)
    {
        $validated = $request->validate([
            'matricule' => 'required|string|unique:users,matricule',
            'nom'       => 'required|string|max:255',
            'prenom'    => 'required|string|max:255',
            'gmail'     => 'required|email|unique:users,gmail',
            'password'  => 'required|string|min:6',
        ]);

        Chauffeurs::create([
            'matricule' => $validated['matricule'],
            'nom'       => $validated['nom'],
            'prenom'    => $validated['prenom'],
            'gmail'     => $validated['gmail'],
            'password'  => Hash::make($validated['password']),
        ]);

        return redirect()->route('responsableTransport')->with('success', 'Chauffeur embauché avec succès !');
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

        return redirect()->route('responsableTransport')->with('success', 'Informations du chauffeur modifiées avec succès !');
    }

    public function assignerBus(Request $request, $id)
    {
        $request->validate([
            'bus_id' => 'required|exists:transports,id',
        ]);

        $transport = Transports::findOrFail($request->bus_id);

        if ($transport->etat_service !== 'En service') {
            return redirect()->route('responsable.dashboard')
                ->withErrors(['bus_id' => 'Seuls les véhicules "En service" peuvent être assignés.']);
        }

        $chauffeur = Chauffeurs::findOrFail($id);

        // Si ce bus était déjà assigné à un autre chauffeur, on libère l'ancien chauffeur
        if ($transport->chauffeurs_id && $transport->chauffeurs_id != $chauffeur->id) {
            Chauffeurs::where('id', $transport->chauffeurs_id)
                ->where('bus_assigne', $transport->id)
                ->update(['bus_assigne' => null]);
        }

        // 1. Dans la table chauffeurs : stocker l'ID du transport dans bus_assigne
        $chauffeur->update([
            'bus_assigne' => $transport->id,
        ]);

        // 2. Dans la table transports : stocker l'ID du chauffeur dans chauffeurs_id
        $transport->update([
            'chauffeurs_id' => $chauffeur->id,
        ]);

        return redirect()->route('responsableTransport')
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

        // Nettoyage : s'assurer que chaque point est bien [lat, lng] en float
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
}