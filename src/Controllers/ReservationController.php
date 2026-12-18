<?php
declare(strict_types=1);

namespace Bungalows\Controllers;

use Bungalows\Base;
use Bungalows\Models\ReservationModel;

class ReservationController
{
    public static function reserver(): void
    {
        $d = \demande();
        $jour = \jourDuFormulaire();

        $erreurs = [];
        if ($d['nom_client'] === '') {
            $erreurs[] = 'Le nom du client est obligatoire pour réserver.';
        }
        if (filter_var($d['email'], FILTER_VALIDATE_EMAIL) === false) {
            $erreurs[] = 'Une adresse e-mail valide est obligatoire pour réserver.';
        }

        $analyse = DevisController::analyser($d,$jour);
        $erreurs = array_merge($erreurs, $analyse['erreurs']);
        if ($erreurs !== []) {
            \page(['saisie' => $d, 'resultat' => ['erreurs' => $erreurs]]);
            return;
        }

        $devis = $analyse['devis'];
        $id = (new ReservationModel(Base::ouvrir()))->reserver($d, $devis, $jour);
        if ($id === null) {
            \page(['saisie' => $d, 'message' => ['type' => 'erreur', 'texte' => 'Bungalow occupé ou fermé sur cette période : réservation refusée.']]);
            return;
        }

        $texte = sprintf(
            'Réservation n° %d enregistrée : net %s Ar, acompte versé %s Ar, taxe de séjour %s Ar à payer sur place.',
            $id,
            number_format($devis['net'], 0, ',', ' '),
            number_format($devis['acompte'], 0, ',', ' '),
            number_format($devis['taxe'], 0, ',', ' ')
        );
        \page(['message' => ['type' => 'ok', 'texte' => $texte]]);
    }
}