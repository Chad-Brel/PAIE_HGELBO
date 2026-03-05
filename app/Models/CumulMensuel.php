<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CumulMensuel extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'annee',
        'mois',
        'brut',
        'irpp',
        'cnss',
        'net',
        'retraite',
    ];

    protected $casts = [
        'brut' => 'integer',
        'irpp' => 'integer',
        'cnss' => 'integer',
        'net' => 'integer',
        'retraite' => 'integer',
    ];

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }
}