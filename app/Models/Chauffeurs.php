<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chauffeurs extends Model
{
    protected $table = 'chauffeurs';
    protected $fillable = [
        'matricule',
        'nom',
        'prenom',
        'gmail',
        'password',
        'bus_assigne',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
