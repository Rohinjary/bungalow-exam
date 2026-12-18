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
| 7 | | Codex (GPT-6) | M’aider à préparer la table de décision et à corriger mon calcul R13/R14. | Gardée en partie. | J’ai réfléchi aux paliers et écrit une première version de `calculer()`. Codex a mis en forme la table dans `NOTES.md` et proposé une version corrigée du calcul et de `penalitePct()`. J’ai repris ces propositions dans mon modèle. | Codex a rejoué les sept cas Rakoto et Vanille du TP. | `9ca1929` |
| 8 | | Codex (GPT-6) | Relire mes méthodes SQL et mon contrôleur d’annulation. | Gardée. | J’ai écrit les premières versions des requêtes et du contrôleur. Codex a corrigé le nom de la colonne SQL, proposé les contrôles manquants dans le contrôleur et repéré les imports oubliés. J’ai ajouté les imports et vérifié que l’annulation fonctionnait. | Vérification de l’annulation logique et des refus sur une base de test par Codex. | `8de2d4c` |
| 9 | | Codex (GPT-6) | M’aider à mieux raconter mon travail dans les fichiers Markdown et à rédiger les réponses 5 et 6. | Gardée. | J’ai tenu mon journal et réfléchi aux seuils et aux informations à conserver. Codex a rédigé la formulation des deux réponses dans `NOTES.md` et amélioré la présentation des essais dans mes journaux. | Vérification des seuils du TP et des données conservées dans la réservation annulée. | |

## Bilan personnel

1. Pendant une vérification avec Codex, un premier essai Vanille utilisait un net de 1 566 000 Ar et un versement de 546 000 Ar. Les montants ne correspondaient pas au TP. Le test a été refait avec les valeurs de l’énoncé, 1 458 000 Ar et 438 000 Ar, et les résultats correspondaient.
2. J’ai écrit les premières versions du calcul, des requêtes et du contrôleur. La relecture m’a aidé à corriger le nom de la colonne de date, les imports et les refus à placer avant le calcul. J’ai ensuite vérifié que l’annulation fonctionnait.
3. Je sais expliquer R13 et R14 : la nuit d’arrivée fixe les seuils, le net sert à calculer la pénalité et le montant déjà versé permet de savoir s’il faut rembourser le client ou s’il lui reste quelque chose à payer.

## Déclaration

- [ ] J’ai relu ce journal et vérifié qu’il contient tous les usages de l’IA qui ont influencé mon code, mes essais et ma rédaction.
- [ ] Je peux expliquer et modifier le code que je livre, y compris les corrections proposées avec l’aide de l’IA.
