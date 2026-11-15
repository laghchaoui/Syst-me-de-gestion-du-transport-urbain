<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transports extends Model
{
    protected $table = 'transports';

    protected $fillable = [
        'code',
        'type',
        'ligne',
        'capacite',
        'localisation_actuelle',
        'etat_service'
    ];
}
