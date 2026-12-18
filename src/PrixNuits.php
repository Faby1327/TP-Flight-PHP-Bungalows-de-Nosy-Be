<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

final class PrixNuits
{
    /**
     * @return array{sous_total: int, detail: list<array{0: string, 1: int}>}
     */
    public static function calculer(int $prixBase, string $arrivee, string $depart): array
    {
        if ($prixBase <= 0) {
            throw new InvalidArgumentException('Le prix de base doit être positif.');
        }

        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);
        if ($dateArrivee === null || $dateDepart === null || $depart <= $arrivee) {
            throw new InvalidArgumentException('Les dates du séjour doivent être valides et le départ après l’arrivée.');
        }

        $detail = [];
        $sousTotal = 0;

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $dateNuit = Dates::lire($nuit);
            $coefficientSaison = self::coefficientSaison(substr($nuit, 5));
            $jourSemaine = (int) $dateNuit->format('N');
            $coefficientWeekEnd = $jourSemaine === 5 || $jourSemaine === 6 ? 120 : 100;
            $prix = intdiv($prixBase * $coefficientSaison * $coefficientWeekEnd + 5000, 10000);

            $detail[] = [$nuit, $prix];
            $sousTotal += $prix;
        }

        return [
            'sous_total' => $sousTotal,
            'detail' => $detail,
        ];
    }

    public static function estHauteSaison(string $date): bool
    {
        if (Dates::lire($date) === null) {
            throw new InvalidArgumentException('La date doit être valide.');
        }

        return self::coefficientSaison(substr($date, 5)) === 150;
    }

    private static function coefficientSaison(string $moisJour): int
    {
        if (
            ($moisJour >= '07-15' && $moisJour <= '09-15')
            || $moisJour >= '12-15'
            || $moisJour <= '01-05'
        ) {
            return 150;
        }

        if (
            ($moisJour >= '05-01' && $moisJour <= '07-14')
            || ($moisJour >= '09-16' && $moisJour <= '11-30')
        ) {
            return 120;
        }

        return 100;
    }
}
