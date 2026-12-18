# Journal de bord individuel (exemple rempli)

**Nom et prénom :** RAZANAJATOVO ANDRIANIMERINA Rohinjary
**Numéro étudiant :** ETU3966
**Binôme avec :** ANDRIANARIVONINOMBANA Ny Hanja Navalona (ETU4300)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 12h02 | 1 | Validation des dates (R1) | `1882432` | 30 février et format court `2027-2-5` refusés. Départ égal à l’arrivée et arrivée dans le passé refusés. Arrivée le jour simulé acceptée. | Le 30 février a aussi été testé avec `curl`. |
| 2 | 18/12 12h10 | 1 | Contrôle de la durée et du nombre d’adultes (R4) | `c9b04e6` | 30 nuits acceptées, 31 nuits refusées. Une demande avec 0 adulte et 1 enfant est refusée. | |
| 3 | 18/12 12h15 | 1 | Ajout du contrôle de capacité (R3) | `5e6f482` | Ylang avec 2 adultes et 1 enfant refusé. Vanille avec 2 adultes et 4 enfants accepté, avec 5 enfants refusé. | Bungalow inconnu et nombre d’enfants négatif également refusés. |
| 4 | 18/12 12h22 | 1 | Affichage des refus et du résultat sur POST devis | `8719122` | « Demande acceptable » affiché pour une demande valide. Les trois refus durée, adulte et capacité s’affichent ensemble. Une date invalide affiche un seul refus. | |
| 5 | 18/12 13h20 | 2 | Saison de chaque nuit (R5) | `0432280` | Exemples C, D, D2, E | Fidélité absente en haute saison, testée sur E |
| 6 | 18/12 13h30 | 2 | Prix d'une nuit avec week-end (R6) | `30de2d2` | Exemples G et H | Acompte arrondi au millier supérieur |
| 7 | 18/12 13h35 | 2 |  Vérification du détail nuit par nuit | `b08aacd` | Exemples G et H | Acompte arrondi au millier supérieur |
| 8 | 18/12 13h35 | 2 |  Vérification du détail nuit par nuit | `b08aacd` | Exemples G et H | Acompte arrondi au millier supérieur |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `f19d33a` | Relecture de R2 : les comparaisons strictes permettent d’arriver le jour du départ précédent. La requête vérifie aussi les fermetures. | `4b42a79` (assemblage sur `dev`) |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` (à poser après l’intégration sur `main`) | `4b42a79` (assemblage sur `dev`) |
| 2 | `niveau-2` | `f6e07c3` |
| 3 | | |
