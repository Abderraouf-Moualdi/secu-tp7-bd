<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Modifier une personne</title>
</head>
<body>
    <!-- Formulaire de mise à jour demandé dans le TP7, exercice 14 -->
    <form action="updatePerson.php" method="POST">
        <label for="form_id">ID:</label>
        <input type="number" name="valId" id="form_id" required>
        <br><br>

        <label for="form_nom">Nom:</label>
        <input type="text" name="valNom" id="form_nom" required>
        <br><br>

        <label for="form_prenom">Prénom:</label>
        <input type="text" name="valPrenom" id="form_prenom" required>
        <br><br>

        <label for="form_points">Points:</label>
        <input type="number" name="valPoints" id="form_points" required>
        <br><br>

        <input type="submit" value="Edit">
        <a href="index.php">Annuler</a>
    </form>
</body>
</html>
