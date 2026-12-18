<?php
declare(strict_types=1);

namespace Bungalows\Models;

use Bungalows\Dates;
use PDO;
use Throwable;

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

    public function prochaineArriveeLibre(int $idB, int $nuits, string $debut): ?string{
        $dateDebut = Dates::lire($debut);
        if ($dateDebut === null || $nuits < 1) {
            return null;
        }

        $limite = $dateDebut->modify('+1 year')->format('Y-m-d');

        for ($arrivee = $debut; $arrivee < $limite; $arrivee = Dates::ajouter($arrivee, 1)) {
            $depart = Dates::ajouter($arrivee, $nuits);

            if ($this->compterConflits($idB, $arrivee, $depart) === 0) {
                return $arrivee;
            }
        }

        return null;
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
        $stmt = $this->db->prepare('SELECT * FROM reservation WHERE id = ?');
        $stmt->execute([$id]);
        $reservation = $stmt->fetch();
        return $reservation ?: null;
    }

    public function marquerAnnulee(int $id, int $penalite, int $remboursement, string $date): void
    {
        $stmt = $this->db->prepare(
            "UPDATE reservation
                SET statut = 'ANNULEE',
                    penalite = :penalite,
                    remboursement = :remboursement,
                    annulee_le = :date
                WHERE id = :id"
        );
        $stmt->execute([
            'id' => $id,
            'penalite' => $penalite,
            'remboursement' => $remboursement,
            'date' => $date,
        ]);
    }


     public function inserer(array $d, array $devis, string $jour): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO reservation
                (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
             VALUES (?, ?, ?, ?, ?, ?, ?, 'CONFIRMEE', ?, ?, ?, ?)"
        );
        $stmt->execute([
            $d['id_bungalow'], $d['nom_client'], $d['email'], $d['arrivee'], $d['depart'],
            $d['adultes'], $d['enfants'], $devis['net'], $devis['taxe'], $devis['acompte'], $jour,
        ]);
        return (int)$this->db->lastInsertId();
    }

        public function reserver(array $d, array $devis, string $jour): ?int
    {
        $this->db->exec('BEGIN IMMEDIATE');
        try {
            if (!$this->estDisponible($d['id_bungalow'], $d['arrivee'], $d['depart'])) {
                $this->db->exec('ROLLBACK');
                return null;
            }
            $id = $this->inserer($d, $devis, $jour);
            $this->db->exec('COMMIT');
            return $id;
        } catch (Throwable $e) {
            $this->db->exec('ROLLBACK');
            throw $e;
        }
    }
}