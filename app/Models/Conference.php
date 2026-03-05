<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Conference extends Model
{
    use HasFactory;

    protected $fillable = [

        'agent_id',
        'annee_id',

        'salaire_base',

        // PRIMES
        'prime_sugetion',
        'prime_risque',
        'prime_hinterland',
        'prime_rayon_x',
        'prime_caisse',
        'prime_garde',

        // INDEMNITÉS
        'indemnite_particuliere',
        'indemnite_fonction',
        'indemnite_logement',
        'indemnite_logement_formation',
        'indemnite_tol',
        'indemnite_transport',
    ];

    protected $casts = [
        'salaire_base' => 'float',

        'prime_sugetion' => 'float',
        'prime_risque' => 'float',
        'prime_hinterland' => 'float',
        'prime_rayon_x' => 'float',
        'prime_caisse' => 'float',
        'prime_garde' => 'float',

        'indemnite_particuliere' => 'float',
        'indemnite_fonction' => 'float',
        'indemnite_logement' => 'float',
        'indemnite_logement_formation' => 'float',
        'indemnite_tol' => 'float',
        'indemnite_transport' => 'float',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class)->withDefault();
    }

    public function annee(): BelongsTo
    {
        return $this->belongsTo(Annee::class)->withDefault();
    }

    /*
    |--------------------------------------------------------------------------
    | CALCULS AUTOMATIQUES SÉCURISÉS
    |--------------------------------------------------------------------------
    */

    public function getTotalPrimesAttribute()
    {
        return collect([
            $this->prime_sugetion ?? 0,
            $this->prime_risque ?? 0,
            $this->prime_hinterland ?? 0,
            $this->prime_rayon_x ?? 0,
            $this->prime_caisse ?? 0,
            $this->prime_garde ?? 0,
        ])->sum();
    }

    public function getTotalIndemnitesAttribute()
    {
        return collect([
            $this->indemnite_particuliere ?? 0,
            $this->indemnite_fonction ?? 0,
            $this->indemnite_logement ?? 0,
            $this->indemnite_logement_formation ?? 0,
            $this->indemnite_tol ?? 0,
            $this->indemnite_transport ?? 0,
        ])->sum();
    }

    public function getBrutAttribute()
    {
        return ($this->salaire_base ?? 0)
            + $this->total_primes
            + $this->total_indemnites;
    }

    public function getCnssPartPatronaleAttribute()
    {
        return $this->brut * 0.162;
    }

    public function getNetAPayerAttribute()
    {
        return $this->brut - ($this->brut * 0.05);
    }
}