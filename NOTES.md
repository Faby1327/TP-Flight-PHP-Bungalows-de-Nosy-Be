# Notes du binôme

**Binôme :** HERITIANA Liantsoa Fabrice (A, ETU004075) et RAMAHARO Nomenjanahary Sandanirainy (B, ETU003917)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | HERITIANA Liantsoa Fabrice : validation de la demande (R1, R3, R4) | RAMAHARO Nomenjanahary Sandanirainy : disponibilité (R2) |
| 2 | HERITIANA Liantsoa Fabrice : saisons, majoration week-end et durée minimale (R5 à R7) | RAMAHARO Nomenjanahary Sandanirainy : remises, taxe et acompte (R8 à R12) |
| 3 | HERITIANA Liantsoa Fabrice : annulation et pénalités (R13, R14) | RAMAHARO Nomenjanahary Sandanirainy : réservation sûre et concurrence (R9, R15) |

## Architecture choisie

| Classe | Rôle |
|---|---|
| `Bungalows\Base` | Ouvre la base SQLite et initialise le schéma et les données de démonstration. |
| `Bungalows\Dates` | Valide et manipule les dates et calcule les nuits d'un séjour. |
| `Bungalows\ValidationDemande` | Vérifie l'existence du bungalow et les règles R1, R3 et R4 avant la disponibilité. |
| `Bungalows\PrixNuits` | Calcule le prix nuit par nuit selon la saison et le week-end, puis le sous-total (R5-R6). |
| `Bungalows\SejourMinimal` | Détermine le nombre minimal de nuits selon les nuits de fête et de haute saison (R7). |
| `Bungalows\CalculAnnulation` | Calcule les jours avant l’arrivée, le pourcentage de pénalité selon la saison, la pénalité, le remboursement et le reste dû (R13-R14). |
| `Bungalows\AnnulationReservation` | Vérifie si une réservation peut être annulée et enregistre son annulation sans supprimer sa ligne. |

