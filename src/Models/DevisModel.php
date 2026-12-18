<?php
declare(strict_types=1);

namespace Bungalows\Models;

/** Remises, taxe, acompte (R8 à R12). Personne B, niveau 2. */
class DevisModel
{
    public static function calculer(int $base, array $d, string $jour, int $sejoursTermines): array
    {
        $detail = TarifModel::detail($base, $d['arrivee'], $d['depart']);
        $sousTotal = array_sum(array_column($detail, 1));

        // TODO B niveau 2 : remise (R8 à R10), taxe (R11), acompte (R12)
        return [
            'nuits' => count($detail),
            'detail' => $detail,
            'sous_total' => $sousTotal,
            'remise_type' => 'aucune',
            'remise_pct' => 0,
            'remise' => 0,
            'net' => $sousTotal,
            'taxe' => 0,
            'total' => $sousTotal,
            'acompte' => 0,
        ];
    }

    /** Paires [libellé, valeur] affichées dans la page. */
    public static function lignes(array $devis): array
    {
        return [
            ['Nombre de nuits', (string) $devis['nuits']],
            ['Sous-total', $devis['sous_total']],
            ['Remise (' . $devis['remise_type'] . ')', $devis['remise']],
            ['Net', $devis['net']],
            ['Taxe de séjour (payée sur place)', $devis['taxe']],
            ['Total', $devis['total']],
            ['Acompte à verser en ligne', $devis['acompte']],
        ];
    }
}