<?php
session_start();

// Vérifie si l'utilisateur est connecté et est un administrateur
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Tableau de bord Administrateur</title>
  <link rel="stylesheet" href="../css/admin_dash.css">
</head>
<body>

  <h2>Bienvenue, Administrateur</h2>

  <p>Que souhaitez-vous faire ?</p>

  <div class="admin-dashboard">
    <a href="manage_students.php">
      <button>Gérer les Étudiants</button>
    </a>

    <a href="manage_questions.php">
      <button>Gérer les Questions du QCM</button>
    </a>

    <a href="view_scores.php">
      <button>Voir les Résultats des Étudiants</button>
    </a>
  </div>

  <p><a href="logout.php">Se déconnecter</a></p>

</body>
</html>
