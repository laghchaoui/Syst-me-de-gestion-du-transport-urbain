<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transports extends Model
{
    protected $table = 'transports';

    protected $fillable = [
        'chauffeurs_id',
        'code',
        'type',
        'ligne',
        'capacite',
        'localisation_actuelle',
        'etat_service',
        'map_trajet'
    ];
    public function chauffeur()
    {
        return $this->belongsTo(Chauffeurs::class, 'chauffeurs_id');
    }
}
