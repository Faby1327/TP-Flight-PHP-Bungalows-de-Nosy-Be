# Journal de bord individuel

**Nom et prénom :** RAMAHARO Nomenjanahary Sandanirainy
**Numéro étudiant :** ETU3917
**Binôme avec :** HERITIANA Liantsoa Fabrice (ETU4075)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12/2026 12h49 | 1 | Contrôle de disponibilité (R2) | `909fcab` | Chevauchement, arrivée le jour d'un départ, fermeture, réservation annulée et exclusion d'une réservation |  |
| 2 | 18/12/2026 13h05 | 1 | Route de test de disponibilité | `06991af` | `curl` : période libre, réservation en conflit, fermeture et date invalide | Route de test R2; fusionner avec les validations de la personne A |
| 3 | 18/12/2026 14h17 | 2 | Remise de longue durée (R8, R10) | `7f4898d` | 6 tests : seuils de nuits et arrondi du montant | À intégrer au calcul complet du devis |
| 4 | 18/12/2026 14h26 | 2 | Remises, taxe et acompte (R8–R12) | `009a3e7` | Remises durée/fidélité, comptage des séjours terminés, priorité en cas d’égalité, taxe plafonnée à 7 nuits et acompte à 6/7 jours | Testé avec `php tests/remise.php` |
| 5 | 18/12/2026 16h07 | 3 | Réservation sûre et preuve de concurrence (R9, R15) | `e46d57e` | `php concurrence.php` : 2 réservations passent sans verrou; sous `BEGIN IMMEDIATE`, la seconde est refusée et une réservation confirmée bloque ensuite le doublon | Service avec `BEGIN IMMEDIATE`, validation, calcul du devis et disponibilité dans la transaction |
| 6 | 18/12/2026 16h07 | Bonus | Déclencheur SQL contre les chevauchements | À renseigner après le commit | Base SQLite en mémoire : insertion libre acceptée, insertion chevauchante refusée avec `CHEVAUCHEMENT` | Déclencheur et démonstration expliqués dans `bonus-declencheur.sql` et `NOTES.md` |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | | | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `0a0ab2a`|
| 2 | `niveau-2` | `4258491`|
| 3 | `niveau-3` | `061a6b9`|
