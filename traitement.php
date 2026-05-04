<?php
require_once "Database.php";
require_once "Livre.php";

$db = (new Database())->connect();
$livre = new Livre($db);

if (isset($_POST['ajouter'])) {
    $livre->titre = $_POST['titre'];
    $livre->isbn = $_POST['isbn'];
    $livre->annee = $_POST['annee'];
    $livre->quantite = $_POST['quantite'];
    $livre->auteur_id = $_POST['auteur_id'];
    $livre->categorie_id = $_POST['categorie_id'];

    if ($livre->create()) {
        header("Location: index.php?success=ajoute");
    }
}


if (isset($_GET['supprimer'])) {
    $livre->id = $_GET['supprimer'];

    if ($livre->delete()) {
        header("Location: index.php?success=supprime");
    }
}
if (isset($_POST['modifier'])) {
    $livre->id = $_POST['id'];
    $livre->titre = $_POST['titre'];
    $livre->isbn = $_POST['isbn'];
    $livre->annee = $_POST['annee'];
    $livre->quantite = $_POST['quantite'];
    $livre->auteur_id = $_POST['auteur_id'];
    $livre->categorie_id = $_POST['categorie_id'];

    if ($livre->update()) { 
        header("Location: index.php");
    }
}
?>
