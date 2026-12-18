# Journal d'usage de l'IA individuel

**Nom et prénom :** HERITIANA Liantsoa Fabrice
**Numéro étudiant :** ETU004075
**Binôme avec :** RAMAHARO Nomenjanahary Sandanirainy (ETU003917)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 18/12/2026, 13:25 | Assistant IA (Copilot SDK dans VS Code) | Comprendre les règles du niveau 1 pour la Personne A, puis implémenter R1, R3, R4 et la route `/devis`. | Approche gardée et relue; les règles doivent rester dans une classe `src/`, appelée par une route courte. | Ajout de `ValidationDemande`, branche `/devis` et vérification des erreurs. | Syntaxe PHP; POST `/devis` testé avec date impossible, arrivée le jour simulé, arrivée passée, départ égal à l'arrivée, absence d'adulte, capacité dépassée ou valide et séjour de plus de 30 nuits. | `95f1327` |
| 2 | 18/12/2026, 14:21 | Assistant IA (Copilot SDK dans VS Code) | Implémenter R5-R6 uniquement : tarif par nuit selon saison et week-end, en gardant R7 pour l'étape suivante. | Approche retenue après comparaison avec les coefficients et exemples du sujet. | Ajout de `PrixNuits`; affichage du sous-total et détail nuit par nuit dans `/devis`; mise à jour des notes et journaux. | Vérifiés : jeudi 4 février = 180 000 Ar; vendredi 5 février = 216 000 Ar; vendredi 16 juillet = 324 000 Ar; séjour du 4 au 7 février = 3 nuits et 612 000 Ar; bornes du 15 juillet, 16 septembre, 15 décembre et 6 janvier. | À renseigner après commit |

## Bilan personnel (à compléter par l'étudiant)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
