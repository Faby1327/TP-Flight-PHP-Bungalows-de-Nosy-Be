<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\AnnulationReservation;
use Bungalows\Dates;
use Bungalows\ValidationDemande;
use Bungalows\Disponibilite;
use Bungalows\PrixNuits;
use Bungalows\Remise;
use Bungalows\SejourMinimal;
use Bungalows\Reservation;
use Bungalows\ProchaineArriveeLibre;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
        'rechercheLibre' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

Flight::route('POST /prochaine-arrivee-libre', function (): void {
    $form = Flight::request()->data;
    $idBungalow = filter_var((string) $form->id_bungalow, FILTER_VALIDATE_INT);
    $nombreNuits = filter_var((string) $form->nuits, FILTER_VALIDATE_INT);
    $debutRecherche = (string) $form->date_recherche;
    $resultat = [
        'id_bungalow' => $idBungalow === false ? 0 : $idBungalow,
        'nuits' => $nombreNuits === false ? 0 : $nombreNuits,
        'date_recherche' => $debutRecherche,
        'arrivee' => null,
        'erreur' => null,
    ];

    if ($idBungalow === false || $nombreNuits === false || $nombreNuits < 1 || Dates::lire($debutRecherche) === null) {
        $resultat['erreur'] = 'Saisissez un bungalow, une date valide et un nombre de nuits positif.';
    } else {
        try {
            $resultat['arrivee'] = (new ProchaineArriveeLibre(Base::ouvrir()))
                ->chercher($idBungalow, $nombreNuits, $debutRecherche);
        } catch (\InvalidArgumentException $erreur) {
            $resultat['erreur'] = $erreur->getMessage();
        }
    }

    page(['rechercheLibre' => $resultat]);
});

Flight::route('POST /devis', function (): void {
    $d = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();

    $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
    $stmt->execute(['id' => $d['id_bungalow']]);
    $bungalow = $stmt->fetch();

    $validation = new ValidationDemande();
    $erreurs = $validation->valider(
        $d['arrivee'],
        $d['depart'],
        $d['adultes'],
        $d['enfants'],
        $jour,
        $bungalow
    );

    if ($erreurs === []) {
        $nuitsMinimales = SejourMinimal::nuitsMinimales($d['arrivee'], $d['depart']);
        $nombreNuits = Dates::ecartJours($d['arrivee'], $d['depart']);
        if ($nombreNuits < $nuitsMinimales) {
            $erreurs[] = "séjour trop court (minimum : {$nuitsMinimales} nuits)";
        }

        $disponible = (new Disponibilite($db))->estDisponible(
            $d['id_bungalow'],
            $d['arrivee'],
            $d['depart']
        );

        if (!$disponible) {
            $erreurs[] = 'bungalow déjà réservé ou fermé pour ces dates';
        }
    }

    $resultat = [
        'erreurs' => $erreurs,
        'lignes' => [],
        'detail' => [],
        'reservable' => false,
    ];

    if ($erreurs === []) {
        $tarification = PrixNuits::calculer(
            (int) $bungalow['prix_base'],
            $d['arrivee'],
            $d['depart']
        );
        $nombreNuits = count($tarification['detail']);
        $hauteSaison = false;
        foreach ($tarification['detail'] as [$nuit]) {
            if (PrixNuits::estHauteSaison($nuit)) {
                $hauteSaison = true;
                break;
            }
        }

        $remise = Remise::meilleureRemise(
            $db,
            $tarification['sous_total'],
            $nombreNuits,
            $d['email'],
            $jour,
            $hauteSaison
        );
        $net = $tarification['sous_total'] - $remise['montant'];
        $taxe = Remise::calculerTaxe($d['adultes'], $nombreNuits);
        $total = $net + $taxe;
        $acompte = Remise::calculerAcompte($net, $d['arrivee'], $jour);

        $resultat['lignes'] = [
            ['Demande', 'acceptable'],
            ['Disponibilité', 'disponible'],
            ['Nombre de nuits', $nombreNuits . ' nuits'],
            ['Sous-total', $tarification['sous_total']],
            [
                'Remise (' . ($remise['type'] === 'aucune' ? 'aucune' : str_replace('_', ' ', $remise['type']))
                    . ', ' . $remise['pourcentage'] . ' %)',
                $remise['montant'],
            ],
            ['Net après remise', $net],
            ['Taxe de séjour (à payer sur place)', $taxe],
            ['Total', $total],
            ['Acompte à verser en ligne', $acompte],
        ];
        $resultat['detail'] = $tarification['detail'];
        $resultat['reservable'] = true;
    }

    page([
        'jour' => $jour,
        'saisie' => $d,
        'resultat' => $resultat,
    ]);
});

Flight::route('POST /annuler/@id', function (string $id): void {
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();
    $annulation = (new AnnulationReservation($db))->annuler((int) $id, $jour);

    if (!$annulation['ok']) {
        page(['jour' => $jour, 'message' => ['type' => 'erreur', 'texte' => $annulation['erreur']]]);
        return;
    }

    $calcul = $annulation['calcul'];
    $ar = static fn (int $montant): string => number_format($montant, 0, ',', ' ') . ' Ar';
    page([
        'jour' => $jour,
        'message' => [
            'type' => 'ok',
            'texte' => 'Annulation enregistrée. Pénalité : '
                . $ar($calcul['penalite'])
                . ' (' . $calcul['pourcentage'] . ' %), remboursement : '
                . $ar($calcul['remboursement'])
                . ', reste dû : ' . $ar($calcul['reste_du']) . '.',
        ],
    ]);
});

Flight::route('POST /reserver', function (): void {
    $d = demande();
    $jour = jourDuFormulaire();
    $resultat = (new Reservation(Base::ouvrir()))->reserver($d, $jour);
    page([
        'jour' => $jour,
        'saisie' => $d,
        'message' => ['type' => $resultat['ok'] ? 'ok' : 'erreur', 'texte' => $resultat['message']],
        'resultat' => $resultat['erreurs'] === [] ? null : [
            'erreurs' => $resultat['erreurs'], 'lignes' => [], 'detail' => [], 'reservable' => false,
        ],
    ]);
});

Flight::start();
