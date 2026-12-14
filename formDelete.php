<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
</head>
<body>
    <!-- Formulaire de suppression demandé dans le TP7, exercice 15 -->
    <form action="deletePerson.php" method="POST">
        <label for="form_id">ID:</label>
        <input type="number" name="valId" id="form_id" required>
        <br><br>

        <input type="submit" value="Supprimer">
        <a href="index.php">Annuler</a>
    </form>
</body>
</html>
