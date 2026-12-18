# Notes du binôme

**Binôme :** RAZANAJATOVO ANDRIANIMERINA Rohinjary (A) et ANDRIANARIVONINOMBANA Ny Hanja Navalona (B)
**Groupe / classe :** P18 B

## Répartition du travail

| Niveau | Personne A                                                  | Personne B                                                        |
| ------ | ----------------------------------------------------------- | ----------------------------------------------------------------- |
| 1      | Validation de la demande (R1, R3, R4)                       | Disponibilité (R2) : requête de chevauchement, option d'exclusion |
| 2      | Saisons, week-end, prix des nuits, séjour minimal (R5 à R7) | Séjours terminés, remises, taxe, acompte (R8 à R12)               |
| 3      | Annulation et table de décision (R13, R14)                  | Réservation sûre (R9, R15), concurrence.php                       |
| Bonus  | Prochaine arrivée libre                                     | Déclencheur CHEVAUCHEMENT                                         |

## Architecture choisie

- `src/Calcul.php` : arrondi entier à l'ariary le plus proche (aucun float).
- `src/Models/BungalowModel.php` : lecture d'un bungalow.
- `src/Models/DemandeModel.php` : validation de la demande (R1, R3, R4).
- `src/Models/ReservationModel.php` : requêtes sur les réservations (disponibilité, séjours terminés, réservation en transaction, annulation logique).
- `src/Models/TarifModel.php` : saison, week-end, prix des nuits, séjour minimal (R5 à R7).
- `src/Models/DevisModel.php` : remises, taxe, acompte et lignes du devis (R8 à R12).
- `src/Models/AnnulationModel.php` : pénalité, remboursement, reste dû (R13, R14).
- `src/Controllers/` : un contrôleur par route (Devis, Reservation, Annulation) ; les routes de `public/index.php` tiennent sur une ligne.

## Cas limites repérés (au moins 5)

| N°  | Exigence | Cas limite                                                                             | Décision prise                                                                                                  | Comment vérifié                                     |
| --- | -------- | -------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------- | --------------------------------------------------- |
| 1   | R2       | Arrivée le jour du départ d'un autre client (Ylang 16 → 18 après Rasoa 14 → 16)        | Accepté : inégalités strictes `<` et `>`                                                                        | Essai curl : accepté                                |
| 2   | R2       | Départ le jour du début d'une fermeture (Vanille 27 février → 1er mars)                | Accepté : `fin` et `debut` traités comme départ et arrivée                                                      | Essai curl : accepté ; 2 → 4 mars refusé            |
| 3   | R9       | E-mail « RAKOTO@exemple.mg » en majuscules ou avec espaces                             | Même client : LOWER(TRIM()) des deux côtés                                                                      | Exemple D2 : 5 %                                    |
| 4   | R9       | Séjour dont le départ est le jour même                                                 | Compté comme terminé (`depart <= jour`) ; un séjour futur ne compte pas                                         | Faly : 5 séjours, février 2027 non compté           |
| 5   | R12      | Arrivée exactement 7 jours après la date du jour                                       | 30 % : seul un délai strictement inférieur à 7 exige le net entier                                              | Calcul à la main ; exemple G (3 jours) : net entier |
| 6   | R15      | Réservation avec nom vide ou e-mail invalide (champs facultatifs pour un simple devis) | Refusée : nom et e-mail valides obligatoires pour réserver (colonnes NOT NULL, e-mail utilisé pour la fidélité) | curl : deux refus affichés ensemble                 |

## Table de décision de l'annulation

| Saison de la nuit d’arrivée | Jours avant l’arrivée | Pénalité sur le net |
| --------------------------- | --------------------- | ------------------- |
| Hors haute saison           | 14 jours ou plus      | 0 %                 |
| Hors haute saison           | 7 à 13 jours inclus   | 30 %                |
| Hors haute saison           | 2 à 6 jours inclus    | 70 %                |
| Hors haute saison           | 1 jour ou moins       | 100 %               |
| Haute saison                | 28 jours ou plus      | 0 %                 |
| Haute saison                | 14 à 27 jours inclus  | 30 %                |
| Haute saison                | 4 à 13 jours inclus   | 70 %                |
| Haute saison                | 3 jours ou moins      | 100 %               |

Un délai de 0 correspond au jour de l’arrivée. Un délai négatif correspond à une annulation après l’arrivée. Si la date d’annulation est égale ou postérieure à la date de départ, l’annulation est refusée avant le calcul.

## Réponses aux questions

1. Deux séjours se chevauchent si et seulement si `arrivee_existante < depart_demande` ET `depart_existant > arrivee_demande`. Les deux inégalités sont strictes car le jour du départ n'est pas une nuit : un séjour 10 → 14 et un séjour 14 → 16 n'ont aucune nuit en commun. Cette condition couvre les quatre cas du tableau (y compris un séjour inclus dans un autre et deux séjours identiques). La même condition s'applique aux fermetures avec `debut` et `fin`.

