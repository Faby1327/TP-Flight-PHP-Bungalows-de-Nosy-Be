<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;
use PDO;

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

    public static function pourcentageFidelite(int $sejoursTermines, bool $hauteSaison): int
    {
        if ($hauteSaison) {
            return 0;
        }

        return match (true) {
            $sejoursTermines >= 5 => 8,
            $sejoursTermines >= 2 => 5,
            default => 0,
        };
    }

    public static function calculerMontant(int $sousTotal, int $pourcentage): int
    {
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }

    public static function compterSejoursTermines(PDO $db, string $email, string $jour): int
    {
        if (Dates::lire($jour) === null) {
            throw new InvalidArgumentException("Date invalide : $jour");
        }

        $requete = $db->prepare("
            SELECT COUNT(*)
            FROM reservation
            WHERE statut = 'CONFIRMEE'
              AND depart <= :jour
              AND LOWER(TRIM(email)) = LOWER(TRIM(:email))
        ");
        $requete->execute([
            'jour' => $jour,
            'email' => $email,
        ]);

        return (int) $requete->fetchColumn();
    }

    /**
     * @return array{type: string, pourcentage: int, montant: int}
     */
    public static function meilleureRemise(
        PDO $db,
        int $sousTotal,
        int $nombreNuits,
        string $email,
        string $jour,
        bool $hauteSaison
    ): array {
        $pourcentageDuree = self::pourcentageLongueDuree($nombreNuits);
        $nombreSejoursTermines = $hauteSaison
            ? 0
            : self::compterSejoursTermines($db, $email, $jour);
        $pourcentageFidelite = self::pourcentageFidelite($nombreSejoursTermines, $hauteSaison);

        if ($pourcentageDuree >= $pourcentageFidelite && $pourcentageDuree > 0) {
            $type = 'longue_duree';
            $pourcentage = $pourcentageDuree;
        } elseif ($pourcentageFidelite > 0) {
            $type = 'fidelite';
            $pourcentage = $pourcentageFidelite;
        } else {
            $type = 'aucune';
            $pourcentage = 0;
        }

        return [
            'type' => $type,
            'pourcentage' => $pourcentage,
            'montant' => self::calculerMontant($sousTotal, $pourcentage),
        ];
    }

    public static function calculerTaxe(int $adultes, int $nombreNuits): int
    {
        if ($adultes < 0 || $nombreNuits < 0) {
            throw new InvalidArgumentException('Le nombre d’adultes et de nuits ne peut pas être négatif.');
        }

        return 2_000 * $adultes * min($nombreNuits, 7);
    }

    public static function calculerAcompte(int $net, string $arrivee, string $jour): int
    {
        if ($net < 0) {
            throw new InvalidArgumentException('Le net ne peut pas être négatif.');
        }

        $dateArrivee = Dates::lire($arrivee);
        $dateJour = Dates::lire($jour);
        if ($dateArrivee === null || $dateJour === null) {
            throw new InvalidArgumentException('La date d’arrivée ou la date du jour est invalide.');
        }

        $joursAvantArrivee = (int) $dateJour->diff($dateArrivee)->format('%r%a');
        if ($joursAvantArrivee < 7) {
            return $net;
        }

        $acompteArrondiAuMillier = intdiv($net * 3 + 9_999, 10_000) * 1_000;

        return min($net, $acompteArrondiAuMillier);
    }
}
