<?php
// Configuration de la connexion PDO (cours, diapositives 80 à 82)
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;

// Création du DSN et connexion
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
$pdo = new PDO($dsn, $user, $password);

// Lecture du contenu de la table person (cours, diapositives 83 à 86)
$stmt = $pdo->query("SELECT * FROM person");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Persons</title>
</head>
<body>
    <h1>Result:</h1>
    <!-- Tableau HTML contenant les personnes -->
    <table border="1">
        <?php
        // Parcours des résultats sous forme de tableau associatif
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        ?>
            <tr>
                <td><?php echo htmlspecialchars($row["id"]); ?></td>
                <td><?php echo htmlspecialchars($row["nom"]); ?></td>
                <td><?php echo htmlspecialchars($row["prenom"]); ?></td>
                <td><?php echo htmlspecialchars($row["points"]); ?></td>
            </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>