2. Parce que le client qui part le matin libère le bungalow pour la nuit suivante : le jour J n'est pas une nuit de son séjour. Exemple : Rakoto quitte Ylang le 14 janvier à 10 h, le ménage est fait à midi, et Rasoa s'installe le 14 à 15 h pour sa première nuit. Refuser cette arrivée ferait perdre une nuit vendable à la gérante à chaque changement de client.

3. **Différence entre « non cumulable » et « non applicable ».** Dans l'exemple C, la fidélité (8 %) est applicable, mais elle n'est pas cumulable avec la longue durée (10 %) : on garde la plus forte, 10 % (R10). Dans l'exemple E, une nuit est en haute saison : la fidélité n'est pas applicable du tout, elle vaut 0 avant même la comparaison (R9).

4. **Pourquoi 28 000 Ar de taxe pour 14 nuits ?** La taxe ne compte que les 7 premières nuits : 2 000 × 2 adultes × 7 = 28 000 Ar (R11). Elle n'est pas non plus réduite par la remise.

5. Pour une arrivée le 14 juillet, on est encore en moyenne saison. À 13 jours de l’arrivée, la pénalité est de 30 %. Le 15 juillet marque le début de la haute saison. Les seuils sont doublés et 13 jours tombe dans le palier de 4 à 13 jours, donc la pénalité est de 70 %. On se base sur la nuit d’arrivée.

6. Si on supprime la réservation, la gérante perd les dates du séjour et le montant que le client avait déjà versé. En gardant la ligne avec le statut `ANNULEE`, elle peut retrouver le dossier et vérifier le remboursement ou le reste dû. Le bungalow redevient disponible sur les dates libérées, si aucune autre réservation ou fermeture ne les bloque.

7. **Séquence de la double réservation et rôle de BEGIN IMMEDIATE.**

   Sans verrou :
   | Temps | Client 1 | Client 2 |
   |---|---|---|
   | t1 | vérifie : Vanille libre | |
   | t2 | | vérifie : Vanille libre (le client 1 n'a rien inséré) |
   | t3 | insère sa réservation | |
   | t4 | | insère sa réservation → double réservation |

   Avec `BEGIN IMMEDIATE`, chaque client prend le verrou d'écriture **avant** de vérifier. À t2, le client 2 ne peut pas ouvrir sa transaction tant que le client 1 n'a pas fait `COMMIT` : il attend (ou est refusé avec « database is locked »). Quand il peut enfin vérifier, la réservation du client 1 est déjà enregistrée : il voit le bungalow occupé. La vérification et l'insertion forment un bloc que personne ne peut couper. Un `BEGIN` simple ne suffirait pas : il ne prend le verrou qu'au premier `INSERT`, donc après la vérification. Le script `concurrence.php` montre les deux cas.

   **Question bonus. Le déclencheur rend-il `BEGIN IMMEDIATE` inutile ?**

Non, les deux se complètent.

- Ce que le déclencheur garantit : aucune ligne CONFIRMEE qui chevauche ne peut entrer dans la table, quel que soit le programme qui fait l'INSERT (application, script, commande à la main). Comme SQLite n'accepte qu'un seul écrivain à la fois, son contrôle et l'insertion forment un tout : c'est le dernier filet de sécurité.
- Ce qu'il ne fait pas :
  1. il ne connaît pas les fermetures (travaux de toiture), que seule l'application contrôle ;
  2. il ne surveille que les INSERT, pas un UPDATE qui déplacerait les dates d'un séjour (modification) ;
  3. il refuse par une erreur technique (« CHEVAUCHEMENT ») au lieu d'un message clair pour le client ;
  4. il ne protège que l'insertion, pas le reste du traitement : avec `BEGIN IMMEDIATE`, la vérification, le calcul et l'enregistrement se font sur le même état de la base, sans qu'un autre client s'intercale.
- Conclusion : `BEGIN IMMEDIATE` assure le bon déroulement de la réservation dans l'application (messages clairs, fermetures, cohérence) ; le déclencheur est une défense en profondeur si une écriture contourne l'application.

Démonstration : `php bonus-declencheur.php` (second INSERT refusé avec CHEVAUCHEMENT, une seule réservation enregistrée).

## Bogue le plus instructif

**Symptôme :** une réservation semblait acceptée, mais n'apparaissait pas dans la liste, et la réservation suivante était bloquée (« database is locked »).
**Cause :** dans `reserver()`, `exec('COMMIT')` était écrit sans `$this->db->`. C'est alors la fonction PHP `exec()` qui lance une commande système, pas SQLite : la transaction n'était jamais validée ni annulée, et le verrou restait pris.
**Correction :** `$this->db->exec('COMMIT')` et `$this->db->exec('ROLLBACK')`, sur les trois sorties de la méthode (succès, occupé, exception).
**Leçon :** toute sortie d'une transaction doit la fermer, et une erreur silencieuse est la plus dangereuse.

## Captures d'écran

- `captures/devis.png` : devis Ylang 13 → 15 février 2027, nuit du samedi majorée (week-end)
- `captures/refus.png` : Ylang 13 → 15 janvier 2027, bungalow occupé
- `captures/reservation.png` : réservation Vanille 10 → 15 août 2027 enregistrée (net 1 458 000, acompte 438 000)
