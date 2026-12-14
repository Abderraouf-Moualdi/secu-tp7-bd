<?php
// Récupération de l'identifiant envoyé par le formulaire
$id = $_POST["valId"];

// Connexion PDO à db_persons (cours, diapositives 80 à 82)
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
$pdo = new PDO($dsn, $user, $password);

// Suppression de la personne choisie (cours, diapositives 100 à 103)
$sql = "DELETE FROM person WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([":id" => $id]);

// Redirection vers persons.php
header("Location: persons.php");
exit;
