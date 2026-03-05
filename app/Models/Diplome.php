<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diplome extends Model
{
    protected $fillable = [
        'nom',
        'categorie',
        'echelon',
        'indice',
        'salaire_base'
    ];

    public function primes()
    {
        return $this->belongsToMany(Prime::class);
    }
}
