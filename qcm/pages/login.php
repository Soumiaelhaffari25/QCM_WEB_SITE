<!-- pages/login.php -->
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion</title>
  <link rel="stylesheet" href="../css/loginn.css">
</head>
<body>
  <div class="login-container">
    
    <div class="login-header">
      <h2>Connexion</h2>
    </div>

    <?php
    if (isset($_SESSION['error'])) {
      echo "<p style='color:red'>" . $_SESSION['error'] . "</p>";
      unset($_SESSION['error']);
    }
    ?>

    <form action="../process/login_process.php" method="POST" class="login-form">
      <label for="username">Nom d'utilisateur :</label><br>
      <input type="text" id="username" name="username" required><br><br>

      <label for="password">Mot de passe :</label><br>
      <input type="password" id="password" name="password" required><br><br>

      <label for="role">Vous êtes :</label><br>
      <select name="role" id="role" required>
        <option value="">-- Sélectionner --</option>
        <option value="etudiant">Étudiant</option>
        <option value="admin">Administrateur</option>
      </select><br><br>

      <button type="submit">Se connecter</button>
    </form>

    <div class="signup-link">
      Pas encore inscrit ? <a href="register_choice.php">Créer un compte</a>
    </div>
    
  </div>
</body>
</html>
