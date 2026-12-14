<?php
// Configuration PDO (cours, diapositives 80 à 82)
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
$pdo = new PDO($dsn, $user, $password);

// Lecture des personnes pour préparer les données JSON (cours, diapositives 83 à 86)
$stmt = $pdo->query("SELECT * FROM person ORDER BY id");
$persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calcul du nombre de lignes et du total des points
$lignes = count($persons);
$points = 0;
foreach ($persons as $person) {
    $points = $points + $person["points"];
}

// Encodage des trois variables dans un objet JSON
header("Content-Type: application/json; charset=utf-8");
echo json_encode([
    "data" => $persons,
    "lignes" => $lignes,
    "points" => $points
], JSON_PRETTY_PRINT);
