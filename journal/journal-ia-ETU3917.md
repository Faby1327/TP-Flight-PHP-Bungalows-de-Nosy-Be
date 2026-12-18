# Journal d'usage de l'IA individuel

**Nom et prénom :** RAMAHARO Nomenjanahary Sandanirainy
**Numéro étudiant :** ETU3917
**Binôme avec :** HERITIANA Liantsoa Fabrice (ETU4075)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 12h49 | Claude | creer la fonction nombreConflits | Gardée, à relire | Classe `Disponibilite` créée dans `src/` avec une requête SQL paramétrée | Essais SQLite : chevauchements, limites d'arrivée/départ, fermeture, réservation annulée et exclusion; syntaxe PHP vérifiée | `909fcab` |
| 2 | 13h05 | claude | corrige  route pour tester la disponibilité depuis le formulaire | Gardée, à relire | Route POST `/devis` ajoutée; vérifie les dates et le bungalow puis appelle `Disponibilite` | Essais HTTP avec `curl` : période libre, conflit de réservation, fermeture et date invalide; syntaxe PHP vérifiée | `06991af` |
| 3 | 14h17 | gemini |   préparer des données de test  dans `Remise.php` | Gardée, à relire | Ajout du calcul du pourcentage selon le nombre de nuits et du montant arrondi; tests de seuils et d'arrondi dans `tests/remise.php` | `php tests/remise.php` : 6 cas réussis | `7f4898d` |
| 4 | 16h07 | Claude | faire la réservation atomique et montrer la course entre deux connexions SQLite (R9, R15). | Modifiée : service `Reservation` avec validation, devis, disponibilité et insertion sous `BEGIN IMMEDIATE`; script `concurrence.php` montre le contrôle périmé sans verrou et le refus sous verrou. | Relire le service et exécuter le script. | `php -l` sur les fichiers PHP concernés; `php concurrence.php` confirme le doublon sans verrou, le refus sous verrou et le refus du doublon après validation. | `e46d57e` |
| 5 | 16h07 | Codex | Ajouter le déclencheur SQL du bonus B et vérifier les insertions directes qui se chevauchent. | Modifiée : `bonus-declencheur.sql` refuse les séjours confirmés qui partagent une nuit dans le même bungalow avec `CHEVAUCHEMENT`. | Ajouter au fichier SQL le test d'une période libre et d'une période en conflit; expliquer son rôle dans `NOTES.md`. | Base SQLite en mémoire : insertion libre acceptée; insertion chevauchante refusée avec `CHEVAUCHEMENT`. | À renseigner après le commit |


## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
