<?php
declare(strict_types=1);

namespace Bungalows\Models;

/** Validation de la demande (R1, R3, R4). Personne A, niveau 1. */
class DemandeModel
{
    /** Renvoie la liste des refus (vide si la demande est valide). */
    public static function valider(array $d, ?array $bungalow, string $jour): array
    {
        return []; // TODO A niveau 1
    }
}