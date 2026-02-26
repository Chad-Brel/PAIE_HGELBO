<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPaie extends Model
{
    use HasFactory;

    protected $table = 'details_paie';

    protected $fillable = [
        'paie_id',
        'type',
        'libelle',
        'montant',
    ];

    public function paie()
    {
        return $this->belongsTo(Paie::class);
    }
}
