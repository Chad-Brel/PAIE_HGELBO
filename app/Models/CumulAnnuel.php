<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CumulAnnuel extends Model
{
    protected $table = 'cumuls_annuels';

    protected $fillable = [
        'agent_id',
        'annee',
        'cumul_irpp',
        'cumul_brut_irpp',
        'cumul_cnss',
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class, 'agent_id');
    }
}
