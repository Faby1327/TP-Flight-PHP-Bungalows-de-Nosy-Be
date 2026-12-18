<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    public function __construct(private PDO $db)
    {
    }

    public function estDisponible(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationIgnoree = null
    ): bool {
        return $this->nombreConflits(
            $idBungalow,
            $arrivee,
            $depart,
            $idReservationIgnoree
        ) === 0;
    }

    public function nombreConflits(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationIgnoree = null
    ): int {
        $exclusion = $idReservationIgnoree === null
            ? ''
            : ' AND id <> :id_reservation_ignoree';

        $sql = "
            SELECT COUNT(*)
            FROM (
                SELECT id
                FROM reservation
                WHERE id_bungalow = :id_bungalow_reservation
                  AND statut = 'CONFIRMEE'
                  AND arrivee < :depart_demande_reservation
                  AND depart > :arrivee_demande_reservation
                  $exclusion

                UNION ALL

                SELECT id
                FROM fermeture
                WHERE id_bungalow = :id_bungalow_fermeture
                  AND debut < :depart_demande_fermeture
                  AND fin > :arrivee_demande_fermeture
            ) AS conflits
        ";

        $requete = $this->db->prepare($sql);
        $requete->bindValue(':id_bungalow_reservation', $idBungalow, PDO::PARAM_INT);
        $requete->bindValue(':depart_demande_reservation', $depart, PDO::PARAM_STR);
        $requete->bindValue(':arrivee_demande_reservation', $arrivee, PDO::PARAM_STR);
        $requete->bindValue(':id_bungalow_fermeture', $idBungalow, PDO::PARAM_INT);
        $requete->bindValue(':depart_demande_fermeture', $depart, PDO::PARAM_STR);
        $requete->bindValue(':arrivee_demande_fermeture', $arrivee, PDO::PARAM_STR);

        if ($idReservationIgnoree !== null) {
            $requete->bindValue(':id_reservation_ignoree', $idReservationIgnoree, PDO::PARAM_INT);
        }

        $requete->execute();

        return (int) $requete->fetchColumn();
    }
}
