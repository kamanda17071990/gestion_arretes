<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/db.php';

try {
    // Requête pour récupérer tous les arrêtés triés par date d'enregistrement décroissante
    $stmt = $conn->prepare("SELECT * FROM arretes ORDER BY date_enregistrement DESC");
    $stmt->execute();
    $arretes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur lors de la récupération des arrêtés : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Afficher les Arrêtés</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f6fa;
            margin: 0; padding: 0;
        }
        .table-container {
            max-width: 95%;
            margin: 30px auto;
            background-color: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #2c3e50;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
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
        tr:nth-child(even) {
            background-color: #f0f8ff;
        }
        a {
            text-decoration: none;
            color: #0066cc;
        }
        a:hover {
            text-decoration: underline;
        }
        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 20px;
            background-color: #ccc;
            border-radius: 6px;
            text-decoration: none;
            color: #000;
        }
        .btn-add {
            background-color: #2ecc71;
            color: #fff;
            float: right;
            margin-bottom: 15px;
        }
        .btn-retirer {
            background-color: #e67e22;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 13px;
        }
        .action-links a {
            margin-right: 10px;
        }
        @media (max-width: 768px) {
            .btn-add {
                float: none;
                display: block;
                margin-top: 10px;
                margin-bottom: 20px;
                text-align: center;
            }
            table, thead, tbody, th, td, tr {
                display: block;
            }
            th {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }
            td {
                position: relative;
                padding-left: 50%;
                margin-bottom: 10px;
                border: none;
                border-bottom: 1px solid #ddd;
            }
            td:before {
                position: absolute;
                top: 12px;
                left: 12px;
                width: 45%;
                padding-right: 10px;
                font-weight: bold;
                white-space: nowrap;
            }
            td:nth-of-type(1):before { content: "#"; }
            td:nth-of-type(2):before { content: "Numéro"; }
            td:nth-of-type(3):before { content: "Dénomination"; }
            td:nth-of-type(4):before { content: "Date de signature"; }
            td:nth-of-type(5):before { content: "Signateur"; }
            td:nth-of-type(6):before { content: "Date d’enregistrement"; }
            td:nth-of-type(7):before { content: "Fichier PDF"; }
            td:nth-of-type(8):before { content: "Retrait"; }
            td:nth-of-type(9):before { content: "Actions"; }
        }
    </style>
</head>
<body>
    <div class="table-container">
        <h1>📜 Liste des Arrêtés</h1>

        <a href="ajouter_arrete.php" class="btn btn-add">➕ Ajouter un nouvel arrêté</a>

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
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($arretes)): ?>
                    <?php foreach ($arretes as $index => $a): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($a['numero']) ?></td>
                            <td><?= htmlspecialchars($a['denomination']) ?></td>
                            <td><?= htmlspecialchars($a['date_signature']) ?></td>
                            <td><?= htmlspecialchars($a['signateur']) ?></td>
                            <td><?= htmlspecialchars($a['date_enregistrement']) ?></td>
                            <td>
                                <?php if (!empty($a['fichier_pdf'])): ?>
                                    <a href="arretes_pdf/<?= htmlspecialchars($a['fichier_pdf']) ?>" target="_blank">📄 Voir PDF</a>
                                <?php else: ?>
                                    ❌ Aucun PDF
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($a['date_retrait'])): ?>
                                    ✅ Retiré le <?= date('d/m/Y', strtotime($a['date_retrait'])) ?><br>
                                    par <strong><?= htmlspecialchars($a['nom_retraitant']) ?></strong>
                                <?php else: ?>
                                    <a href="retirer_arrete.php?id=<?= $a['id'] ?>" class="btn-retirer">📌 Retirer</a>
                                <?php endif; ?>
                            </td>
                            <td class="action-links">
                                <a href="modifier_arrete.php?id=<?= $a['id'] ?>">✏ Modifier</a>
                                <a href="supprimer_arrete.php?id=<?= $a['id']; ?>" 
                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet arrêté ?');"> Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="9">Aucun arrêté enregistré.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="dashboard.php" class="btn">⬅ Retour au tableau de bord</a>
    </div>

    <div style="text-align: center; margin-bottom: 20px;">
        <img src="images/logo_justice.png" alt="Logo Ministère de la Justice" width="120">
    </div>
</body>
</html>
