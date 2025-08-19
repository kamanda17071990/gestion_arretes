<?php
session_start();

// Rediriger si l'utilisateur n'est pas connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de Bord</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background-color: #f5f7fa;
            color: #333;
            padding: 20px;
        }

        header {
            background-color: #004080;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        nav a {
            color: #fff;
            margin: 0 10px;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .dashboard-container {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .dashboard-container h1 {
            color: #004080;
            font-size: 26px;
            margin-bottom: 10px;
        }

        .dashboard-container p {
            font-size: 18px;
            margin-bottom: 30px;
        }

        .dashboard-buttons {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .dashboard-buttons a.btn {
            display: block;
            background-color: #004080;
            color: white;
            padding: 14px;
            border-radius: 6px;
            font-size: 17px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .dashboard-buttons a.btn:hover {
            background-color: #003366;
        }

        .dashboard-buttons a.logout {
            background-color: #800000;
        }

        .dashboard-buttons a.logout:hover {
            background-color: #660000;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            font-size: 14px;
            color: #666;
        }

        /* Responsive sur mobile */
        @media (max-width: 600px) {
            body {
                padding: 10px;
            }

            .dashboard-container {
                padding: 20px;
            }

            .dashboard-container h1 {
                font-size: 22px;
            }

            .dashboard-buttons a.btn {
                font-size: 15px;
                padding: 12px;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>MINISTÈRE DE LA JUSTICE</h1>
    <nav>
        <a href="dashboard.php">🏠 Accueil</a>
        <a href="liste_arretes.php">📋 Liste</a>
        <a href="imprimer_arretes.php" class="btn">📜 Imprimer toute la liste</a>
        <a href="logout.php">🚪 Déconnexion</a>
    </nav>
</header>

<div class="dashboard-container">
    <h1>Bienvenue, <?php echo htmlspecialchars($_SESSION['nom']); ?> !</h1>
    <p>Que souhaitez-vous faire ?</p>

    <div class="dashboard-buttons">
        <a href="ajouter_arrete.php" class="btn">➕ Ajouter un arrêté</a>
        <a href="liste_arretes.php" class="btn">📋 Liste des arrêtés</a>
        <a href="recherche.php" class="btn">🔍 Rechercher un arrêté</a>
        <a href="logout.php" class="btn logout">🚪 Se déconnecter</a>
    </div>
</div>

<footer>
    &copy; 2025 - République Démocratique du Congo - Ministère de la Justice
</footer>

</body>
</html>
