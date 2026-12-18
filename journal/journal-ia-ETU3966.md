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

## Bilan personnel

1. J’ai participé à la mise en place des règles dans le modèle et à l’affichage du résultat dans le contrôleur. Codex m’a proposé du code et des cas de test. J’ai vérifié moi-même avec `curl` qu’une demande pour le 30 février était refusée.
2. Je peux expliquer le retour immédiat de R1 avec le cas du 30 février. On affiche le refus de date seul et on s’arrête avant de calculer la durée.
3. Pour R3, cinq enfants comptent pour trois places. Avec deux adultes, il faut donc cinq places et Vanille en a quatre.

## Déclaration

- [ ] Ce journal est complet : tous les usages de l’IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l’ensemble du code livré.
