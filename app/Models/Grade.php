<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Agent;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
    ];

    /**
     * Relation : Un grade possède plusieurs agents
     */
    public function agents()
    {
        return $this->hasMany(Agent::class, 'grade_id');
    }
}