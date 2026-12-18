<?php
declare(strict_types=1);

namespace Bungalows\Models;

use Bungalows\Calcul;
use Bungalows\Dates;

/** Prix des nuits (R5, R6) et séjour minimal (R7). Personne A, niveau 2. */
class TarifModel
{
    /** 150 (haute), 120 (moyenne) ou 100 (basse). */
    public static function coefficientSaison(string $nuit): int{
        $moisJour = substr($nuit, 5);

        if (
            ($moisJour >= '07-15' && $moisJour <= '09-15')
            || $moisJour >= '12-15'
            || $moisJour <= '01-05'
        ) {
            return 150;
        }

        if (
            ($moisJour >= '05-01' && $moisJour <= '07-14')
            || ($moisJour >= '09-16' && $moisJour <= '11-30')
        ) {
            return 120;
        }

        return 100;
    }

    public static function estHauteSaison(string $nuit): bool
    {
        return self::coefficientSaison($nuit) === 150;
    }

    /** 120 pour les nuits du vendredi et du samedi, sinon 100. */
    public static function coefficientWeekend(string $nuit): int{
        $jourSemaine = (int) Dates::lire($nuit)->format('N');

        return ($jourSemaine === 5 || $jourSemaine === 6) ? 120 : 100;
    }

    public static function prixNuit(int $base, string $nuit): int
    {
        return Calcul::arrondi($base * self::coefficientSaison($nuit) * self::coefficientWeekend($nuit), 10000);
    }

    /** [[nuit, prix], ...] pour chaque nuit du séjour. */
    public static function detail(int $base, string $arrivee, string $depart): array
    {
        $detail = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $detail[] = [$nuit, self::prixNuit($base, $nuit)];
        }
        return $detail;
    }

    /** 5, 3 ou 1 nuit(s) minimum. */
    public static function nuitsMinimum(array $nuits): int
    {
        $minimum = 1;

        foreach($nuits as $nuit){
            $moisJour = substr($nuit, 5);
            if ($moisJour >= '07-15' && $moisJour <= '09-15') {
                $minimum = 5;
            } elseif ($moisJour >= '05-01' && $moisJour <= '07-14') {
                $minimum = 3;
            } elseif ($moisJour >= '09-16' && $moisJour <= '11-30') {
                $minimum = max($minimum, 3);
            }
        }
        return $minimum; // TODO A niveau 2
    }
}