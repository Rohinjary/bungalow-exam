<?php
declare(strict_types=1);

namespace Bungalows\Models;

use Bungalows\Dates;

class DemandeModel
{
    /** Renvoie la liste des refus, ou un tableau vide si la demande est valide. */
    public static function valider(array $d, ?array $bungalow, string $jour): array{
        $arrivee = Dates::lire($d['arrivee']);
        $depart = Dates::lire($d['depart']);

        if ($arrivee === null || $depart === null) {
            return ['Date d’arrivée ou de départ invalide.'];
        }

        $dateDuJour = Dates::lire($jour);
        if ($dateDuJour === null) {
            return ['Date du jour invalide.'];
        }

        $erreurs = [];

        if ($arrivee < $dateDuJour) {
            $erreurs[] = 'L’arrivée ne peut pas être dans le passé.';
        }

        if ($depart <= $arrivee) {
            $erreurs[] = 'Le départ doit être strictement après l’arrivée.';
        }

        // (R4)
        $nuits = Dates::ecartJours($d['arrivee'], $d['depart']);

        if ($nuits > 30) {
            $erreurs[] = 'Le séjour ne peut pas dépasser 30 nuits.';
        }

        if ($d['adultes'] < 1) {
            $erreurs[] = 'Il faut au moins un adulte.';
        }
        // (R3)
        if ($bungalow === null) {
            $erreurs[] = 'Bungalow inconnu.';
        }

        if ($d['enfants'] < 0) {
            $erreurs[] = 'Le nombre d’enfants ne peut pas être négatif.';
        }

        if ($bungalow !== null && $d['adultes'] >= 0 && $d['enfants'] >= 0) {
            $places = $d['adultes'] + intdiv($d['enfants'] + 1, 2);

            if ($places > (int) $bungalow['capacite']) {
                $erreurs[] = "Capacité dépassée : $places places demandées pour {$bungalow['capacite']}.";
            }
}



        return $erreurs;
    }
}