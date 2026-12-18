<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

final class CalculAnnulation
{
    /**
     * @return array{jours_avant: int, pourcentage: int, penalite: int, remboursement: int, reste_du: int}
     */
    public static function calculer(
        string $arrivee,
        string $dateAnnulation,
        int $net,
        int $verse
    ): array {
        if (Dates::lire($arrivee) === null || Dates::lire($dateAnnulation) === null) {
            throw new InvalidArgumentException('Les dates d’arrivée et d’annulation doivent être valides.');
        }
        if ($net < 0 || $verse < 0) {
            throw new InvalidArgumentException('Le net et la somme versée ne peuvent pas être négatifs.');
        }

        $joursAvant = Dates::ecartJours($dateAnnulation, $arrivee);
        $hauteSaison = PrixNuits::estHauteSaison($arrivee);
        $pourcentage = self::pourcentage($joursAvant, $hauteSaison);
        $penalite = intdiv($net * $pourcentage + 50, 100);

        return [
            'jours_avant' => $joursAvant,
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }

    private static function pourcentage(int $joursAvant, bool $hauteSaison): int
    {
        if ($hauteSaison) {
            if ($joursAvant >= 28) {
                return 0;
            }
            if ($joursAvant >= 14) {
                return 30;
            }
            if ($joursAvant >= 4) {
                return 70;
            }
            return 100;
        }

        if ($joursAvant >= 14) {
            return 0;
        }
        if ($joursAvant >= 7) {
            return 30;
        }
        if ($joursAvant >= 2) {
            return 70;
        }
        return 100;
    }
}
