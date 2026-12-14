<?php
// Récupération des données du formulaire de mise à jour (POST)
$id = $_POST["valId"];
$nom = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

// Configuration PDO (cours, diapositives 80 à 82)
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
$pdo = new PDO($dsn, $user, $password);

// Mise à jour de la personne choisie (cours, diapositives 95 à 99)
$sql = "UPDATE person SET nom = :nom, prenom = :prenom, points = :points WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ":nom" => $nom,
    ":prenom" => $prenom,
    ":points" => $points,
    ":id" => $id
]);

// Redirection vers la page principale
header("Location: index.php");
exit;
