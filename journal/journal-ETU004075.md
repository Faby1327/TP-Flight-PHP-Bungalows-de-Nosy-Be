# Journal de bord individuel

**Nom et prénom :** HERITIANA Liantsoa Fabrice
**Numéro étudiant :** ETU004075
**Binôme avec :** RAMAHARO Nomenjanahary Sandanirainy (ETU003917)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12/2026, heure non relevée | 1 | Ajout des validations R1, R3 et R4 | `95f1327` | Date invalide; Ylang 2 adultes + 1 enfant refusé; Vanille 2 adultes + 4 enfants accepté; séjour de plus de 30 nuits refusé | Route `/devis` et classe `ValidationDemande`. |
| 2 | 18/12/2026, 14:21 | 2 | Calcul des prix nuit par nuit (R5-R6) | `7a3b64f` | Vanille, 4–7 février 2027 : 612 000 Ar; nuit du 16 juillet : 324 000 Ar | Route `/devis` et classe `PrixNuits`. |
| 3 | 18/12/2026, 14:27 | 2 | Contrôle de durée minimale (R7) | `fd0e12b` | Noël : minimum 5 nuits; haute saison : minimum 3; saison basse : minimum 1 | Vérifications des cas du sujet et des seuils. |
| 4 | 18/12/2026, 15:32 | 3 | Calcul des pénalités d'annulation (R13-R14) | `25f2e97` | Vérification des paliers hors et en haute saison; pénalité, remboursement et reste dû | Première étape : logique de calcul, sans route d’annulation. |
| 5 | 18/12/2026, 15:37 | 3 | Route d'annulation et enregistrement logique | `e8f218c` | 30 % hors saison et 70 % haute saison; refus des inconnues, doublons, dates invalides et séjour terminé | Mise à jour logique vérifiée en base; champ « Date du jour (simulation) » transmis à la route; message donne pénalité, remboursement et reste dû. |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | À compléter après relecture du travail de la Personne B. | | |

## Étiquettes de fin de niveau repérées dans le dépôt

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` (tag existant) | `0a0ab2a` |
| 2 | À créer : `niveau-2` (tag absent) | Commit de fin repéré : `4258491` |
| 3 | À créer en fin de niveau : `niveau-3` (niveau du binôme en cours) | Dernier commit de ma partie : `e8f218c` |
