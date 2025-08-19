<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/db.php';
require_once 'tcpdf/tcpdf.php';

$message = "";
$numero_recherche = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero_recherche = trim($_POST['numero']);

    // Préparer et exécuter la requête
    $stmt = $conn->prepare("SELECT * FROM arretes WHERE numero = ?");
    $stmt->execute([$numero_recherche]);
    $arrete = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($arrete) {
        // Générer le PDF avec TCPDF
        $pdf = new TCPDF();
        $pdf->AddPage();
        $pdf->SetFont('helvetica', '', 12);

        $html = "
            <h1>Arrêté</h1>
            <p><strong>Numéro :</strong> " . htmlspecialchars($arrete['numero']) . "</p>
            <p><strong>Date de signature :</strong> " . htmlspecialchars($arrete['date_signature']) . "</p>
            <p><strong>Signateur :</strong> " . htmlspecialchars($arrete['signateur']) . "</p>
            <p><strong>Dénomination :</strong> " . htmlspecialchars($arrete['denomination']) . "</p>
        ";

        $pdf->writeHTML($html);

        // Envoyer le PDF au navigateur (affichage inline)
        $pdf->Output("arrete_{$arrete['numero']}.pdf", 'I');
        exit();
    } else {
        $message = "Aucun arrêté trouvé avec le numéro : " . htmlspecialchars($numero_recherche);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Imprimer un arrêté</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 480px;
            margin: 40px auto;
            background: white;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        }
        h1 {
            color: #004080;
            text-align: center;
            margin-bottom: 25px;
        }
        label {
            font-weight: 600;
            display: block;
            margin-bottom: 8px;
        }
        input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 16px;
            margin-bottom: 20px;
            transition: border-color 0.3s ease;
        }
        input[type="text"]:focus {
            border-color: #004080;
            outline: none;
        }
        button {
            width: 100%;
            padding: 14px;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            background-color: #004080;
            color: white;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #002f5f;
        }
        .message {
            margin-top: 20px;
            font-weight: 600;
            color: red;
            text-align: center;
        }
        a.btn-back {
            display: block;
            margin-top: 25px;
            text-align: center;
            color: #004080;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        a.btn-back:hover {
            text-decoration: underline;
            color: #002f5f;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Imprimer un arrêté</h1>

        <?php if ($message): ?>
            <p class="message"><?= $message ?></p>
        <?php endif; ?>

        <form method="post" action="">
            <label for="numero">Numéro de l'arrêté :</label>
            <input type="text" id="numero" name="numero" value="<?= htmlspecialchars($numero_recherche) ?>" required>
            <button type="submit">Générer PDF</button>
        </form>

        <a href="dashboard.php" class="btn-back">⬅ Retour au tableau de bord</a>
    </div>
</body>
</html>
