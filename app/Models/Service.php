<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Direction;
use App\Models\Agent;

class Service extends Model
{
    use HasFactory;

    /**
     * Champs autorisés au remplissage
     */
    protected $fillable = [
        'nom',
        'direction_id',
    ];

    /**
     * Relation : Un service appartient à une direction
     */
    public function direction()
    {
        return $this->belongsTo(Direction::class);
    }

    /**
     * Relation : Un service possède plusieurs agents
     */
    public function agents()
    {
        return $this->hasMany(Agent::class);
    }
}