# Notes du binôme

**Binôme :** RAZANAJATOVO ANDRIANIMERINA Rohinjary (A) et ANDRIANARIVONINOMBANA Ny Hanja Navalona (B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | | |
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R2 | Arrivée le jour du départ d'un autre client (Ylang 16 → 18 après Rasoa 14 → 16) | Accepté : inégalités strictes `<` et `>` | Essai curl : accepté |
| 2 | R2 | Départ le jour du début d'une fermeture (Vanille 27 février → 1er mars) | Accepté : `fin` et `debut` traités comme départ et arrivée | Essai curl : accepté ; 2 → 4 mars refusé |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. Deux séjours se chevauchent si et seulement si `arrivee_existante < depart_demande` ET `depart_existant > arrivee_demande`. Les deux inégalités sont strictes car le jour du départ n'est pas une nuit : un séjour 10 → 14 et un séjour 14 → 16 n'ont aucune nuit en commun. Cette condition couvre les quatre cas du tableau (y compris un séjour inclus dans un autre et deux séjours identiques). La même condition s'applique aux fermetures avec `debut` et `fin`.

2. Parce que le client qui part le matin libère le bungalow pour la nuit suivante : le jour J n'est pas une nuit de son séjour. Exemple : Rakoto quitte Ylang le 14 janvier à 10 h, le ménage est fait à midi, et Rasoa s'installe le 14 à 15 h pour sa première nuit. Refuser cette arrivée ferait perdre une nuit vendable à la gérante à chaque changement de client. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
