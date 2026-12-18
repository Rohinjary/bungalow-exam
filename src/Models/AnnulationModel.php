<?php
declare(strict_types=1);

namespace Bungalows\Models;

/** Pénalité d'annulation (R13, R14). Personne A, niveau 3. */
class AnnulationModel
{
    public static function penalitePct(int $joursAvant, bool $hauteSaison): int
    {
        return 0; // TODO A niveau 3
    }

    /** Renvoie jours, pct, penalite, remboursement, reste_du. */
    public static function calculer(array $reservation, string $dateAnnulation): array
    {
        return ['jours' => 0, 'pct' => 0, 'penalite' => 0, 'remboursement' => 0, 'reste_du' => 0]; // TODO A niveau 3
    }
}