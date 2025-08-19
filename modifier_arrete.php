<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/db.php';

$message = "";
$arrete = null;

// Vérifier que l'ID est transmis
if (!isset($_GET['id'])) {
    header("Location: liste_arretes.php");
    exit();
}

$id = $_GET['id'];

// Récupérer les infos actuelles
$stmt = $conn->prepare("SELECT * FROM arretes WHERE id = ?");
$stmt->execute([$id]);
$arrete = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$arrete) {
    $message = "Arrêté non trouvé.";
}

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = $_POST['numero'];
    $denomination = $_POST['denomination'];
    $date_signature = $_POST['date_signature'];
    $signateur = $_POST['signateur'];

    // Vérifier si un nouveau fichier est uploadé
    $nouveau_fichier = null;
    if (isset($_FILES['fichier_pdf']) && $_FILES['fichier_pdf']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'arretes_pdf/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $nom_temp = $_FILES['fichier_pdf']['tmp_name'];
        $nom_fichier = uniqid() . '_' . basename($_FILES['fichier_pdf']['name']);
        $chemin_fichier = $upload_dir . $nom_fichier;

        if (move_uploaded_file($nom_temp, $chemin_fichier)) {
            // Supprimer l'ancien fichier s’il existe
            if (!empty($arrete['fichier_pdf']) && file_exists($upload_dir . $arrete['fichier_pdf'])) {
                unlink($upload_dir . $arrete['fichier_pdf']);
            }

            $nouveau_fichier = $nom_fichier;
        } else {
            $message = "Erreur lors de l'upload du fichier PDF.";
        }
    }

    // Mise à jour en base
    try {
        $sql = "UPDATE arretes SET numero = ?, denomination = ?, date_signature = ?, signateur = ?";
        $params = [$numero, $denomination, $date_signature, $signateur];

        if ($nouveau_fichier !== null) {
            $sql .= ", fichier_pdf = ?";
            $params[] = $nouveau_fichier;
        }

        $sql .= " WHERE id = ?";
        $params[] = $id;

        $stmt = $conn->prepare($sql);
        $stmt->execute($params);

        $message = "✅ Modification réussie !";

        // Recharger les données mises à jour
        $stmt = $conn->prepare("SELECT * FROM arretes WHERE id = ?");
        $stmt->execute([$id]);
        $arrete = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $message = "Erreur : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un Arrêté</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f4f8;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 700px;
            margin: 50px auto;
            padding: 25px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 12px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #004080;
        }

        form label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        form input[type="text"],
        form input[type="date"],
        form input[type="file"] {
            width: 100%;
            padding: 10px;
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
            background-color: #003060;
        }

        .message {
            margin-top: 20px;
            padding: 12px;
            background-color: #e6f7ff;
            border-left: 5px solid #1890ff;
            font-weight: bold;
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

        .pdf-info {
            margin-top: 10px;
            font-size: 14px;
        }

        .pdf-info a {
            color: #007bff;
            text-decoration: none;
        }

        .pdf-info a:hover {
            text-decoration: underline;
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
        <h2>✏ Modifier un Arrêté</h2>

        <?php if ($message): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if ($arrete): ?>
            <form method="post" enctype="multipart/form-data">
                <label for="numero">Numéro :</label>
                <input type="text" name="numero" id="numero" required value="<?= htmlspecialchars($arrete['numero']) ?>">

                <label for="denomination">Dénomination :</label>
                <input type="text" name="denomination" id="denomination" required value="<?= htmlspecialchars($arrete['denomination']) ?>">

                <label for="date_signature">Date de signature :</label>
                <input type="date" name="date_signature" id="date_signature" required value="<?= htmlspecialchars($arrete['date_signature']) ?>">

                <label for="signateur">Signataire :</label>
                <input type="text" name="signateur" id="signateur" required value="<?= htmlspecialchars($arrete['signateur']) ?>">

                <label for="fichier_pdf">Remplacer le fichier PDF :</label>
                <input type="file" name="fichier_pdf" id="fichier_pdf" accept="application/pdf">
                <?php if (!empty($arrete['fichier_pdf'])): ?>
                    <div class="pdf-info">
                        📎 Fichier actuel : 
                        <a href="arretes_pdf/<?= htmlspecialchars($arrete['fichier_pdf']) ?>" target="_blank">
                            <?= htmlspecialchars($arrete['fichier_pdf']) ?>
                        </a>
                    </div>
                <?php endif; ?>

                <input type="submit" value="✅ Enregistrer les modifications">
            </form>
        <?php else: ?>
            <p>Arrêté introuvable.</p>
        <?php endif; ?>

        <a class="btn-back" href="liste_arretes.php">⬅ Retour à la liste</a>
    </div>
</body>
</html>
