<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactAgent extends Model
{
    protected $fillable = [
        'agent_id',
        'telephone',
        'email',
        'adresse',
        'contact_urgence_nom',
        'contact_urgence_telephone'
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}