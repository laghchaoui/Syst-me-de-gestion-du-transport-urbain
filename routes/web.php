<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransportController;
use App\Models\Transports;

Route::get('/', function () {
    return view('index');
});

Route::get('adminlogin', function(){
    return view("adminLogin");
})->name("adminLogin");

Route::get('admin', [AdminController::class, 'index'])->name("admin");
Route::post('admin/transports', [AdminController::class, 'ajouterTransport'])->name('transports.ajouterTransport');
Route::put('admin/transports/{id}', [AdminController::class, 'modifierTransport'])->name('transports.modifierTransport');

Route::post('admin/users', [AdminController::class, 'ajouterUtilisateur'])->name('users.ajouterUtilisateur');
Route::put('admin/users/{id}', [AdminController::class, 'modifierUtilisateur'])->name('users.modifierUtilisateur');