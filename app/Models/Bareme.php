<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bareme extends Model
{
    protected $fillable = [
        'type',
        'libelle',
        'categorie',
        'poste',
        'service_id',
        'montant',
        'periodicite'
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}