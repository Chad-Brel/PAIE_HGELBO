<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Remuneration extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'mois',
        'annee',
        'salaire_base',

        'prime_sujestion',
        'prime_panier',
        'indemnite_interieur',
        'prime_risque',
        'prime_anciennete',

        'brut',
        'cnss',
        'irpp',
        'tus',
        'net',
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}