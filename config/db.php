<?php
$host = 'localhost';
$dbname = 'gestion_arretes';
$user = 'root';
$pass = ''; // pas de mot de passe par défaut dans XAMPP

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
