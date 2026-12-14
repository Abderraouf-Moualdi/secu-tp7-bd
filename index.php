<?php
// Configuration de la connexion PDO (cours, diapositives 80 à 82)
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;

// Construction du DSN et connexion à la base de données
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
$pdo = new PDO($dsn, $user, $password);

// Lecture des personnes dans la table person (cours, diapositives 83 à 86)
$stmt = $pdo->query("SELECT * FROM person ORDER BY id");
$persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calcul du nombre de lignes et du total des points
$lignes = count($persons);
$points = 0;
foreach ($persons as $person) {
    $points = $points + $person["points"];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Gestion des personnes</h1>

    <!-- Formulaire d'ajout -->
    <p><a class="button green" href="formAdd.php">Ajouter</a></p>

    <!-- Tableau des personnes -->
    <table id="table1" border="1">
        <thead>
            <tr>
                <th>N°</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Points</th>
                <th>Select</th>
            </tr>
        </thead>
        <tbody>
        <?php
        // Affichage des lignes avec les classes demandées dans le TP6
        $numero = 0;
        foreach ($persons as $person) {
            $numero++;
        ?>
            <tr class="row">
                <td class="col_number"><?php echo $numero; ?></td>
                <td class="col_text"><?php echo htmlspecialchars($person["nom"]); ?></td>
                <td class="col_text"><?php echo htmlspecialchars($person["prenom"]); ?></td>
                <td class="col_number"><?php echo htmlspecialchars($person["points"]); ?></td>
                <td class="col_chkbox">
                    <input type="checkbox" name="selected_ids[]" value="<?php echo (int)$person["id"]; ?>">
                </td>
            </tr>
        <?php
        }
        ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" id="p1"><?php echo $lignes; ?> ligne(s)</td>
                <td colspan="3" id="p3">Total point(s)= <?php echo $points; ?></td>
            </tr>
        </tfoot>
    </table>

    <!-- Accès aux formulaires de modification, suppression et au résultat JSON -->
    <div class="actions">
        <a class="button blue" href="formUpdate.php">Modifier</a>
        <a class="button red" href="formDelete.php">Supprimer</a>
        <a class="button yellow" href="dataJson.php">Console Tableau</a>
    </div>
</div>
</body>
</html>
