<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\Transports;
use App\Models\Users;

class AdminController extends Controller
{
     public function index()
    {
        $transports = Transports::all();
        $users = Users::all();

        return view('admin', compact('transports','users'));
    }

    public function ajouterTransport(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:transports,code',
            'type' => 'required|in:Tramway,Busway,Casabus',
            'ligne' => 'required|string',
            'capacite' => 'required|integer|min:1',
            'localisation_actuelle' => 'required|string',
            'etat_service' => 'required|in:En service,En maintenance,Hors service',
        ]);

        Transports::create($validated);

        return redirect()
            ->route('admin')
            ->with('success', 'Véhicule ajouté avec succès !');
    }

    public function modifierTransport(Request $request, $id)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:transports,code,' . $id,
            'type' => 'required|in:Tramway,Busway,Casabus',
            'ligne' => 'required|string',
            'capacite' => 'required|integer|min:1',
            'localisation_actuelle' => 'required|string',
            'etat_service' => 'required|in:En service,En maintenance,Hors service',
        ]);

        $transport = Transports::findOrFail($id);
        $transport->update($validated);

        return redirect()
            ->route('admin')
            ->with('success', 'Véhicule modifié avec succès !');
    }



    public function ajouterUtilisateur(Request $request)
    {
        $validated = $request->validate([
            'matricule' => 'required|string|unique:users,matricule', // Correspond à name="identifiant"
            'nom'         => 'required|string|max:255',
            'prenom'      => 'required|string|max:255',
            'gmail'       => 'required|email|unique:users,gmail',       // Correspond à name="email"
            'role'        => 'required|string',
            'password'    => 'required|string|min:6',
        ]);

        Users::create([
            'matricule' => $validated['matricule'],
            'nom'        => $validated['nom'],
            'prenom'        => $validated['prenom'],
            'gmail'       => $validated['gmail'],
            'role'        => $validated['role'],
            'password'    => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin')->with('success', 'Utilisateur ajouté avec succès !');
    }

    public function modifierUtilisateur(Request $request, $id)
    {
        $user = Users::findOrFail($id);

        $validated = $request->validate([
            'matricule' => 'required|string|unique:users,matricule,' . $id,
            'nom'       => 'required|string|max:255',
            'prenom'    => 'required|string|max:255',
            'gmail'     => 'required|email|unique:users,gmail,' . $id,
            'role'      => 'required|string',
            'password'  => 'nullable|string|min:6',
        ]);

        $user->matricule = $validated['matricule'];
        $user->nom = $validated['nom'];
        $user->prenom = $validated['prenom'];
        $user->gmail = $validated['gmail'];
        $user->role = $validated['role'];

        // Mettre à jour le mot de passe seulement s'il a été rempli
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin')->with('success', 'Utilisateur modifié avec succès !');
    }
}
