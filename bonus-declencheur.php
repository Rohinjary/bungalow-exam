<?php
declare(strict_types=1);

$fichier = __DIR__ . '/data/bonus.sqlite';
@unlink($fichier);

$db = new PDO('sqlite:' . $fichier);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec(file_get_contents(__DIR__ . '/schema.sql'));
$db->exec(file_get_contents(__DIR__ . '/seed.sql'));

try {
    $db->exec(file_get_contents(__DIR__ . '/bonus-declencheur.sql'));
    echo "Les deux INSERT sont passés (anormal)\n";
} catch (PDOException $e) {
    echo 'Second INSERT refusé par la base : ' . $e->getMessage() . "\n";
}

$n = $db->query("SELECT COUNT(*) FROM reservation WHERE id_bungalow = 2 AND arrivee BETWEEN '2027-04-10' AND '2027-04-14'")->fetchColumn();
echo "Réservations Vanille en avril 2027 : $n (seul le premier INSERT est enregistré)\n";

$db = null;
@unlink($fichier);