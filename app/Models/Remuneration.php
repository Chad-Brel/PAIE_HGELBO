<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Remuneration extends Model
{
    protected $fillable = [
        'agent_id',
        'prime_sugetion',
        'prime_risque',
        'prime_hinterland',
        'prime_rayon_x',
        'prime_caisse',
        'prime_garde',
        'indemnite_particuliere',
        'indemnite_fonction',
        'indemnite_logement',
        'indemnite_logement_formation',
        'tol',
        'indemnite_transport',
        'cnss_patronale',
        'net_a_payer',
        'somme_ordonnancer',
    ];

    protected $casts = [
        'prime_sugetion' => 'integer',
        'prime_risque' => 'integer',
        'prime_hinterland' => 'integer',
        'prime_rayon_x' => 'integer',
        'prime_caisse' => 'integer',
        'prime_garde' => 'integer',
        'indemnite_particuliere' => 'integer',
        'indemnite_fonction' => 'integer',
        'indemnite_logement' => 'integer',
        'indemnite_logement_formation' => 'integer',
        'tol' => 'integer',
        'indemnite_transport' => 'integer',
    ];

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }
}