# Journal d'usage de l'IA individuel

**Nom et prénom :** HERITIANA Liantsoa Fabrice
**Numéro étudiant :** ETU004075
**Binôme avec :** RAMAHARO Nomenjanahary Sandanirainy (ETU003917)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 18/12/2026 | Assistant IA (Copilot SDK dans VS Code) | Explications et aide au démarrage des contrôles R1, R3 et R4 dans `/devis`. | Explications et proposition de code gardées après vérification. | Classe `ValidationDemande` et route ajoutées. | Tests POST : dates, adultes, capacité et durée maximale; syntaxe PHP valide. | `95f1327` |
| 2 | 18/12/2026 | Assistant IA (Copilot SDK dans VS Code) | Explications et aide pour les calculs saison/week-end (R5-R6). | Règles et code proposés gardés après vérification des exemples. | Classe `PrixNuits`; détail nuit par nuit et sous-total affichés. | 4–7 février : 612 000 Ar; 5 février : 216 000 Ar; 16 juillet : 324 000 Ar. | `7a3b64f` |
| 3 | 18/12/2026 | Assistant IA (Copilot SDK dans VS Code) | Explications et aide sur la durée minimale (R7). | Règle et code proposés gardés après vérification. | Contrôle du minimum ajouté dans `/devis`. | 24–27 décembre refusé; 14–16 juillet refusé; 20–23 décembre accepté. | fd0e12b |
| 4 | 18/12/2026 | Assistant IA (Copilot SDK dans VS Code) | Explication de l’écart entre le devis attendu et les montants affichés. | Montants expliqués par le bungalow sélectionné; défaut d’unité corrigé. | Nombre de nuits affiché en « nuits », pas en ariary. | Ylang : 408 000 Ar; Vanille : 612 000 Ar; « 3 nuits » affiché correctement. | fd0e12b |
| 5 | 18/12/2026 | Assistant IA (Copilot SDK dans VS Code) | Explications sur les paliers de pénalité et les seuils doublés en haute saison (R13-R14). | Règles appliquées aux exemples de l'énoncé. | Classe `CalculAnnulation` et table de décision des pénalités ajoutées pour cette première étape. | Huit cas hors/haute saison, remboursement, reste dû et arrondi vérifiés en PHP. | `25f2e97` |
| 6 | 18/12/2026 | Assistant IA (Copilot SDK dans VS Code) | Explications et aide pour relier R13-R14 à la route d'annulation, sans supprimer la réservation. | Route et classe conservées; champ de date supplémentaire écarté pour respecter le champ unique « Date du jour (simulation) » du sujet. | Classe `AnnulationReservation` et route `/annuler/@id`; la date simulée reste envoyée à la route. | Réussite : hors saison 136 800 Ar; haute saison 1 020 600 Ar; refus vérifiés pour inconnue, déjà annulée, date invalide et date de départ. | À renseigner après commit |

## Bilan personnel (à compléter par l'étudiant)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
