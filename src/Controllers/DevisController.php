<?php

declare(strict_types=1);

namespace Bungalows\Controllers;

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Models\BungalowModel;
use Bungalows\Models\DemandeModel;
use Bungalows\Models\DevisModel;
use Bungalows\Models\ReservationModel;
use Bungalows\Models\TarifModel;

class DevisController
{
    /** Tous les contrôles puis le devis. Sert à /devis et à /reserver. */
    public static function analyser(array $d, string $jour): array
    {
        $db = Base::ouvrir();
        $bungalow = (new BungalowModel($db))->trouver($d['id_bungalow']);

        // A niveau 1 : validation (R1, R3, R4)
        $erreurs = DemandeModel::valider($d, $bungalow, $jour);
        if ($erreurs !== []) {
            return ['erreurs' => $erreurs, 'devis' => null];
        }

        // A niveau 2 : séjour minimal (R7)
        $minimum = TarifModel::nuitsMinimum(Dates::nuits($d['arrivee'], $d['depart']));
        if (Dates::ecartJours($d['arrivee'], $d['depart']) < $minimum) {
            $erreurs[] = "Séjour minimal : $minimum nuits.";
        }

        // B niveau 1 : disponibilité (R2)
        $reservations = new ReservationModel($db);
        $lignes = [];

        if (!$reservations->estDisponible($d['id_bungalow'], $d['arrivee'], $d['depart'])) {
            $erreurs[] = 'Bungalow occupé ou fermé sur cette période.';

            $nuits = Dates::ecartJours($d['arrivee'], $d['depart']);
            $prochaineArrivee = $reservations->prochaineArriveeLibre(
                $d['id_bungalow'],
                $nuits,
                $d['arrivee']
            );

            $lignes[] = ['Prochaine arrivée libre', $prochaineArrivee ?? 'Aucune'];
        }

        if ($erreurs !== []) {
            return ['erreurs' => $erreurs, 'devis' => null, 'lignes' => $lignes];
        }

        // B niveau 2 : devis (R8 à R12)
        $sejours = $reservations->sejoursTermines($d['email'], $jour);
        $devis = DevisModel::calculer((int) $bungalow['prix_base'], $d, $jour, $sejours);
        return ['erreurs' => [], 'devis' => $devis];
    }

    public static function devis(): void
    {
        $d = \demande();
        $analyse = self::analyser($d, \jourDuFormulaire());

        if ($analyse['erreurs'] !== []) {
            \page([
                'saisie' => $d,
                'resultat' => [
                    'erreurs' => $analyse['erreurs'],
                    'lignes' => $analyse['lignes'] ?? [],
                ],
            ]);
            return;
        }

        $devis = $analyse['devis'];
        \page([
            'saisie' => $d,
            'resultat' => [
                'lignes' => DevisModel::lignes($devis),
                'detail' => $devis['detail'],
                'reservable' => true,
            ],
        ]);
    }
}
