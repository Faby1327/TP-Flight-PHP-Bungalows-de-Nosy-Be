<?php
declare(strict_types=1);

namespace Bungalows;

final class Remise
{
    public static function pourcentageLongueDuree(int $nombreNuits): int
    {
        return match (true) {
            $nombreNuits >= 14 => 15,
            $nombreNuits >= 7 => 10,
            default => 0,
        };
    }

    public static function calculerMontant(int $sousTotal, int $pourcentage): int
    {
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }
}
