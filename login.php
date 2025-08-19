<?php
session_start();
require_once 'config/db.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];

    $sql = "SELECT * FROM utilisateurs WHERE email = :email";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nom'] = $user['nom'];
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "Identifiants invalides.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Ministère de la Justice</title>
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

        .container {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            max-width: 500px;
            margin: 0 auto;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        .logo {
            display: flex;
            justify-content: left;
            align-items: center;
            margin-bottom: 20px;
        }

        .logo img {
            height: 60px;
        }

        h1 {
            text-align: center;
            color: #004080;
            font-size: 26px;
            margin-bottom: 10px;
        }

        h2 {
            text-align: center;
            color: #444;
            font-size: 20px;
            margin-bottom: 25px;
        }

        form label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        form input[type="email"],
        form input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }

        form button {
            margin-top: 25px;
            padding: 12px 20px;
            background-color: #004080;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 17px;
            cursor: pointer;
            width: 100%;
        }

        form button:hover {
            background-color: #003366;
        }

        .error {
            text-align: center;
            color: red;
            font-weight: bold;
            margin-top: 15px;
        }

        footer {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
            color: #666;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }

            h1 {
                font-size: 22px;
            }

            h2 {
                font-size: 18px;
            }

            form input[type="email"],
            form input[type="password"],
            form button {
                font-size: 15px;
            }

            .logo img {
                height: 80px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="logo">
        <img src="images/logo_justice.png" alt="Logo Ministère de la Justice">
    </div>
    <h1>MINISTÈRE DE LA JUSTICE</h1>
    <h1>SECRETARIAT GENERAL</h1>
    <h2>Connexion Sécurisée</h2>

    <?php if ($message): ?>
        <p class="error"><?= $message ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <label for="email">Email :</label>
        <input type="email" name="email" id="email" required>

        <label for="mot_de_passe">Mot de passe :</label>
        <input type="password" name="mot_de_passe" id="mot_de_passe" required>

        <button type="submit">Se connecter</button>
    </form>
</div>

<footer>
    &copy; 2025 - République Démocratique du Congo - Ministère de la Justice
</footer>

</body>
</html>
