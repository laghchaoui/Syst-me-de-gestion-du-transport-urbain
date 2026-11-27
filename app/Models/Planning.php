<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Planning extends Model
{
    protected $table = 'plannings';

    protected $fillable = [
        'chauffeur_id',
        'transport_id',
        'date_service',
        'heure_debut',
        'heure_fin',
        'statut',
    ];

    public function transport()
    {
        return $this->belongsTo(Transports::class, 'transport_id');
    }
}