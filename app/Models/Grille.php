<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Grille extends Model
{
    use HasFactory;

    protected $fillable = [
        'categorie',
        'echelon',
        'indice',
    ];
}