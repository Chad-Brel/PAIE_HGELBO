<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cumul extends Model
{
    use HasFactory;

    protected $table = 'cumuls';

    protected $fillable = [
        'agent_id',
        'annee',
        'cumul_brut',
        'cumul_irpp',
        'cumul_cnss',
        'cumul_net',
        'cumul_retraite',
    ];

    protected $casts = [
        'annee' => 'integer',
        'cumul_brut' => 'integer',
        'cumul_irpp' => 'integer',
        'cumul_cnss' => 'integer',
        'cumul_net' => 'integer',
        'cumul_retraite' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    /*
    |--------------------------------------------------------------------------
    | MÉTHODES MÉTIER
    |--------------------------------------------------------------------------
    */

    /**
     * Recalcule automatiquement le cumul annuel
     * à partir des cumuls mensuels
     */
    public static function recalculerPourAgent(int $agentId, int $annee): void
    {
        $mensuels = CumulMensuel::where('agent_id', $agentId)
            ->where('annee', $annee)
            ->get();

        $cumul = self::firstOrCreate(
            [
                'agent_id' => $agentId,
                'annee' => $annee
            ],
            [
                'cumul_brut' => 0,
                'cumul_irpp' => 0,
                'cumul_cnss' => 0,
                'cumul_net' => 0,
                'cumul_retraite' => 0,
            ]
        );

        $cumul->update([
            'cumul_brut' => $mensuels->sum('brut'),
            'cumul_irpp' => $mensuels->sum('irpp'),
            'cumul_cnss' => $mensuels->sum('cnss'),
            'cumul_net' => $mensuels->sum('net'),
            'cumul_retraite' => $mensuels->sum('retraite'),
        ]);
    }
}