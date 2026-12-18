# Journal d'usage de l'IA individuel

**Nom et prénom :** RAZANAJATOVO ANDRIANIMERINA Rohinjary
**Numéro étudiant :** ETU3966
**Binôme avec :** ANDRIANARIVONINOMBANA Ny Hanja Navalona (ETU4300)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d’essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | | Codex (GPT-6) | Expliquer les règles R1, R4 et R3 et proposer du code PHP pour les appliquer dans `DemandeModel`. | Gardée en grande partie. | J’ai travaillé sur les contrôles de dates, de durée et de capacité à partir des propositions de Codex. J’ai fait un commit par règle pour suivre mes changements. | J’ai envoyé le 30 février avec `curl` et obtenu le message de date invalide. | `1882432`, `c9b04e6`, `5e6f482` |
| 2 | | Codex (GPT-6) | Montrer comment transmettre les refus ou le message de succès à la vue dans `devis()`. | Gardée. | J’ai travaillé sur `devis()` en m’appuyant sur l’exemple de Codex pour passer la saisie, les refus et le message de succès à la vue. | Relecture de l’appel à `analyser()` et du passage de `saisie` et `resultat` à `page()`. | `8719122` |
| 3 | | Codex (GPT-6) | Relire les quatre tâches intégrées, rejouer les essais et m’aider à mettre à jour mes journaux. | Gardée. | J’ai fourni mon résultat `curl` et demandé une relecture après l’intégration. | Codex a rejoué les 8 cas du TP et 4 essais complémentaires avec PHP 8.1. | `1882432`, `c9b04e6`, `5e6f482`, `8719122` (commits relus) |
| 4 | | Codex (GPT-6) | Relire le squelette de tarification, proposer des exemples PHP pour R5 à R7 et des essais. | Gardée en partie. | J’ai travaillé sur le code des saisons et du week-end dans `TarifModel` en m’appuyant sur les propositions de Codex. J’ai gardé la méthode de détail du squelette. | Codex a rejoué les dates et comparé les sous-totaux aux exemples du TP. | `0432280`, `30de2d2`, `b08aacd` |
| 5 | | Codex (GPT-6) | Vérifier les cas du niveau 2 et identifier l’erreur sur le séjour minimal. | Gardée. | J’ai corrigé `nuitsMinimum()` avec la condition proposée et j’ai fait un commit de correction. | J’ai testé R7 après correction. Codex a revérifié les trois valeurs avec PHP : 5, 3 et 3. | `2ee3b29`, `a2e4b7f` |
| 6 | | Codex (GPT-6) | Comprendre pourquoi le devis affiche seulement « Demande acceptable » et où raccorder l’affichage. | Gardée (explication). | J’ai repéré le passage du devis du contrôleur à la vue pour l’intégration avec B. | Relecture du chemin de succès dans `DevisController` et des champs attendus par la vue. | |

## Bilan personnel

1. J’ai participé à la mise en place des règles dans le modèle et à l’affichage du résultat dans le contrôleur. Codex m’a proposé du code et des cas de test. J’ai vérifié moi-même avec `curl` qu’une demande pour le 30 février était refusée.
2. Je peux expliquer le retour immédiat de R1 avec le cas du 30 février. On affiche le refus de date seul et on s’arrête avant de calculer la durée.
3. Pour R3, cinq enfants comptent pour trois places. Avec deux adultes, il faut donc cinq places et Vanille en a quatre.

## Déclaration

- [ ] Ce journal est complet : tous les usages de l’IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l’ensemble du code livré.
