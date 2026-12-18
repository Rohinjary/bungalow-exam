# Journal d'usage de l'IA individuel (exemple rempli)

**Nom et prénom :** ANDRIANARIVONINOMBANA Ny Hanja Navalona
**Numéro étudiant :** ETU4300
**Binôme avec :** RAZANAJATOVO ANDRIANIMERINA Rohinjary (ETU3966)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 18/12 12h15 | 1 | Disponibilité : requête de chevauchement réservations et fermetures, option ignorer (R2) | `f19d33a` | 7 essais R2 conformes (4 refus, 3 acceptés) | Inégalités strictes, sinon 16 → 18 refusé à tort |
| 2 | 18/12 12h20 | 1 | Réponses aux questions 1 et 2, cas limites R2 dans NOTES.md | `bf51679` | Tableau des 4 chevauchements vérifié à la main | |

## Bilan personnel

1. L'IA a proposé `<=` pour le chevauchement. Je l'ai repéré avec le tableau fait à la main avant de coder : le cas « 10 → 14 et 14 → 16 » devait donner « pas de chevauchement ».
2. J'ai compris pourquoi la comparaison de textes `AAAA-MM-JJ` fonctionne pour les dates.
3. R14 : seule la nuit d'arrivée décide de la saison de l'annulation, pas le reste du séjour.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
