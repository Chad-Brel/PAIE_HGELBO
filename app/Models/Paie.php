<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paie extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'mois',
        'annee',

        // GAINS
        'salaire_base',
        'total_primes',
        'total_indemnites',
        'salaire_brut',
        'total_gains',

        // RETENUES
        'cnss',
        'ramu',
        'irpp',
        'total_retenues',

        // NET
        'net_a_payer',
    ];

    protected $casts = [
        'salaire_base'     => 'float',
        'total_primes'     => 'float',
        'total_indemnites' => 'float',
        'salaire_brut'     => 'float',
        'total_gains'      => 'float',
        'cnss'             => 'float',
        'ramu'             => 'float',
        'irpp'             => 'float',
        'total_retenues'   => 'float',
        'net_a_payer'      => 'float',
    ];

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }
}