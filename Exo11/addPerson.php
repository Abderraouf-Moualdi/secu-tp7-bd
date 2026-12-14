<?php
// Récupération des valeurs envoyées par formAdd.php
$nom = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

// Connexion PDO à db_persons (cours, diapositives 80 à 82)
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
$pdo = new PDO($dsn, $user, $password);

// Calcul d'un nouvel id
$stmt = $pdo->query("SELECT MAX(id) AS dernier_id FROM person");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$id = $row["dernier_id"] + 1;

// Insertion dans la table person (cours, diapositives 90 à 94)
$sql = "INSERT INTO person (id, nom, prenom, points) VALUES (:id, :nom, :prenom, :points)";
$stmt = $pdo->prepare($sql);
$stmt->execute([":id" => $id, ":nom" => $nom, ":prenom" => $prenom, ":points" => $points]);

// Redirection vers persons.php après insertion
header("Location: persons.php");
exit;
