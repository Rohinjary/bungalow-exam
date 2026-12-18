<?php
declare(strict_types=1);

namespace Bungalows;

/** Calculs d'argent en entiers (aucun float). */
final class Calcul
{
    /** Divise en arrondissant à l'entier le plus proche (0,5 vers le haut). */
    public static function arrondi(int $numerateur, int $diviseur): int
    {
        return intdiv($numerateur + intdiv($diviseur, 2), $diviseur);
    }
}