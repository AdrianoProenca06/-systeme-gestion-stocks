<?php
$host = "localhost";
$db_name = "gestion_stock";
$username = "root";
$password = "BenficaMaior123!";

$conn = new mysqli($host, $username, $password, $db_name);

if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
}
?>