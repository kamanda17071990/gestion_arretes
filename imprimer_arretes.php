<?php
// Connexion à la base de données
$pdo = new PDO("mysql:host=localhost;dbname=gestion_arretes", "root", "");

// Préparation de la requête SQL (en utilisant les bons champs)
$sql = "SELECT numero, denomination, date_signature, signateur FROM arretes";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$arretes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Arrêtés</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        h2 {
            text-align: center;
        }
        .imprimer {
            margin: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>LISTE DES TOUS LES ARRÊTÉS NOTIFIER </h2>
    <a href="dashboard.php">
    <button style="margin: 20px; padding: 10px 20px; font-size: 16px;">← Retour au tableau de bord</button>
</a>

    <div class="imprimer">
        <button onclick="window.print()">Imprimer la liste</button>
    </div>
    <table>
        <thead>
            <tr>
                <th>Numéro</th>
                <th>Dénomination</th>
                <th>Date de signature</th>
                <th>Signateur</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($arretes as $arrete): ?>
                <tr>
                    <td><?= htmlspecialchars($arrete['numero']) ?></td>
                    <td><?= htmlspecialchars($arrete['denomination']) ?></td>
                    <td><?= htmlspecialchars($arrete['date_signature']) ?></td>
                    <td><?= htmlspecialchars($arrete['signateur']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
