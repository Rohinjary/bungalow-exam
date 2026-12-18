# Notes du binôme

**Binôme :** RAZANAJATOVO ANDRIANIMERINA Rohinjary (A) et ANDRIANARIVONINOMBANA Ny Hanja Navalona (B)
**Groupe / classe :** P18 B

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) : requête de chevauchement, option d'exclusion |
| 2 | Saisons, week-end, prix des nuits, séjour minimal (R5 à R7) | Séjours terminés, remises, taxe, acompte (R8 à R12) |
| 3 | Annulation et table de décision (R13, R14) | Réservation sûre (R9, R15), concurrence.php |
| Bonus | Prochaine arrivée libre | Déclencheur CHEVAUCHEMENT |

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

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R2 | Arrivée le jour du départ d'un autre client (Ylang 16 → 18 après Rasoa 14 → 16) | Accepté : inégalités strictes `<` et `>` | Essai curl : accepté |
| 2 | R2 | Départ le jour du début d'une fermeture (Vanille 27 février → 1er mars) | Accepté : `fin` et `debut` traités comme départ et arrivée | Essai curl : accepté ; 2 → 4 mars refusé |
| 3 | R9 | E-mail « RAKOTO@exemple.mg » en majuscules ou avec espaces | Même client : LOWER(TRIM()) des deux côtés | Exemple D2 : 5 % |
| 4 | R9 | Séjour dont le départ est le jour même | Compté comme terminé (`depart <= jour`) ; un séjour futur ne compte pas | Faly : 5 séjours, février 2027 non compté |
| 5 | R12 | Arrivée exactement 7 jours après la date du jour | 30 % : seul un délai strictement inférieur à 7 exige le net entier | Calcul à la main ; exemple G (3 jours) : net entier |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. Deux séjours se chevauchent si et seulement si `arrivee_existante < depart_demande` ET `depart_existant > arrivee_demande`. Les deux inégalités sont strictes car le jour du départ n'est pas une nuit : un séjour 10 → 14 et un séjour 14 → 16 n'ont aucune nuit en commun. Cette condition couvre les quatre cas du tableau (y compris un séjour inclus dans un autre et deux séjours identiques). La même condition s'applique aux fermetures avec `debut` et `fin`.

2. Parce que le client qui part le matin libère le bungalow pour la nuit suivante : le jour J n'est pas une nuit de son séjour. Exemple : Rakoto quitte Ylang le 14 janvier à 10 h, le ménage est fait à midi, et Rasoa s'installe le 14 à 15 h pour sa première nuit. Refuser cette arrivée ferait perdre une nuit vendable à la gérante à chaque changement de client.

3. **Différence entre « non cumulable » et « non applicable ».** Dans l'exemple C, la fidélité (8 %) est applicable, mais elle n'est pas cumulable avec la longue durée (10 %) : on garde la plus forte, 10 % (R10). Dans l'exemple E, une nuit est en haute saison : la fidélité n'est pas applicable du tout, elle vaut 0 avant même la comparaison (R9).

4. **Pourquoi 28 000 Ar de taxe pour 14 nuits ?** La taxe ne compte que les 7 premières nuits : 2 000 × 2 adultes × 7 = 28 000 Ar (R11). Elle n'est pas non plus réduite par la remise.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.

## Captures d'écran

- `captures/devis.png` : devis Ylang 13 → 15 février 2027, nuit du samedi majorée (week-end)
- `captures/refus.png` : Ylang 13 → 15 janvier 2027, bungalow occupé
