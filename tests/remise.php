<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Remise;

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));

$tests = [
    'moins de 7 nuits : aucune remise' => [Remise::pourcentageLongueDuree(6), 0],
    '7 nuits : remise de 10 %' => [Remise::pourcentageLongueDuree(7), 10],
    '13 nuits : remise de 10 %' => [Remise::pourcentageLongueDuree(13), 10],
    '14 nuits : remise de 15 %' => [Remise::pourcentageLongueDuree(14), 15],
    'moins de 2 séjours terminés : aucune fidélité' => [Remise::pourcentageFidelite(1, false), 0],
    '2 séjours terminés : fidélité de 5 %' => [Remise::pourcentageFidelite(2, false), 5],
    '5 séjours terminés : fidélité de 8 %' => [Remise::pourcentageFidelite(5, false), 8],
    'aucune fidélité en haute saison' => [Remise::pourcentageFidelite(5, true), 0],
    '10 % de 1 332 000 Ar' => [Remise::calculerMontant(1_332_000, 10), 133_200],
    'arrondi à l’ariary le plus proche' => [Remise::calculerMontant(51, 5), 3],
    'taxe pour 2 adultes et 3 nuits' => [Remise::calculerTaxe(2, 3), 12_000],
    'taxe plafonnée aux 7 premières nuits' => [Remise::calculerTaxe(2, 14), 28_000],
    'Rakoto a 2 séjours terminés au jour simulé' => [
        Remise::compterSejoursTermines($db, 'rakoto@exemple.mg', '2026-12-18'),
        2,
    ],
    'email insensible à la casse et aux espaces' => [
        Remise::compterSejoursTermines($db, '  RAKOTO@EXEMPLE.MG  ', '2026-12-18'),
        2,
    ],
    'Faly obtient la remise fidélité de 8 %' => [
        Remise::meilleureRemise($db, 936_000, 5, 'faly@exemple.mg', '2026-12-18', false),
        ['type' => 'fidelite', 'pourcentage' => 8, 'montant' => 74_880],
    ],
    'remise durée retenue en cas d’égalité' => [
        Remise::meilleureRemise($db, 1_332_000, 7, 'faly@exemple.mg', '2026-12-18', false),
        ['type' => 'longue_duree', 'pourcentage' => 10, 'montant' => 133_200],
    ],
    'aucune remise fidélité en haute saison' => [
        Remise::meilleureRemise($db, 936_000, 5, 'faly@exemple.mg', '2026-12-18', true),
        ['type' => 'aucune', 'pourcentage' => 0, 'montant' => 0],
    ],
    'acompte de 30 % arrondi au millier supérieur' => [
        Remise::calculerAcompte(612_000, '2027-02-04', '2026-12-18'),
        184_000,
    ],
    'acompte demandé en entier à six jours de l’arrivée' => [
        Remise::calculerAcompte(2_340_000, '2027-03-04', '2027-02-26'),
        2_340_000,
    ],
    'acompte normal dès sept jours avant l’arrivée' => [
        Remise::calculerAcompte(2_340_000, '2027-03-05', '2027-02-26'),
        702_000,
    ],
    'acompte arrondi limité au net' => [
        Remise::calculerAcompte(1, '2027-04-01', '2027-02-26'),
        1,
    ],
];

foreach ($tests as $nom => [$obtenu, $attendu]) {
    if ($obtenu !== $attendu) {
        fwrite(STDERR, "ÉCHEC - $nom : attendu $attendu, obtenu $obtenu\n");
        exit(1);
    }

    echo "OK - $nom\n";
}
