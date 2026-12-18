<?php
declare(strict_types=1);

namespace Bungalows\Models;

use Bungalows\Dates;

class DemandeModel
{
    /** Renvoie la liste des refus, ou un tableau vide si la demande est valide. */
    public static function valider(array $d, ?array $bungalow, string $jour): array
    {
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

        return $erreurs;
    }
}