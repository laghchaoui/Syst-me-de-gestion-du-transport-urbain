<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ResponsableTransportController;
use App\Http\Controllers\ChauffeurController;
use App\Http\Controllers\TransportController;
use Illuminate\Support\Facades\Route;

// Espace Voyageur
Route::get('/', [TransportController::class, 'index'])->name('home');

// Connexion Admin / Responsable
Route::get('adminlogin', function () {
    return view("adminLogin");
})->name("adminLogin");

// Espace Admin
Route::get('admin', [AdminController::class, 'index'])->name("admin");
Route::post('admin/transports', [AdminController::class, 'ajouterTransport'])->name('transports.ajouterTransport');
Route::put('admin/transports/{id}', [AdminController::class, 'modifierTransport'])->name('transports.modifierTransport');

Route::post('admin/users', [AdminController::class, 'ajouterUtilisateur'])->name('users.ajouterUtilisateur');
Route::put('admin/users/{id}', [AdminController::class, 'modifierUtilisateur'])->name('users.modifierUtilisateur');

// Espace Responsable Transport
Route::get('/responsable/dashboard', [ResponsableTransportController::class, 'index'])->name('responsableTransport');
Route::post('/responsable/chauffeurs', [ResponsableTransportController::class, 'ajouterChauffeur'])->name('responsable.ajouterChauffeur');
Route::put('/responsable/chauffeurs/{id}', [ResponsableTransportController::class, 'modifierChauffeur'])->name('responsable.modifierChauffeur');
Route::put('/responsable/chauffeurs/{id}/assigner', [ResponsableTransportController::class, 'assignerBus'])->name('responsable.assignerBus');

// Enregistrement du tracé de la carte pour un véhicule (Bus / Busway / Tramway)
Route::put('/responsable/transports/{id}/trajet', [ResponsableTransportController::class, 'enregistrerTrajet'])->name('responsable.enregistrerTrajet');

// Heures de travail, réclamations et chat côté Responsable
Route::post('/responsable/heures', [ResponsableTransportController::class, 'storeHeuresTravail'])->name('responsable.heures.store');
Route::post('/responsable/heures/{id}/valider', [ResponsableTransportController::class, 'validerHeures'])->name('responsable.heures.valider');
Route::put('/responsable/reclamations/{id}', [ResponsableTransportController::class, 'updateReclamation'])->name('responsable.reclamations.update');
Route::post('/responsable/messages', [ResponsableTransportController::class, 'envoyerMessage'])->name('responsable.messages.store');

// Espace Chauffeur
Route::get('/chauffeur', [ChauffeurController::class, 'index'])->name('chauffeur.index');
Route::post('/chauffeur/reclamations', [ChauffeurController::class, 'storeReclamation'])->name('chauffeur.reclamations.store');
Route::post('/chauffeur/heures/{id}/confirmer', [ChauffeurController::class, 'confirmerHeures'])->name('chauffeur.heures.confirmer');
Route::post('/chauffeur/messages', [ChauffeurController::class, 'envoyerMessage'])->name('chauffeur.messages.store');