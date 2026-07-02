<?php
require_once '../config/database.php';
require_once '../models/Produit.php';

$produit = new Produit($conn);

// CREATE
if (isset($_POST['ajouter'])) {
    $produit->create($_POST['nom'], $_POST['prix'], $_POST['quantite']);
    header("Location: ../views/produits.php");
}

// DELETE
if (isset($_GET['delete'])) {
    $produit->delete($_GET['delete']);
    header("Location: ../views/produits.php");
}
?>