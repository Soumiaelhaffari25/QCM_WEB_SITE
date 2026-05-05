<?php
session_start();

// Si l'utilisateur est connecté, redirige vers le tableau de bord
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: ../pages/admin_dashboard.php");
    } else {
        header("Location: ../pages/student_dashboard.php");
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d'accueil</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>

    <h1>Bienvenue sur le site du QCM</h1>
    <p><a href="login.php">Se connecter</a> ou <a href="register.php">S'inscrire</a></p>

</body>
</html>
