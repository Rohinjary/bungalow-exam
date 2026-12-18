<?php
declare(strict_types=1);

namespace Bungalows\Models;

use Bungalows\Calcul;
use Bungalows\Dates;

class DevisModel
{
    private const TAXE_PAR_ADULTE_ET_NUIT = 2000;
    private const NUITS_TAXEES_MAX = 7;
    private const ACOMPTE_PCT = 30;
    private const DELAI_ACOMPTE_JOURS = 7;

    public static function remiseDuree(int $nuits): int
    {
        if($nuits >= 14) {
            return 15;
        }
        if($nuits >= 7) {
            return 10;
        }
        return 0;
    }

    public static function remiseFidelite(int $sejoursTermines, bool $hauteSaison): int
    {
        if($hauteSaison){
            return 0;
        }
        if($sejoursTermines >= 5) {
            return 8;
        }
        if($sejoursTermines >= 2) {
            return 5;
        }
        return 0;
    }

    public static function calculer(int $base, array $d, string $jour, int $sejoursTermines): array
    {
        $detail = TarifModel::detail($base, $d['arrivee'], $d['depart']);
        $nuits = count($detail);
        $sousTotal = array_sum(array_column($detail, 1));

        $hauteSaison = false;
        foreach ($detail as [$nuit, $prix]) {
            if (TarifModel::estHauteSaison($nuit)) {
                $hauteSaison = true;
                break;
            }
        }

        $pctDuree = self::remiseDuree($nuits);
        $pctFidelite = self::remiseFidelite($sejoursTermines, $hauteSaison);

        if ($pctDuree === 0 && $pctFidelite === 0) {
            $type = 'aucune';
            $pct = 0;
        } elseif ($pctDuree >= $pctFidelite) {
            $type = 'longue durée';
            $pct = $pctDuree;
        } else {
            $type = 'fidélité';
            $pct = $pctFidelite;
        }

        $remise = Calcul::arrondi($sousTotal * $pct, 100);
        $net = $sousTotal - $remise;
        $taxe = self::TAXE_PAR_ADULTE_ET_NUIT * $d['adultes'] * min($nuits, self::NUITS_TAXEES_MAX);

        if (Dates::ecartJours($jour, $d['arrivee']) < self::DELAI_ACOMPTE_JOURS) {
            $acompte = $net;
        } else {
            $acompte = min($net, intdiv($net * self::ACOMPTE_PCT + 99999, 100000) * 1000);
        }

        return [
            'nuits' => $nuits,
            'detail' => $detail,
            'sous_total' => $sousTotal,
            'remise_type' => $type,
            'remise_pct' => $pct,
            'remise' => $remise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $net + $taxe,
            'acompte' => $acompte,
        ];
    }

    public static function lignes(array $devis): array
    {
        $remise = $devis['remise_type'] === 'aucune'
            ? 'Remise (aucune)'
            : 'Remise ' . $devis['remise_type'] . ' ' . $devis['remise_pct'] . ' %';

        return [
            ['Nombre de nuits', (string) $devis['nuits']],
            ['Sous-total', $devis['sous_total']],
            [$remise, $devis['remise']],
            ['Net', $devis['net']],
            ['Taxe de séjour (payée sur place)', $devis['taxe']],
            ['Total', $devis['total']],
            ['Acompte à verser en ligne', $devis['acompte']],
        ];
    }
}