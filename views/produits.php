<?php
require_once '../config/database.php';
require_once '../models/Produit.php';

$produit = new Produit($conn);
$result = $produit->getAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestion de Stock</title>
    <link rel="stylesheet" href="../assents/css/style.css">
</head>

<body>
<div class="container">
    <header>
        <h1>Gestion de Stock</h1>
    </header>

    <form action="../controllers/ProduitController.php" method="POST" class="product-form">
        <input type="text" name="nom" placeholder="Nom du produit" required>
        <input type="number" step="0.01" name="prix" placeholder="Prix" required>
        <input type="number" name="quantite" placeholder="Quantité" required>
        <button type="submit" name="ajouter" class="btn btn-primary">Ajouter</button>
    </form>

    <table class="products-table">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prix</th>
        <th>Quantité</th>
        <th>Action</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['nom'] ?></td>
        <td><?= $row['prix'] ?></td>
        <td><?= $row['quantite'] ?></td>
        <td>
            <a class="btn btn-danger" href="../controllers/ProduitController.php?delete=<?= $row['id'] ?>">Supprimer</a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

</div>

</body>
</html>