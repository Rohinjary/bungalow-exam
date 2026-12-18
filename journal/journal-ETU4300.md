# Journal de bord individuel

**Nom et prénom :** ANDRIANARIVONINOMBANA Ny Hanja Navalona
**Numéro étudiant :** ETU4300
**Binôme avec :** RAZANAJATOVO ANDRIANIMERINA Rohinjary (ETU3966)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 11h45 | 0 | Structure MVC et squelettes des classes | `69bcdb9` | Page, devis provisoire, annulation « à faire » | Contrat des méthodes fixé avec Rohinjary |
| 2 | 18/12 12h15 | 1 | Disponibilité : requête de chevauchement réservations et fermetures, option ignorer (R2) | `f19d33a` | 7 essais R2 conformes (4 refus, 3 acceptés) | Inégalités strictes, sinon 16 → 18 refusé à tort |
| 3 | 18/12 12h20 | 1 | Réponses aux questions 1 et 2, cas limites R2 dans NOTES.md | `bf51679` | Tableau des 4 chevauchements vérifié à la main | |
| 4 | 18/12 13h30 | 2 | Séjours terminés du client par e-mail (R9) | `e0a6fb4` | Faly : 5, RAKOTO (majuscules) : 2, inconnu : 0 | Séjour futur non compté |
| 5 | 18/12 13h45 | 2 | Remises non cumulables, taxe, acompte (R8 à R12) | `192fbb6` | Exemples A à H conformes au sujet (9 sur 9) | |
| 6 | 18/12 13h50 | 2 | Affichage du devis complet et du détail nuit par nuit | `1bcfc38` | Page : exemple D, bouton « Réserver » affiché | |
| 7 | 18/12 14h10 | 2 | Questions 3 et 4, cas limites R9 et R12 dans NOTES.md | `bf51679` | | |
| 8 | 18/12 15h30 | 3 | Réservation dans une transaction BEGIN IMMEDIATE (R15) | `2b351b0` | Août 2027 : net 1 458 000, versé 438 000 ; même séjour 2 fois : refus | `exec()` sans `$this->db->` corrigé |
| 9 | 18/12 15h45 | 3 | Route POST /reserver, contrôles refaits côté serveur | `ec87d48` | Nom vide et e-mail invalide : 2 refus | Condition `filter_var` inversée, corrigée |
| 10 | 18/12 15h55 | 3 | Script concurrence.php (deux connexions) | `f572bab` | (a) 2 réservations sans verrou ; (b) database is locked puis occupé, 1 seule réservation | |
| 11 | 18/12 16h00 | 3 | Question 7, cas limite, capture réservation | `74f5c33` | concurrence.php collé en preuve dans NOTES.md | |
| 12 | 18/12 16h20 | 3 | Tests de fin de niveau 3 sur dev (base neuve) | — | 7 annulations du sujet, déjà annulée, séjour terminé, recréation après annulation, R9 : 2 / 3 / 2 | Tout conforme |
| 13 | 18/12 16h40 | Bonus | Déclencheur CHEVAUCHEMENT (bonus B) | `3cdb2ff` | 2 INSERT directs : le second refusé, 1 seule réservation | Arrivée le jour d'un départ et réservation annulée : non bloquées |
| 14 | 18/12 16h45 | Bonus | Script de démonstration et question bonus | `5d26243` | php bonus-declencheur.php | |
## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `5e6f482` | Validation conforme aux 8 essais (date invalide seule, R3 et R4 cumulés) ; le refus de capacité ne donne pas le nombre de places demandées : proposé « Capacité dépassée : X places demandées pour Y. » | `6eb30c7` |
| 2 | `0432280` | Saisons, week-end et séjour minimal conformes (bornes incluses, 5 nuits prioritaire) ; le coefficient 150 est écrit en dur dans coefficientSaison et estHauteSaison : proposé des constantes HAUTE, MOYENNE, BASSE | |
| 3 | `8de2d4c` | Annulations conformes aux 7 essais du sujet (seuils doublés en haute saison sur la seule nuit d'arrivée) ; le message affiche « 136800 Ar » sans séparateur : proposé number_format($montant, 0, ',', ' ') comme dans la page | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 2 | `niveau-2` | `f81bfd4` |
| Bonus | `bonus` | `0bede69` |
