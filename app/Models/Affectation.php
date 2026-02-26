<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Affectation extends Model
{
    protected $fillable = [
        'agent_id',
        'service_id',
        'direction_id',
        'poste',
        'date_affectation'
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}