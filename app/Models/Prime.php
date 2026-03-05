<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prime extends Model
{
    protected $fillable = [
        'nom',
        'montant'
    ];

    public function diplomes()
    {
        return $this->belongsToMany(Diplome::class);
    }
}
