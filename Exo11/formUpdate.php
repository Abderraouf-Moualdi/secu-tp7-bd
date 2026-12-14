<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Mise à jour</title>
</head>
<body>
    <!-- Formulaire de l'exercice 14 : aucun CSS ni JavaScript -->
    <form action="updatePerson.php" method="POST">
        ID: <input type="number" name="valId" id="form_id" required><br><br>
        Nom: <input type="text" name="valNom" id="form_nom" required><br><br>
        Prénom: <input type="text" name="valPrenom" id="form_prenom" required><br><br>
        Points: <input type="number" name="valPoints" id="form_points" required><br><br>
        <input type="submit" value="Edit">
    </form>
</body>
</html>
