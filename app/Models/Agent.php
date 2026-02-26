<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agent extends Model
{
    use HasFactory;

    protected $fillable = [
        'photo',
        'matricule',
        'nom',
        'prenoms',
        'nom_jeune_fille',
        'sexe',
        'date_naissance',
        'lieu_naissance',
        'telephone',
        'email',
        'adresse',

        'poste',
        'fonction',
        'grade',

        'categorie',
        'echelon',
        'indice',
        'salaire_base',
        'mode_paiement',

        'date_embauche',

        'service_id',
        'direction_id',
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'date_embauche'  => 'date',
        'salaire_base'   => 'integer',
        'categorie'      => 'integer',
        'echelon'        => 'integer',
        'indice'         => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class);
    }

    // 🔥 IMPORTANT POUR MODULE PAIE
    public function remunerations(): HasMany
    {
        return $this->hasMany(Remuneration::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    protected function nomComplet(): Attribute
    {
        return Attribute::make(
            get: fn () => trim("{$this->nom} {$this->prenoms}")
        );
    }

    protected function age(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->date_naissance
                ? $this->date_naissance->diffInYears(now())
                : null
        );
    }

    protected function anciennete(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->date_embauche
                ? $this->date_embauche->diffInYears(now())
                : 0
        );
    }
}