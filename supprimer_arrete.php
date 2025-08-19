<?php
// Connexion à la base de données
require_once 'config/db.php'; // Assurez-vous que ce chemin est correct

// Vérifie si un ID est passé en paramètre
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = intval($_GET['id']); // Sécurisation : conversion en entier

    // Préparation de la requête de suppression
    $sql = "DELETE FROM arretes WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    // Exécution de la requête
    if ($stmt->execute()) {
        // Redirection avec message de succès
        header("Location: afficher_arretes.php?message=Arreté supprimé avec succès");
        exit();
    } else {
        echo "❌ Erreur lors de la suppression.";
    }
} else {
    echo "❌ ID non spécifié.";
}
?>
