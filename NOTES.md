# Notes du binôme

**Binôme :** HERITIANA Liantsoa Fabrice (A, ETU004075) et RAMAHARO Nomenjanahary Sandanirainy (B, ETU003917)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | HERITIANA Liantsoa Fabrice : validation de la demande (R1, R3, R4) | RAMAHARO Nomenjanahary Sandanirainy : disponibilité (R2) |
| 2 | HERITIANA Liantsoa Fabrice : saisons, majoration week-end et durée minimale (R5 à R7; R5-R6 en cours) | RAMAHARO Nomenjanahary Sandanirainy : remises, taxe et acompte (R8 à R12) |
| 3 | | |

## Architecture choisie

| Classe | Rôle |
|---|---|
| `Bungalows\Base` | Ouvre la base SQLite et initialise le schéma et les données de démonstration. |
| `Bungalows\Dates` | Valide et manipule les dates et calcule les nuits d'un séjour. |
| `Bungalows\ValidationDemande` | Vérifie l'existence du bungalow et les règles R1, R3 et R4 avant la disponibilité. |
| `Bungalows\PrixNuits` | Calcule le prix nuit par nuit selon la saison et le week-end, puis le sous-total (R5-R6). |

La route `POST /devis` dans `public/index.php` récupère la demande, charge le bungalow, appelle la validation, la disponibilité et le calcul des prix, puis transmet les erreurs ou le résultat à la vue. La disponibilité R2 et les remises, taxes et acompte du niveau 2 sont la partie de la Personne B. R7 (durée minimale) reste à réaliser dans la seconde étape de la Personne A.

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

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| À compléter au niveau 3 selon R13 et R14. | | |

## Réponses aux questions

1. Deux séjours se chevauchent si `arrivée1 < départ2` et `arrivée2 < départ1`. Ces deux comparaisons excluent les séjours qui se touchent seulement au jour de départ/arrivée.
2. Une arrivée le jour du départ est possible : un client quitte le bungalow le matin et le suivant arrive après le départ, sans partager la même nuit.
3. À compléter lorsque la question correspondante sera abordée.
4. À compléter lorsque la question correspondante sera abordée.
5. À compléter lorsque la question correspondante sera abordée.
6. À compléter lorsque la question correspondante sera abordée.
7. À compléter lorsque la question correspondante sera abordée.

## Bogue le plus instructif

Lors du premier test, le refus de capacité indiquait le nombre total de places calculé.
Le format de l'exercice devait aussi montrer le calcul des places occupées par les enfants.
La règle exige d'arrondir leur demi-place à l'entier supérieur.
Le message a été rendu explicite, par exemple `2 + 1 = 3 places pour 2`.
Le cas Ylang avec 2 adultes et 1 enfant confirme le refus attendu.
