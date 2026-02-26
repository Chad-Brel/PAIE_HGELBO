<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contrat extends Model
{
    protected $fillable = [
        'agent_id',
        'type_contrat',
        'date_debut',
        'date_fin',
        'statut',
        'numero_decision'
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}