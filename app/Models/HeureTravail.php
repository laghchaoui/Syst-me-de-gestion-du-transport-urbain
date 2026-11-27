<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeureTravail extends Model
{
    protected $table = 'heures_travail';

    protected $fillable = [
        'chauffeur_id',
        'date_travail',
        'heures_normales',
        'heures_supplementaires',
        'taux_horaire',
        'salaire_estime',
    ];
}