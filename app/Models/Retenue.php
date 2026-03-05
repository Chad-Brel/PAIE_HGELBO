<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Retenue extends Model
{
    use HasFactory;

    protected $fillable = [
        'bulletin_id',
        'libelle',
        'montant',
        'type', // social, fiscal, autre
    ];

    protected $casts = [
        'montant' => 'integer',
    ];

    public function bulletin(): BelongsTo
    {
        return $this->belongsTo(Bulletin::class);
    }
}