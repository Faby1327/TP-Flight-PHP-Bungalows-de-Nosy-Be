<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

final class SejourMinimal
{
    public static function nuitsMinimales(string $arrivee, string $depart): int
    {
        if (
            Dates::lire($arrivee) === null
            || Dates::lire($depart) === null
            || $depart <= $arrivee
        ) {
            throw new InvalidArgumentException('Les dates du séjour doivent être valides et le départ après l’arrivée.');
        }

        $nuitsFetes = false;
        $nuitHauteSaison = false;

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $moisJour = substr($nuit, 5);
            if ($moisJour >= '12-24' || $moisJour <= '01-01') {
                $nuitsFetes = true;
            }

            if (PrixNuits::estHauteSaison($nuit)) {
                $nuitHauteSaison = true;
            }
        }

        if ($nuitsFetes) {
            return 5;
        }

        return $nuitHauteSaison ? 3 : 1;
    }
}
