<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bulletin extends Model
{
    use HasFactory;

    protected $fillable = [

        'agent_id',
        'mois',
        'annee',

        // GAINS
        'total_primes_imposables',
        'total_primes_non_imposables',
        'total_indemnites',
        'salaire_brut',
        'total_gains',

        // RETENUES
        'cnss',
        'ramu',
        'irpp',
        'total_retenues',

        // NET
        'salaire_net',
        'net_a_payer',
    ];

    protected $casts = [
        'salaire_brut' => 'integer',
        'total_gains' => 'integer',
        'total_retenues' => 'integer',
        'net_a_payer' => 'integer',
    ];

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    public function retenues(): HasMany
    {
        return $this->hasMany(Retenue::class);
    }
}