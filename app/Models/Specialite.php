<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specialite extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom'
    ];

    /**
     * Relation : Une spécialité peut concerner plusieurs agents
     */
    public function agents()
    {
        return $this->hasMany(Agent::class);
    }
}