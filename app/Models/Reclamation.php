<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reclamation extends Model
{
    protected $table = 'reclamations';

    protected $fillable = [
        'chauffeur_id',
        'transport_id',
        'objet',
        'description',
        'image_path',
        'etat',
        'reponse_admin',
    ];
}