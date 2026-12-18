<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Remise;

$tests = [
    'moins de 7 nuits : aucune remise' => [Remise::pourcentageLongueDuree(6), 0],
    '7 nuits : remise de 10 %' => [Remise::pourcentageLongueDuree(7), 10],
    '13 nuits : remise de 10 %' => [Remise::pourcentageLongueDuree(13), 10],
    '14 nuits : remise de 15 %' => [Remise::pourcentageLongueDuree(14), 15],
    '10 % de 1 332 000 Ar' => [Remise::calculerMontant(1_332_000, 10), 133_200],
    'arrondi à l’ariary le plus proche' => [Remise::calculerMontant(51, 5), 3],
];

foreach ($tests as $nom => [$obtenu, $attendu]) {
    if ($obtenu !== $attendu) {
        fwrite(STDERR, "ÉCHEC - $nom : attendu $attendu, obtenu $obtenu\n");
        exit(1);
    }

    echo "OK - $nom\n";
}