La route `POST /devis` dans `public/index.php` récupère la demande, charge le bungalow, appelle la validation, contrôle la durée minimale et la disponibilité, puis calcule les prix et transmet le résultat à la vue. La route `POST /annuler/@id` délègue à `AnnulationReservation`, qui utilise `CalculAnnulation` et conserve la ligne avec le statut `ANNULEE`. La disponibilité R2 et les remises, taxes et acompte du niveau 2 sont la partie de la Personne B.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Date impossible : 30 février 2027 | Refuser avec « date invalide » seulement. | POST `/devis` avec arrivée `2027-02-30`. |
| 2 | R1 | Arrivée le jour simulé | Accepter cette borne (elle n'est pas dans le passé). | POST `/devis` avec arrivée et date simulée `2026-12-18` : « demande acceptable ». |
| 3 | R1 | Départ égal à l'arrivée | Refuser : le départ doit être strictement après l'arrivée. | POST `/devis` avec arrivée et départ `2027-02-10` : « départ pas après l'arrivée ». |
| 4 | R3 | Un enfant compte comme une demi-place, arrondie vers le haut | 2 adultes + 1 enfant font 3 places; refus dans Ylang (capacité 2). | POST `/devis` : refus « capacité (2 + 1 = 3 places pour 2) ». |
| 5 | R3 | Deux enfants occupent une place | 2 adultes + 4 enfants font 4 places; acceptation pour Vanille (capacité 4). | POST `/devis` : résultat « demande acceptable ». |
| 6 | R4 | Séjour de plus de 30 nuits | Refuser. | POST `/devis` du 10 février au 13 mars 2027 : « plus de 30 nuits ». |
| 7 | R4 | Aucun adulte | Refuser même si le nombre de personnes respecte la capacité. | POST `/devis` avec 0 adulte et 1 enfant : « au moins un adulte ». |
| 8 | R1 | Arrivée la veille du jour simulé | Refuser comme arrivée dans le passé. | POST `/devis` avec arrivée `2026-12-17`, jour `2026-12-18` : « arrivée dans le passé ». |
| 9 | R1 | Date invalide et autres erreurs simultanées | N'afficher que l'erreur de date invalide. | POST `/devis` avec date impossible : seul « date invalide » est rendu. |
| 10 | R5-R6 | Nuit de vendredi en basse saison | Appliquer uniquement la majoration week-end de 20 %. | Vanille, nuit du 5 février 2027 : 216 000 Ar. |
| 11 | R5-R6 | Nuit de vendredi en haute saison | Multiplier les coefficients haute saison et week-end. | Vanille, nuit du 16 juillet 2027 : 324 000 Ar. |
| 12 | R5-R6 | Séjour de jeudi à dimanche | Compter arrivée incluse, départ exclu et sommer chaque prix de nuit. | Vanille, 4 au 7 février 2027 : 3 nuits, sous-total 612 000 Ar. |
| 13 | R7 | Séjour de 3 nuits incluant le 24 décembre | Refuser : minimum 5 nuits si une nuit est entre le 24 décembre et le 1er janvier inclus. | Vanille, 24–27 décembre 2027 : refus « minimum : 5 nuits ». |
| 14 | R7 | Séjour de 2 nuits incluant le 15 juillet | Refuser : minimum 3 nuits si au moins une nuit est de haute saison. | Vanille, 14–16 juillet 2027 : refus « minimum : 3 nuits ». |
| 15 | R7 | Séjour de 3 nuits en haute saison, hors période festive | Accepter au regard de la durée minimale. | Vanille, 20–23 décembre 2027 : 3 nuits, minimum 3. |
| 16 | R13 | Annulation 14, 7 ou 5 jours avant une arrivée hors haute saison | Appliquer respectivement 0 %, 30 % ou 70 % du net; calculer remboursement et reste dû. | Cas Rakoto de l'énoncé : pénalités 0, 136 800 et 319 200 Ar. |
| 17 | R14 | Arrivée en haute saison, annulation 28, 13, 4 ou 3 jours avant | Appliquer respectivement 0 %, 70 %, 70 % ou 100 %; les seuils sont doublés. | Cas d'une arrivée le 10 août : montants de l'énoncé vérifiés, dont 1 020 600 Ar à 13 et 4 jours. |
| 18 | R13 | Annulation le jour de l'arrivée | Considérer 0 jour avant et appliquer 100 %. | Calcul : net 456 000 Ar, versé 137 000 Ar, reste dû 319 000 Ar. |
| 19 | Annulation | Réservation inconnue ou déjà annulée | Refuser sans modifier la base. | POST `/annuler` avec identifiant inconnu, puis deuxième tentative sur une annulation déjà enregistrée. |
| 20 | Annulation | Annuler le jour du départ ou avec une date invalide | Refuser et laisser la réservation confirmée. | POST `/annuler` avec jour égal au départ ou date mal formée; état de la ligne contrôlé en base. |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 jours ou plus (28 ou plus en haute saison) | 0 % | 0 % |
| 7 à 13 jours (14 à 27 en haute saison) | 30 % | 30 % |
| 2 à 6 jours (4 à 13 en haute saison) | 70 % | 70 % |
| 0 à 1 jour, ou arrivée dépassée (0 à 3 en haute saison) | 100 % | 100 % |

## Réponses aux questions

1. Deux séjours se chevauchent si `arrivée1 < départ2` et `arrivée2 < départ1`. Ces deux comparaisons excluent les séjours qui se touchent seulement au jour de départ/arrivée.
2. Une arrivée le jour du départ est possible : un client quitte le bungalow le matin et le suivant arrive après le départ, sans partager la même nuit.
3. À compléter lorsque la question correspondante sera abordée.
4. À compléter lorsque la question correspondante sera abordée.
5. Pour une arrivée le 14 juillet, qui n'est pas en haute saison, une annulation 13 jours avant donne 30 %. Pour une arrivée le 15 juillet, en haute saison, les seuils sont doublés : 13 jours tombe dans le palier 4 à 13 jours, donc la pénalité est de 70 %.
6. À compléter lorsque la question correspondante sera abordée.
7. À compléter lorsque la question correspondante sera abordée.

## Bogue le plus instructif

Lors du premier test, le refus de capacité indiquait le nombre total de places calculé.
Le format de l'exercice devait aussi montrer le calcul des places occupées par les enfants.
La règle exige d'arrondir leur demi-place à l'entier supérieur.
Le message a été rendu explicite, par exemple `2 + 1 = 3 places pour 2`.
Le cas Ylang avec 2 adultes et 1 enfant confirme le refus attendu.

## Bonus B : déclencheur SQLite

Le fichier `bonus-declencheur.sql` crée un déclencheur `BEFORE INSERT` sur `reservation`. Il refuse une nouvelle ligne `CONFIRMEE` si une réservation déjà `CONFIRMEE` du même bungalow partage au moins une nuit. Les bornes sont semi-ouvertes : le départ et l'arrivée le même jour restent compatibles. Les réservations annulées ne bloquent pas.

Exemple de preuve avec deux insertions directes, après avoir chargé `schema.sql`, `seed.sql` et `bonus-declencheur.sql` dans la base :

```sql
-- Période libre : cette insertion est acceptée.
INSERT INTO reservation
  (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
VALUES
  (1, 'Test libre', 'libre@exemple.mg', '2027-01-17', '2027-01-19', 2, 0, 'CONFIRMEE', 100000, 0, 30000, '2026-12-18');

-- Chevauche la réservation de Rakoto du 10 au 14 janvier : erreur CHEVAUCHEMENT.
INSERT INTO reservation
  (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
VALUES
  (1, 'Test conflit', 'conflit@exemple.mg', '2027-01-12', '2027-01-13', 2, 0, 'CONFIRMEE', 100000, 0, 30000, '2026-12-18');
```

Vérification effectuée dans une base SQLite en mémoire : la première insertion passe et la seconde lève `CHEVAUCHEMENT`.

**Question bonus.** Non, le déclencheur ne rend pas `BEGIN IMMEDIATE` inutile. Le déclencheur protège la base au moment de l'insertion, y compris contre un `INSERT` externe qui ne passe pas par l'application. `BEGIN IMMEDIATE` garde le contrôle de disponibilité et l'insertion de la route dans la même transaction; le service peut donc refuser proprement avant l'insertion et ne pas baser sa décision sur une disponibilité devenue périmée. Les deux mécanismes se complètent.
