<?php
require_once "Database.php";
require_once "Livre.php";

$db = (new Database())->connect();
$livre = new Livre($db);

$result = $livre->read();
?>

<h2>Liste des livres</h2>

<table border="1">
    <tr>
        <th>Titre</th>
        <th>ISBN</th>
        <th>Année</th>
        <th>Quantité</th>
        <th>Auteur</th>
        <th>Catégorie</th>
        <th>Actions</th>

    </tr>
    <?php while($row = $result->fetch(PDO::FETCH_ASSOC)) { ?>
    <tr>
        <td><?= htmlspecialchars($row['titre']) ?></td>
        <td><?= htmlspecialchars($row['isbn']) ?></td>
        <td><?= htmlspecialchars($row['annee']) ?></td>
        <td><?= htmlspecialchars($row['quantite']) ?></td>
        <td><?= htmlspecialchars($row['nom']) ?></td>
        <td><?= htmlspecialchars($row['libelle']) ?></td>
        <td>
                <a href="modifier.php?id=<?= $row['id'] ?>" style="color: blue; margin-right: 10px;">Modifier</a>

        
            <a href="traitement.php?supprimer=<?= $row['id'] ?>" 
               onclick="return confirm('Supprimer ce livre ?')" 
               style="color:red;">Supprimer</a>
               <td>  
   
</td>
        </td>
    </tr>
    <?php } ?>
    
    <h3>Ajouter un nouveau livre</h3>
<form action="traitement.php" method="POST">
    <input type="text" name="titre" placeholder="Titre" required>
    <input type="text" name="isbn" placeholder="ISBN" required>
    <input type="number" name="annee" placeholder="Année" required>
    <input type="number" name="quantite" placeholder="Quantité" required>

    <input type="number" name="auteur_id" placeholder="ID Auteur" required>
    <input type="number" name="categorie_id" placeholder="ID Catégorie" required>
    
    <button type="submit" name="ajouter">Ajouter le livre</button>
</form>

<hr>
    <style>
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; color: #333; padding: 20px; }
    h2 { color: #d63384; border-bottom: 2px solid #ffd700; display: inline-block; padding-bottom: 5px; }
    table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-top: 20px; }
    th { background-color: #f1f1f1; color: #333; font-weight: 600; padding: 15px; text-align: left; border-bottom: 2px solid #ddd; }
    td { padding: 12px 15px; border-bottom: 1px solid #eee; }
    tr:hover { background-color: #fff9fb; }
</style>
    
    <?php while($row = $result->fetch(PDO::FETCH_ASSOC)) { ?>
    <tr>
        <td><?= $row['titre'] ?></td>
        <td><?= $row['isbn'] ?></td>
        <td><?= $row['annee'] ?></td>
        <td><?= $row['quantite'] ?></td>
        <td><?= $row['nom'] ?></td>
        <td><?= $row['libelle'] ?></td>
    </tr>
    
    <?php } ?>
    
</table>