<?php
class Produit {
    private $conn;
    private $table = "produits";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table;
        return $this->conn->query($query);
    }

    public function create($nom, $prix, $quantite) {
        $stmt = $this->conn->prepare("INSERT INTO produits (nom, prix, quantite) VALUES (?, ?, ?)");
        $stmt->bind_param("sdi", $nom, $prix, $quantite);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM produits WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>