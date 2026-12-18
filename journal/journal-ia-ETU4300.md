# Journal d'usage de l'IA individuel

**Nom et prénom :** ANDRIANARIVONINOMBANA Ny Hanja Navalona
**Numéro étudiant :** ETU4300
**Binôme avec :** RAZANAJATOVO ANDRIANIMERINA Rohinjary (ETU3966)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 11h20 | Claude (Anthropic), Opus 5.5 | Partage des tâches du binôme et squelettes des classes MVC dans `src/` | Modifiée | Organisation Git corrigée : branches `features/` fusionnées dans `dev`, puis `dev` dans `main` en fin de niveau | Page, devis provisoire, routes `/reserver` et `/annuler` testées | `69bcdb9` |
| 2 | 12h00 | Claude (Anthropic), Opus 5.5 | Requête SQL de disponibilité avec fermetures et réservation à ignorer (R2) | Gardée | Relue ligne par ligne ; condition vérifiée sur le tableau des 4 cas fait à la main | 7 essais R2 conformes | `f19d33a` |
| 3 | 12h15 | Claude (Anthropic), Opus 5.5 | Formulation des réponses aux questions 1 et 2 | Modifiée | Réécrit avec mes mots, exemple du ménage entre deux clients gardé | Relecture avec le tableau des 4 chevauchements | `bf51679` |
| 4 | 12h35 | Claude (Anthropic), Opus 5.5 | Aide à la relecture du code de validation de Rohinjary | Gardée | Remarque sur le message de capacité reformulée pour Rohinjary | 8 essais de validation rejoués | `e204ae9` |
| 5 | 13h05 | Claude (Anthropic), Opus 5.5 | Squelette à trous pour compter les séjours terminés (R9) | Modifiée | J'ai complété les TODO ; ma première version était fausse (`TRIM(LOWER(email = :email))` et `depart = :jour`), corrigée après explication | Faly : 5, RAKOTO : 2, inconnu : 0 | `e0a6fb4` |
| 6 | 13h20 | Claude (Anthropic), Opus 5.5 | Squelette à trous du devis : remises, taxe, acompte (R8 à R12) | Modifiée | J'ai complété les TODO 3 à 9 ; faute `$nuit` au lieu de `$nuits` corrigée ; TODO 10 et 11 donnés par l'IA et expliqués | Exemples A à H (prix provisoires) | `192fbb6` |
| 7 | 13h55 | Claude (Anthropic), Opus 5.5 | Squelette à trous pour réafficher le devis dans la page | Modifiée | J'ai complété les TODO 12 et 13 | Page : exemple D, bouton « Réserver » | `1bcfc38` |
| 8 | 15h00 | Claude (Anthropic), Opus 5.5 | Squelette à trous de la réservation sûre (BEGIN IMMEDIATE) | Modifiée | TODO complétés ; corrigé `exec()` sans `$this->db->` | Août 2027 réservé ; même séjour 2 fois : refus | `2b351b0` |
| 9 | 15h30 | Claude (Anthropic), Opus 5.5 | Squelette à trous de la route POST /reserver | Modifiée | TODO complétés ; condition `filter_var` inversée corrigée | Nom vide et e-mail invalide : 2 refus | `ec87d48` |
| 10 | 15h50 | Claude (Anthropic), Opus 5.5 | Squelette à trous de concurrence.php | Modifiée | TODO 11 et 12 complétés | (a) double réservation ; (b) database is locked puis 1 seule | `f572bab` |
| 11 | 16h30 | Claude (Anthropic), Opus 5.5 | Déclencheur SQL CHEVAUCHEMENT, script de démonstration et argumentation de la question bonus | Gardée | Relu ; condition vérifiée identique à compterConflits du niveau 1 | Second INSERT refusé, 1 seule réservation | `3cdb2ff` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment je l'ai repéré : au départ, l'IA m'a fait fusionner mes branches directement dans `main`. Je l'ai corrigée, car notre organisation passe par `dev` et ne fusionne dans `main` qu'en fin de niveau, avec l'étiquette.
2. Une chose comprise grâce à elle : la condition de chevauchement `arrivee_existante < depart_demande ET depart_existant > arrivee_demande`, et pourquoi les inégalités strictes permettent d'arriver le jour d'un départ.
3. Une règle que je sais maintenant expliquer sans elle : R10, les remises ne se cumulent pas ; on garde la plus forte, et à égalité la longue durée gagne (d'où le `>=`).

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.