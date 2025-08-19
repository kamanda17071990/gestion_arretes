<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = $_POST['numero'];
    $denomination = $_POST['denomination'];
    $date_signature = $_POST['date_signature'];
    $signateur = $_POST['signateur'];
    $date_enregistrement = date('Y-m-d');

    // Gérer l'upload PDF
    $fichier_pdf = null;
    if (isset($_FILES['fichier_pdf']) && $_FILES['fichier_pdf']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'arretes_pdf/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $nom_temp = $_FILES['fichier_pdf']['tmp_name'];
        $nom_fichier = uniqid() . '_' . basename($_FILES['fichier_pdf']['name']);
        $chemin_fichier = $upload_dir . $nom_fichier;

        if (move_uploaded_file($nom_temp, $chemin_fichier)) {
            $fichier_pdf = $nom_fichier;
        } else {
            $message = "Erreur lors du téléchargement du fichier PDF.";
        }
    }

    // Enregistrement en base de données
    try {
        $stmt = $conn->prepare("INSERT INTO arretes (numero, denomination, date_signature, signateur, date_enregistrement, fichier_pdf) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$numero, $denomination, $date_signature, $signateur, $date_enregistrement, $fichier_pdf]);
        $message = "✅ Arrêté ajouté avec succès.";
    } catch (PDOException $e) {
        $message = "Erreur SQL : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Arrêté</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 700px;
            margin: 50px auto;
            padding: 25px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #004080;
            margin-bottom: 25px;
        }

        form label {
            display: block;
            margin: 15px 0 5px;
            font-weight: bold;
        }

        form input[type="text"],
        form input[type="date"],
        form input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
        }

        form input[type="submit"] {
            margin-top: 25px;
            width: 100%;
            padding: 14px;
            background-color: #004080;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        form input[type="submit"]:hover {
            background-color: #002f5f;
        }

        .message {
            margin-top: 20px;
            padding: 12px;
            border-radius: 5px;
            background-color: #e6f7ff;
            color: #004080;
            font-weight: bold;
            text-align: center;
        }

        .btn-back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #ccc;
            border-radius: 5px;
            text-decoration: none;
            color: #000;
        }

        @media (max-width: 600px) {
            .container {
                margin: 20px;
                padding: 15px;
            }

            h2 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📄 Ajouter un Arrêté</h2>

        <?php if ($message): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <label for="numero">Numéro :</label>
            <input type="text" name="numero" id="numero" required>

            <label for="denomination">Dénomination :</label>
            <input type="text" name="denomination" id="denomination" required>

            <label for="date_signature">Date de signature :</label>
            <input type="date" name="date_signature" id="date_signature" required>

            <label for="signateur">Signataire :</label>
            <input type="text" name="signateur" id="signateur" required>

            <label for="fichier_pdf">Fichier PDF :</label>
            <input type="file" name="fichier_pdf" id="fichier_pdf" accept="application/pdf">

            <input type="submit" value="Ajouter l'arrêté">
        </form>

        <a class="btn-back" href="liste_arretes.php">⬅ Retour à la liste</a>
        <a class="btn-back" href="dashboard.php">⬅ Tableau de Bord</a>
        <a class="btn-back" href="recherche.php">⬅ Recherche</a>
    </div>
</body>
</html>
