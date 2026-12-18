<?php
declare(strict_types=1);

namespace Bungalows;

final class ValidationDemande
{
    /**
     * @param array{id: int, nom: string, capacite: int, prix_base: int}|false|null $bungalow
     * @return list<string>
     */
    public function valider(
        string $arrivee,
        string $depart,
        int $adultes,
        int $enfants,
        string $jour,
        array|false|null $bungalow
    ): array {
        if ($bungalow === null || $bungalow === false) {
            return ['numéro de bungalow inexistant'];
        }

        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);
        if ($dateArrivee === null || $dateDepart === null) {
            return ['date invalide'];
        }

        $erreurs = [];

        if ($arrivee < $jour) {
            $erreurs[] = 'arrivée dans le passé';
        }

        if ($depart <= $arrivee) {
            $erreurs[] = "départ pas après l'arrivée";
        } elseif (Dates::ecartJours($arrivee, $depart) > 30) {
            $erreurs[] = 'plus de 30 nuits';
        }

        if ($adultes < 1) {
            $erreurs[] = 'au moins un adulte';
        }

        $places = intdiv((2 * $adultes) + $enfants + 1, 2);
        if ($places > (int) $bungalow['capacite']) {
            $capacite = (int) $bungalow['capacite'];
            $placesEnfants = intdiv($enfants + 1, 2);
            $erreurs[] = "capacité ({$adultes} + {$placesEnfants} = {$places} places pour {$capacite})";
        }

        return $erreurs;
    }
}
