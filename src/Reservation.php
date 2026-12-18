<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Throwable;

/** Validation, devis et insertion atomiques d'une réservation confirmée. */
final class Reservation
{
    public function __construct(private PDO $db)
    {
    }

    /** @return array{ok: bool, message: string, erreurs: list<string>, id?: int, acompte?: int} */
    public function reserver(array $demande, string $jour): array
    {
        $transactionOuverte = false;
        try {
            // PDO ne propose pas beginTransaction avec IMMEDIATE sous SQLite.
            $this->db->exec('BEGIN IMMEDIATE');
            $transactionOuverte = true;

            $stmt = $this->db->prepare('SELECT * FROM bungalow WHERE id = :id');
            $stmt->execute(['id' => $demande['id_bungalow']]);
            $bungalow = $stmt->fetch();

            $erreurs = (new ValidationDemande())->valider(
                $demande['arrivee'], $demande['depart'], $demande['adultes'],
                $demande['enfants'], $jour, $bungalow
            );
            if ($erreurs === []) {
                $nuits = Dates::ecartJours($demande['arrivee'], $demande['depart']);
                $minimum = SejourMinimal::nuitsMinimales($demande['arrivee'], $demande['depart']);
                if ($nuits < $minimum) {
                    $erreurs[] = "séjour trop court (minimum : {$minimum} nuits)";
                }
            }
            if ($erreurs === [] && !(new Disponibilite($this->db))->estDisponible(
                $demande['id_bungalow'], $demande['arrivee'], $demande['depart']
            )) {
                $erreurs[] = 'bungalow déjà réservé ou fermé pour ces dates';
            }
            if ($erreurs !== []) {
                $this->db->exec('ROLLBACK');
                $transactionOuverte = false;
                return ['ok' => false, 'message' => 'Réservation refusée.', 'erreurs' => $erreurs];
            }

            $tarif = PrixNuits::calculer((int) $bungalow['prix_base'], $demande['arrivee'], $demande['depart']);
            $hauteSaison = false;
            foreach ($tarif['detail'] as [$nuit]) {
                if (PrixNuits::estHauteSaison($nuit)) {
                    $hauteSaison = true;
                    break;
                }
            }
            $remise = Remise::meilleureRemise(
                $this->db, $tarif['sous_total'], count($tarif['detail']), $demande['email'], $jour, $hauteSaison
            );
            $net = $tarif['sous_total'] - $remise['montant'];
            $taxe = Remise::calculerTaxe($demande['adultes'], count($tarif['detail']));
            $acompte = Remise::calculerAcompte($net, $demande['arrivee'], $jour);

            $insert = $this->db->prepare("INSERT INTO reservation
                (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
                VALUES (:bungalow, :nom, :email, :arrivee, :depart, :adultes, :enfants, 'CONFIRMEE', :net, :taxe, :verse, :jour)");
            $insert->execute([
                'bungalow' => $demande['id_bungalow'], 'nom' => $demande['nom_client'], 'email' => $demande['email'],
                'arrivee' => $demande['arrivee'], 'depart' => $demande['depart'], 'adultes' => $demande['adultes'],
                'enfants' => $demande['enfants'], 'net' => $net, 'taxe' => $taxe, 'verse' => $acompte, 'jour' => $jour,
            ]);
            $id = (int) $this->db->lastInsertId();
            $this->db->exec('COMMIT');
            $transactionOuverte = false;
            return ['ok' => true, 'message' => "Réservation n°{$id} confirmée. Acompte enregistré : " . number_format($acompte, 0, ',', ' ') . ' Ar.', 'erreurs' => [], 'id' => $id, 'acompte' => $acompte];
        } catch (Throwable $e) {
            if ($transactionOuverte) {
                try { $this->db->exec('ROLLBACK'); } catch (Throwable) { /* la connexion peut déjà avoir annulé */ }
            }
            return ['ok' => false, 'message' => 'Réservation impossible : ' . $e->getMessage(), 'erreurs' => []];
        }
    }
}
