<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/db.php';

// Récupérer tous les arrêtés triés
try {
    $stmt = $conn->query("SELECT * FROM arretes ORDER BY date_enregistrement DESC");
    $arretes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur SQL : " . $e->getMessage());
}

$resultat = null;
$numero_ordre = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $search = trim($_POST['search'] ?? '');

    if ($search !== '') {
        // Chercher dans le tableau $arretes un arrêté qui correspond au numéro ou dénomination
        foreach ($arretes as $index => $arrete) {
            if (stripos($arrete['numero'], $search) !== false || stripos($arrete['denomination'], $search) !== false) {
                $resultat = $arrete;
                $numero_ordre = $index + 1; // numéro d'ordre dans la liste
                break;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche d'un Arrêté</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f6fa;
            margin: 0; padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #2c3e50;
        }
        form {
            margin-bottom: 20px;
            text-align: center;
        }
        input[type="text"] {
            width: 60%;
            padding: 10px;
            font-size: 16px;
            border: 2px solid #2980b9;
            border-radius: 5px;
        }
        button {
            padding: 10px 18px;
            font-size: 16px;
            background-color: #2980b9;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-left: 10px;
        }
        button:hover {
            background-color: #1c5980;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #2980b9;
            color: white;
        }
        .retired {
            color: green;
            font-weight: bold;
        }
        .not-retired {
            color: red;
            font-weight: bold;
        }
        a.btn-back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #ccc;
            color: #000;
            text-decoration: none;
            border-radius: 6px;
        }
        a.btn-back:hover {
            background-color: #aaa;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Rechercher un Arrêté</h1>

        <form method="post" action="">
            <input type="text" name="search" placeholder="Numéro ou Dénomination" value="<?= htmlspecialchars($_POST['search'] ?? '') ?>" required>
            <button type="submit">Rechercher</button>
        </form>

        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
            <?php if ($resultat): ?>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Numéro</th>
                            <th>Dénomination</th>
                            <th>Date de signature</th>
                            <th>Signateur</th>
                            <th>Date d’enregistrement</th>
                            <th>Fichier PDF</th>
                            <th>Retrait</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?= $numero_ordre ?></td>
                            <td><?= htmlspecialchars($resultat['numero']) ?></td>
                            <td><?= htmlspecialchars($resultat['denomination']) ?></td>
                            <td><?= htmlspecialchars($resultat['date_signature']) ?></td>
                            <td><?= htmlspecialchars($resultat['signateur']) ?></td>
                            <td><?= htmlspecialchars($resultat['date_enregistrement']) ?></td>
                            <td>
                                <?php if (!empty($resultat['fichier_pdf'])): ?>
                                    <a href="arretes_pdf/<?= htmlspecialchars($resultat['fichier_pdf']) ?>" target="_blank">📄 Voir PDF</a>
                                <?php else: ?>
                                    ❌ Aucun PDF
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($resultat['date_retrait'])): ?>
                                    <span class="retired">✅ Retiré le <?= date('d/m/Y', strtotime($resultat['date_retrait'])) ?><br>par <strong><?= htmlspecialchars($resultat['nom_retraitant']) ?></strong></span>
                                <?php else: ?>
                                    <span class="not-retired">❌ Non retiré</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <a href="liste_arretes.php" class="btn-back">⬅ Retour à la liste complète</a>

            <?php else: ?>
                <p style="text-align:center; color:red; font-weight:bold;">Aucun arrêté trouvé pour : <em><?= htmlspecialchars($search) ?></em></p>
                <a href="liste_arretes.php" class="btn-back">⬅ Retour à la liste complète</a>
                <a href="ajouter_arrete.php" class="btn-back">⬅ Retour à l'Ajouter</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
