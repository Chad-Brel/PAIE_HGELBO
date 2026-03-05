<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ElementRemuneration extends Model
{
    use HasFactory;

    protected $table = 'element_remunerations';

    protected $fillable = [
        'nom',
        'type', // prime ou indemnité
        'montant',
        'est_imposable',
        'est_actif',
    ];

    public function agents(): BelongsToMany
    {
        return $this->belongsToMany(
            Agent::class,
            'agent_element_remuneration'
        )->withPivot(
            'quantite',
            'montant_personnalise',
            'date_debut',
            'date_fin'
        )->withTimestamps();
    }
}