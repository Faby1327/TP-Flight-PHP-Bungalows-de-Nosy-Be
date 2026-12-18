<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Disponibilite;
use Bungalows\Reservation;

// Base temporaire dédiée à la démonstration : aucune donnée du projet n'est modifiée.
$fichier = tempnam(sys_get_temp_dir(), 'bungalows-concurrence-');
if ($fichier === false) {
    throw new RuntimeException('Impossible de créer la base temporaire.');
}

function ouvrirDemo(string $fichier): PDO
{
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');
    // Pour la démonstration, une connexion qui rencontre le verrou refuse sans attendre.
    $db->exec('PRAGMA busy_timeout = 0');
    return $db;
}

function insererDemo(PDO $db, string $nom, string $arrivee, string $depart): void
{
    $stmt = $db->prepare("INSERT INTO reservation
        (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
        VALUES (1, :nom, :email, :arrivee, :depart, 2, 0, 'CONFIRMEE', 100000, 0, 30000, '2026-12-18')");
    $stmt->execute(['nom' => $nom, 'email' => strtolower($nom) . '@exemple.mg', 'arrivee' => $arrivee, 'depart' => $depart]);
}

try {
    $initialisation = ouvrirDemo($fichier);
    $initialisation->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $initialisation->exec(file_get_contents(__DIR__ . '/seed.sql'));
    $initialisation = null;

    $a = ouvrirDemo($fichier);
    $b = ouvrirDemo($fichier);
    echo "Sans verrou :\n";
    echo 'A disponible : ' . ((new Disponibilite($a))->estDisponible(1, '2027-02-10', '2027-02-12') ? 'oui' : 'non') . "\n";
    echo 'B disponible : ' . ((new Disponibilite($b))->estDisponible(1, '2027-02-10', '2027-02-12') ? 'oui' : 'non') . "\n";
    insererDemo($a, 'Client A', '2027-02-10', '2027-02-12');
    insererDemo($b, 'Client B', '2027-02-10', '2027-02-12');
    echo 'Deux insertions validées après des vérifications périmées : '
        . $a->query("SELECT COUNT(*) FROM reservation WHERE arrivee = '2027-02-10'")->fetchColumn() . " réservations.\n\n";

    // Repartir d'une base vide pour montrer la réservation protégée.
    $a->exec('DELETE FROM reservation');
    echo "Avec le service protégé :\n";
    $demande = [
        'id_bungalow' => 1, 'nom_client' => 'Client A', 'email' => 'a@exemple.mg',
        'arrivee' => '2027-02-10', 'depart' => '2027-02-12', 'adultes' => 2, 'enfants' => 0,
    ];
    $a->exec('BEGIN IMMEDIATE'); // Simule la première réservation encore en cours.
    $second = (new Reservation($b))->reserver($demande, '2026-12-18');
    echo 'La seconde connexion pendant le verrou : ' . ($second['ok'] ? 'acceptée' : 'refusée') . "\n";
    $a->exec('ROLLBACK');

    $premiere = (new Reservation($a))->reserver($demande, '2026-12-18');
    $demande['nom_client'] = 'Client B';
    $deuxieme = (new Reservation($b))->reserver($demande, '2026-12-18');
    echo 'Première réservation : ' . ($premiere['ok'] ? 'acceptée' : 'refusée') . "\n";
    echo 'Seconde réservation après libération du verrou : ' . ($deuxieme['ok'] ? 'acceptée' : 'refusée') . "\n";
    if (!$premiere['ok']) {
        echo $premiere['message'] . "\n";
    }
    if (!$deuxieme['ok']) {
        echo implode('; ', $deuxieme['erreurs']) . ' ' . $deuxieme['message'] . "\n";
    }
} finally {
    @unlink($fichier);
}
