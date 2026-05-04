<?php
require_once "Database.php";
require_once "Livre.php";

$db = (new Database())->connect();
$livre = new Livre($db);

if (isset($_GET['id'])) {
    $livre->id = $_GET['id'];
    
    $sql = "SELECT * FROM livres WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$livre->id]);
    $donnees = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le livre</title>
</head>
<body>
    <h2>Modifier le livre</h2>
    <form action="traitement.php" method="POST">
        <input type="hidden" name="id" value="<?= $donnees['id'] ?>">
        
        <input type="text" name="titre" value="<?= $donnees['titre'] ?>" required>
        <input type="text" name="isbn" value="<?= $donnees['isbn'] ?>" required>
        <input type="number" name="annee" value="<?= $donnees['annee'] ?>" required>
        <input type="number" name="quantite" value="<?= $donnees['quantite'] ?>" required>
        <input type="number" name="auteur_id" value="<?= $donnees['auteur_id'] ?>" required>
        <input type="number" name="categorie_id" value="<?= $donnees['categorie_id'] ?>" required>
        
        <button type="submit" name="modifier">Mettre à jour</button>
        <a href="index.php">Annuler</a>
    </form>
</body>
</html>