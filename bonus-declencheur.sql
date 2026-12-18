CREATE TRIGGER IF NOT EXISTS refuser_chevauchement
BEFORE INSERT ON reservation
WHEN NEW.statut = 'CONFIRMEE'
 AND EXISTS (
     SELECT 1 FROM reservation
      WHERE id_bungalow = NEW.id_bungalow
        AND statut = 'CONFIRMEE'
        AND arrivee < NEW.depart
        AND depart > NEW.arrivee
 )
BEGIN
    SELECT RAISE(ABORT, 'CHEVAUCHEMENT');
END;

-- Démonstration (deux INSERT directs, sans passer par l'application) :
-- 1) Vanille 10 → 15 avril 2027 : bungalow libre, insertion acceptée.
INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
VALUES (2, 'Rakoto Andrianina', 'rakoto@exemple.mg', '2027-04-10', '2027-04-15', 2, 0, 'CONFIRMEE', 900000, 20000, 270000, '2026-12-18');

-- 2) Vanille 12 → 14 avril 2027 : nuits communes avec la précédente, refusée avec CHEVAUCHEMENT.
INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
VALUES (2, 'Rasoa Miora', 'rasoa@exemple.mg', '2027-04-12', '2027-04-14', 2, 0, 'CONFIRMEE', 360000, 8000, 108000, '2026-12-18');