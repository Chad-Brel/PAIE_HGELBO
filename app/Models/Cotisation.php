<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cotisation extends Model
{
    use HasFactory;

    protected $fillable = [
        'paie_id',
        'cnss_patronale',
        'ramu_patronale',
        'base_retraite',
        'cumul_retraite',
    ];

    public function paie()
    {
        return $this->belongsTo(Paie::class);
    }
}
