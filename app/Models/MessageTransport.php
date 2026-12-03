<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageTransport extends Model
{
    protected $table = 'messages_transport';

    protected $fillable = [
        'expediteur_type',
        'expediteur_id',
        'destinataire_type',
        'destinataire_id',
        'contenu',
    ];
}