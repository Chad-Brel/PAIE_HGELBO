<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParametrePaie extends Model
{
    protected $fillable = [
        'cle',
        'valeur',
        'description',
    ];
}