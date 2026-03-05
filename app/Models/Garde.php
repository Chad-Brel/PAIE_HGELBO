<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Garde extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'date_garde',
        'type_garde',          // jour / nuit / weekend
        'fonction_garde',
        'montant_unitaire',
        'nombre'
    ];

    protected $casts = [
        'date_garde' => 'date',
        'montant_unitaire' => 'float',
        'nombre' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATION
    |--------------------------------------------------------------------------
    */

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR
    |--------------------------------------------------------------------------
    */

    public function getMontantTotalAttribute()
    {
        return $this->montant_unitaire * $this->nombre;
    }
}