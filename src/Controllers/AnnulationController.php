<?php
declare(strict_types=1);

namespace Bungalows\Controllers;

use Bungalows\Base;
use Bungalows\Models\AnnulationModel;
use Bungalows\Models\ReservationModel;

class AnnulationController
{
    public static function annuler(string $id): void
    {
        $idReservation = (int) $id;
        $dateAnnulation = \jourDuFormulaire();
        $reservations = new ReservationModel(Base::ouvrir());
        $reservation = $reservations->trouver($idReservation);

        if ($reservation === null) {
            \page(['message' => [
                'type' => 'erreur',
                'texte' => "Réservation introuvable : $idReservation.",
            ]]);
            return;
        }

        if ($reservation['statut'] === 'ANNULEE') {
            \page(['message' => [
                'type' => 'erreur',
                'texte' => 'Cette réservation est déjà annulée.',
            ]]);
            return;
        }

        if ($dateAnnulation >= $reservation['depart']) {
            \page(['message' => [
                'type' => 'erreur',
                'texte' => 'Ce séjour est déjà terminé.',
            ]]);
            return;
        }

        $annulation = AnnulationModel::calculer($reservation, $dateAnnulation);

        $reservations->marquerAnnulee(
            $idReservation,
            $annulation['penalite'],
            $annulation['remboursement'],
            $dateAnnulation
        );

        \page(['message' => [
            'type' => 'ok',
            'texte' => "Réservation $idReservation annulée. "
                . "Pénalité : {$annulation['penalite']} Ar. "
                . "Remboursement : {$annulation['remboursement']} Ar. "
                . "Reste dû : {$annulation['reste_du']} Ar.",
        ]]);
    }
}