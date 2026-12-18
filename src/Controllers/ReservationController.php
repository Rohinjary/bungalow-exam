<?php
declare(strict_types=1);

namespace Bungalows\Controllers;

/** Route POST /reserver. Personne B, niveau 3. */
class ReservationController
{
    public static function reserver(): void
    {
        // TODO B niveau 3
        \page(['message' => ['type' => 'erreur', 'texte' => 'Réservation : à faire au niveau 3.']]);
    }
}