<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$mdp = 'admin123'; // mot de passe à hacher
$hash = password_hash($mdp, PASSWORD_DEFAULT);
echo $hash;
?>
