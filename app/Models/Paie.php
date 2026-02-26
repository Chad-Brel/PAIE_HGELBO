<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paie extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'mois',
        'annee',
        'salaire_brut',
        'total_primes_imposables',
        'total_primes_non_imposables',
        'total_gains',
        'total_retenues',
        'net_a_payer',
        'net_arrondi',
        'rappel_salaire',
    ];

    public function         agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function details()
    {
        return $this->hasMany(DetailPaie::class);
    }

    public function cotisation()
    {
        return $this->hasOne(Cotisation::class);
    }
}
