<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    use HasFactory;

    protected $fillable = [
        'matricule',
        'nom',
        'prenom',
        'date_naissance',
        'sexe',
        'telephone',
        'adresse',
        'direction_id',
        'service_id',
        'grade_id',
        'specialite_id',
        'diplome_id',
        'statut_id',
        'categorie',
        'echelon',
        'indice',
        'salaire',
        'photo'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function direction()
    {
        return $this->belongsTo(Direction::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function specialite()
    {
        return $this->belongsTo(Specialite::class);
    }

    public function diplome()
    {
        return $this->belongsTo(Diplome::class);
    }

    public function statut()
    {
        return $this->belongsTo(Statut::class);
    }
}