<?php
declare(strict_types=1);

namespace Bungalows\Models;
use Bungalows\Calcul;
use Bungalows\Dates;

/** Pénalité d'annulation (R13, R14). Personne A, niveau 3. */
class AnnulationModel
{
    public static function penalitePct(int $joursAvant, bool $hauteSaison): int{
        $seuilSansPenalite = $hauteSaison ? 28 : 14;
        $seuil30 = $hauteSaison ? 14 : 7;
        $seuil70 = $hauteSaison ? 4 : 2;

        if ($joursAvant >= $seuilSansPenalite) {
            return 0;
        }

        if ($joursAvant >= $seuil30) {
            return 30;
        }

        if ($joursAvant >= $seuil70) {
            return 70;
        }

        return 100;
    }

    /** Renvoie jours, pct, penalite, remboursement, reste_du. */
    public static function calculer(array $reservation, string $dateAnnulation): array{
        $hauteSaison = TarifModel::estHauteSaison($reservation['arrivee']);
        $jours = Dates::ecartJours($dateAnnulation, $reservation['arrivee']);
        $pct = self::penalitePct($jours, $hauteSaison);

        $net = (int) $reservation['net'];
        $verse = (int) $reservation['verse'];
        $penalite = Calcul::arrondi($net * $pct, 100);

        return [
            'jours' => $jours,
            'pct' => $pct,
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }
}