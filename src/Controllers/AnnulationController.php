<?php
declare(strict_types=1);

namespace Bungalows\Controllers;

/** Route POST /annuler/@id. Personne A, niveau 3. */
class AnnulationController
{
    public static function annuler(string $id): void
    {
        // TODO A niveau 3
        \page(['message' => ['type' => 'erreur', 'texte' => 'Annulation : à faire au niveau 3.']]);
    }
}