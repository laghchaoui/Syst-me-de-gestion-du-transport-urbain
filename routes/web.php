<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ResponsableTransportController;
use App\Http\Controllers\ChauffeurController;
use App\Http\Controllers\TransportController;
use Illuminate\Support\Facades\Route;


Route::get('/', [TransportController::class, 'index'])->name('home');

Route::get('adminlogin', function(){return view("adminLogin");})->name("adminLogin");


Route::get('admin', [AdminController::class, 'index'])->name("admin");
Route::post('admin/transports', [AdminController::class, 'ajouterTransport'])->name('transports.ajouterTransport');
Route::put('admin/transports/{id}', [AdminController::class, 'modifierTransport'])->name('transports.modifierTransport');

Route::post('admin/users', [AdminController::class, 'ajouterUtilisateur'])->name('users.ajouterUtilisateur');
Route::put('admin/users/{id}', [AdminController::class, 'modifierUtilisateur'])->name('users.modifierUtilisateur');

Route::get('/responsable/dashboard', [ResponsableTransportController::class, 'index'])->name('responsableTransport');
Route::post('/responsable/chauffeurs', [ResponsableTransportController::class, 'ajouterChauffeur'])->name('responsable.ajouterChauffeur');
Route::put('/responsable/chauffeurs/{id}', [ResponsableTransportController::class, 'modifierChauffeur'])->name('responsable.modifierChauffeur');
Route::put('/responsable/chauffeurs/{id}/assigner', [ResponsableTransportController::class, 'assignerBus'])->name('responsable.assignerBus');

// Enregistrement du trace de la carte pour un vehicule (Bus / Busway / Tramway)
Route::put('/responsable/transports/{id}/trajet', [ResponsableTransportController::class, 'enregistrerTrajet'])->name('responsable.enregistrerTrajet');

//chauffeur
Route::get('/chauffeur', [ChauffeurController::class, 'index'])->name('chauffeur.index');
Route::post('/chauffeur/reclamations', [ChauffeurController::class, 'storeReclamation'])->name('chauffeur.reclamations.store');