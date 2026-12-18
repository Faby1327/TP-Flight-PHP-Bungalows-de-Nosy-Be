<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;
use PDO;

final class ProchaineArriveeLibre
{
    public function __construct(private PDO $db)
    {
    }

    public function chercher(int $idBungalow, int $nombreNuits, string $debutRecherche): ?string
    {
        if ($idBungalow < 1 || $nombreNuits < 1 || Dates::lire($debutRecherche) === null) {
            throw new InvalidArgumentException('Bungalow, nombre de nuits ou date de recherche invalide.');
        }

        $requete = $this->db->prepare('SELECT 1 FROM bungalow WHERE id = :id');
        $requete->execute(['id' => $idBungalow]);
        if ($requete->fetchColumn() === false) {
            throw new InvalidArgumentException('Numéro de bungalow inexistant.');
        }

        $dernierDecalage = Dates::ecartJours(
            $debutRecherche,
            Dates::lire($debutRecherche)->modify('+1 year')->format('Y-m-d')
        );
        $disponibilite = new Disponibilite($this->db);

        for ($decalage = 0; $decalage <= $dernierDecalage; $decalage++) {
            $arrivee = Dates::ajouter($debutRecherche, $decalage);
            $depart = Dates::ajouter($arrivee, $nombreNuits);

            if ($disponibilite->estDisponible($idBungalow, $arrivee, $depart)) {
                return $arrivee;
            }
        }

        return null;
    }
}
