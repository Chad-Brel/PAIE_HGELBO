<?php

namespace App\Services;

use App\Models\Agent;
use App\Models\Remuneration;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CalculPaieService
{
    /*
    |--------------------------------------------------------------------------
    | Constantes des primes par catégorie
    |--------------------------------------------------------------------------
    */

    private const PRIME_SUJETION = [
        7 => 75000,
        6 => 30000,
        5 => 25000,
        4 => 20000,
        3 => 15000,
        2 => 10000,
        1 => 5000,
    ];

    private const PRIME_PANIER = [
        7 => 5000,
        6 => 4000,
        5 => 3000,
        4 => 2000,
        3 => 2000,
        2 => 1500,
        1 => 1500,
    ];

    private const INDEMNITE_INTERIEUR = [
        7 => 45000,
        6 => 40000,
        5 => 35000,
        4 => 30000,
        3 => 25000,
        2 => 20000,
        1 => 15000,
    ];

    /*
    |--------------------------------------------------------------------------
    | CALCUL ANCIENNETÉ
    |--------------------------------------------------------------------------
    */

    public function calculAnciennetePourcentage(Agent $agent): int
    {
        if (!$agent->date_embauche) {
            return 0;
        }

        $annees = Carbon::parse($agent->date_embauche)
            ->diffInYears(now());

        if ($annees < 3) {
            return 0;
        }

        $pourcentage = 10 + (($annees - 3) * 2);

        return min($pourcentage, 34);
    }

    public function primeAnciennete(Agent $agent): float
    {
        $pourcentage = $this->calculAnciennetePourcentage($agent);

        return round(($agent->salaire_base * $pourcentage) / 100, 2);
    }

    /*
    |--------------------------------------------------------------------------
    | CALCUL DES PRIMES
    |--------------------------------------------------------------------------
    */

    public function calculPrimesAutomatiques(Agent $agent): array
    {
        return [
            'prime_sujestion' =>
                self::PRIME_SUJETION[$agent->categorie] ?? 0,

            'prime_panier' =>
                self::PRIME_PANIER[$agent->categorie] ?? 0,

            'indemnite_interieur' =>
                self::INDEMNITE_INTERIEUR[$agent->categorie] ?? 0,

            'prime_risque' => 20000,

            'prime_anciennete' =>
                $this->primeAnciennete($agent),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | CALCUL BRUT
    |--------------------------------------------------------------------------
    */

    public function calculBrutComplet(Agent $agent): array
    {
        $primes = $this->calculPrimesAutomatiques($agent);

        $brut = $agent->salaire_base;

        foreach ($primes as $prime) {
            $brut += $prime;
        }

        return [
            'brut'   => round($brut, 2),
            'primes' => $primes
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | CALCUL RETENUES ET NET
    |--------------------------------------------------------------------------
    */

    public function calculRetenuesEtNet(float $brut): array
    {
        $cnss = $brut * 0.05;
        $irpp = $brut * 0.10;
        $tus  = $brut * 0.01;

        $net = $brut - ($cnss + $irpp + $tus);

        return [
            'cnss' => round($cnss, 2),
            'irpp' => round($irpp, 2),
            'tus'  => round($tus, 2),
            'net'  => round($net, 2),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | ENREGISTREMENT SÉCURISÉ
    |--------------------------------------------------------------------------
    */

    public function enregistrerRemuneration(
        Agent $agent,
        string $mois,
        int $annee
    ): Remuneration {

        return DB::transaction(function () use ($agent, $mois, $annee) {

            // 🔒 Vérifie si la paie existe déjà
            $existe = Remuneration::where('agent_id', $agent->id)
                ->where('mois', $mois)
                ->where('annee', $annee)
                ->first();

            if ($existe) {
                return $existe;
            }

            $calcul = $this->calculBrutComplet($agent);
            $retenues = $this->calculRetenuesEtNet($calcul['brut']);

            return Remuneration::create([
                'agent_id'            => $agent->id,
                'mois'                => $mois,
                'annee'               => $annee,
                'salaire_base'        => $agent->salaire_base,

                'prime_sujestion'     => $calcul['primes']['prime_sujestion'],
                'prime_panier'        => $calcul['primes']['prime_panier'],
                'indemnite_interieur' => $calcul['primes']['indemnite_interieur'],
                'prime_risque'        => $calcul['primes']['prime_risque'],
                'prime_anciennete'    => $calcul['primes']['prime_anciennete'],

                'brut'                => $calcul['brut'],

                'cnss'                => $retenues['cnss'],
                'irpp'                => $retenues['irpp'],
                'tus'                 => $retenues['tus'],
                'net'                 => $retenues['net'],
            ]);
        });
    }
}