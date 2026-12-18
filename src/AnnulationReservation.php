<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class AnnulationReservation
{
    public function __construct(private PDO $db)
    {
    }

    /**
     * @return array{ok: true, calcul: array{jours_avant: int, pourcentage: int, penalite: int, remboursement: int, reste_du: int}}|array{ok: false, erreur: string}
     */
    public function annuler(int $id, string $dateAnnulation): array
    {
        if (Dates::lire($dateAnnulation) === null) {
            return ['ok' => false, 'erreur' => 'date d’annulation invalide'];
        }

        $requete = $this->db->prepare('SELECT * FROM reservation WHERE id = :id');
        $requete->execute(['id' => $id]);
        $reservation = $requete->fetch();

        if ($reservation === false) {
            return ['ok' => false, 'erreur' => 'réservation inconnue'];
        }
        if ($reservation['statut'] !== 'CONFIRMEE') {
            return ['ok' => false, 'erreur' => 'réservation déjà annulée'];
        }
        if (
            Dates::lire($reservation['arrivee']) === null
            || Dates::lire($reservation['depart']) === null
            || $reservation['depart'] <= $reservation['arrivee']
        ) {
            return ['ok' => false, 'erreur' => 'dates de réservation invalides'];
        }
        if ($dateAnnulation >= $reservation['depart']) {
            return ['ok' => false, 'erreur' => 'annulation impossible : séjour terminé'];
        }

        $calcul = CalculAnnulation::calculer(
            $reservation['arrivee'],
            $dateAnnulation,
            (int) $reservation['net'],
            (int) $reservation['verse']
        );

        $miseAJour = $this->db->prepare("
            UPDATE reservation
            SET statut = 'ANNULEE',
                penalite = :penalite,
                remboursement = :remboursement,
                annulee_le = :annulee_le
            WHERE id = :id
              AND statut = 'CONFIRMEE'
              AND depart > :date_annulation
        ");
        $miseAJour->execute([
            'penalite' => $calcul['penalite'],
            'remboursement' => $calcul['remboursement'],
            'annulee_le' => $dateAnnulation,
            'id' => $id,
            'date_annulation' => $dateAnnulation,
        ]);

        if ($miseAJour->rowCount() !== 1) {
            return ['ok' => false, 'erreur' => 'la réservation a changé; rechargez la page et réessayez'];
        }

        return ['ok' => true, 'calcul' => $calcul];
    }
}
