<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GrilleSalariale extends Model
{
    use HasFactory;

    protected $table = 'grille_salariales';

    protected $fillable = [
        'categorie',
        'echelon',
        'indice',
        'salaire'
    ];
}