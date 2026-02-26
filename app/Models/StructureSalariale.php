<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StructureSalariale extends Model
{
    use HasFactory;

    protected $fillable = [
        'employe_id',
        'salaire_base',
        'prime_sujetion',
        'prime_risque',
        'prime_responsabilite',
        'prime_garde',
        'prime_astreinte',
        'prime_caisse',
        'prime_rayon_x',
        'prime_hinterland',
        'prime_salissure',
        'indemnite_speciale',
        'indemnite_particuliere',
        'indemnite_fonction',
        'indemnite_logement',
        'indemnite_transport',
    ];

    public function employe()
    {
        return $this->belongsTo(Employe::class);
    }
}
