<?php
declare(strict_types=1);

namespace Bungalows\Models;

use PDO;
use RuntimeException;

class ReservationModel
{
    public function __construct(private PDO $db)
    {
    }

    // ---- B niveau 1 : disponibilité (R2) ----

    public function compterConflits(int $idBungalow, string $arrivee, string $depart, ?int $ignorer = null): int
    {
        return 0; // TODO B niveau 1
    }

    public function estDisponible(int $idBungalow, string $arrivee, string $depart, ?int $ignorer = null): bool
    {
        return $this->compterConflits($idBungalow, $arrivee, $depart, $ignorer) === 0;
    }

    // ---- B niveau 2 : fidélité (R9) ----

    public function sejoursTermines(string $email, string $jour): int
    {
        return 0; // TODO B niveau 2
    }

    // ---- A niveau 3 : annulation ----

    public function trouver(int $id): ?array
    {
        return null; // TODO A niveau 3
    }

    public function marquerAnnulee(int $id, int $penalite, int $remboursement, string $date): void
    {
        // TODO A niveau 3
    }

    // ---- B niveau 3 : réservation sûre (R15) ----

    /** Enregistre la réservation et renvoie son id. Exception si le bungalow est pris. */
    public function reserver(array $d, array $devis, string $jour): int
    {
        throw new RuntimeException('Réservation : à faire au niveau 3.'); // TODO B niveau 3
    }
}