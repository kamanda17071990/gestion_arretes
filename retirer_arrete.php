<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once("config/db.php");

// Récupérer l’ID de l’arrêté à retirer
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID d'arrêté manquant.");
}

$id = (int) $_GET['id'];

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_retraitant = trim($_POST['nom_retraitant']);
    $date_retrait = date('Y-m-d');

    if (!empty($nom_retraitant)) {
        $stmt = $conn->prepare("UPDATE arretes SET nom_retraitant = ?, date_retrait = ? WHERE id = ?");
        $stmt->execute([$nom_retraitant, $date_retrait, $id]);
        header("Location: liste_arretes.php");
        exit();
    } else {
        $erreur = "Veuillez indiquer le nom du retraitant.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Retirer un Arrêté</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ecf0f1;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 480px;
            margin: 50px auto;
            padding: 25px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #2c3e50;
        }

        form {
            margin-top: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .btn {
            display: block;
            width: 100%;
            background-color: #e67e22;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #d35400;
        }

        .error {
            color: red;
            margin-bottom: 15px;
        }

        .back {
            text-align: center;
            margin-top: 15px;
        }

        .back a {
            color: #3498db;
            text-decoration: none;
        }

        .back a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .container {
                margin: 20px;
                padding: 20px;
            }

            .btn {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📌 Retirer un Arrêté</h2>

        <?php if (isset($erreur)): ?>
            <div class="error"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label for="nom_retraitant">Nom de la personne qui retire :</label>
            <input type="text" name="nom_retraitant" id="nom_retraitant" required>

            <button type="submit" class="btn">✅ Enregistrer le retrait</button>
        </form>

        <div class="back">
            <a href="liste_arretes.php">⬅ Retour à la liste des arrêtés</a>
        </div>
    </div>
</body>
</html>
