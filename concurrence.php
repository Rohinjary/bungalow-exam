<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Models\ReservationModel;

$fichier = __DIR__ . '/data/concurrence.sqlite';

function connexion(string $fichier): PDO
{
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->setAttribute(PDO::ATTR_TIMEOUT, 0);
    return $db;
}

function compter(PDO $db): int
{
    return (int) $db->query("SELECT COUNT(*) FROM reservation WHERE id_bungalow = 2 AND arrivee = '2027-04-10' AND statut = 'CONFIRMEE'")->fetchColumn();
}

@unlink($fichier);
$base = connexion($fichier);
$base->exec(file_get_contents(__DIR__ . '/schema.sql'));
$base->exec(file_get_contents(__DIR__ . '/seed.sql'));

$jour = '2026-12-18';
$devis = ['net' => 360000, 'taxe' => 8000, 'acompte' => 108000];
$client1 = ['id_bungalow' => 2, 'nom_client' => 'Rakoto Andrianina', 'email' => 'rakoto@exemple.mg', 'arrivee' => '2027-04-10', 'depart' => '2027-04-12', 'adultes' => 2, 'enfants' => 0];
$client2 = ['nom_client' => 'Rasoa Miora', 'email' => 'rasoa@exemple.mg'] + $client1;

$c1 = new ReservationModel(connexion($fichier));
$c2 = new ReservationModel(connexion($fichier));

echo "(a) Sans verrou : vérifier, puis insérer\n";
$libre1 = $c1->estDisponible(2, '2027-04-10', '2027-04-12');
$libre2 = $c2->estDisponible(2, '2027-04-10', '2027-04-12');
echo '  client 1 voit le bungalow ' . ($libre1 ? 'libre' : 'occupé') . "\n";
echo '  client 2 voit le bungalow ' . ($libre2 ? 'libre' : 'occupé') . "\n";
$c1->inserer($client1, $devis, $jour);
$c2->inserer($client2, $devis, $jour);
echo '  réservations Vanille 10 → 12 avril : ' . compter($base) . " => DOUBLE RÉSERVATION\n\n";

$base->exec("DELETE FROM reservation WHERE arrivee = '2027-04-10'");

echo "(b) Avec BEGIN IMMEDIATE (méthode reserver)\n";
$db1 = connexion($fichier);
$db1->exec('BEGIN IMMEDIATE');
$enCours = new ReservationModel($db1);
echo '  client 1 a ouvert sa transaction et voit le bungalow ' . ($enCours->estDisponible(2, '2027-04-10', '2027-04-12') ? 'libre' : 'occupé') . "\n";
$enCours->inserer($client1, $devis, $jour);
echo "  client 1 a inséré, transaction pas encore validée\n";

try {
    $c2->reserver($client2, $devis, $jour);
    echo "  client 2 : réservation acceptée (anormal)\n";
} catch (PDOException $e) {
    echo '  client 2 : refusé pendant la transaction du client 1 (' . $e->getMessage() . ")\n";
}

$db1->exec('COMMIT');
echo "  client 1 valide (COMMIT)\n";

$resultat = $c2->reserver($client2, $devis, $jour);
echo '  client 2 réessaie : ' . ($resultat === null ? 'refusé, bungalow occupé' : "accepté n° $resultat (anormal)") . "\n";
echo '  réservations Vanille 10 → 12 avril : ' . compter($base) . " => une seule\n";

$db1 = null;
$c1 = $c2 = $enCours = null;
$base = null;
@unlink($fichier);