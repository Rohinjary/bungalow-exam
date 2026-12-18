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

    public function compterConflits(int $idBungalow, string $arrivee, string $depart, ?int $ignorer = null): int
    {
        $sql = "SELECT
                    (SELECT COUNT(*) FROM reservation
                      WHERE id_bungalow = :bungalow
                        AND statut = 'CONFIRMEE'
                        AND arrivee < :depart
                        AND depart > :arrivee
                        AND (:ignorer IS NULL OR id <> :ignorer))
                  + (SELECT COUNT(*) FROM fermeture
                      WHERE id_bungalow = :bungalow
                        AND debut < :depart
                        AND fin > :arrivee)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'bungalow' => $idBungalow,
            'arrivee' => $arrivee,
            'depart' => $depart,
            'ignorer' => $ignorer,
        ]);
        return (int) $stmt->fetchColumn();
    }

    public function estDisponible(int $idBungalow, string $arrivee, string $depart, ?int $ignorer = null): bool
    {
        return $this->compterConflits($idBungalow, $arrivee, $depart, $ignorer) === 0;
    }

    public function sejoursTermines(string $email, string $jour): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM reservation
                WHERE LOWER(TRIM(email)) = LOWER(TRIM(:email))
                AND statut = 'CONFIRMEE'
                AND depart <= :jour"
        );
        $stmt->execute(['email' => $email, 'jour' => $jour]);
        return (int) $stmt->fetchColumn();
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