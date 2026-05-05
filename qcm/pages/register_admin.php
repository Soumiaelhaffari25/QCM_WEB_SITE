<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription Administrateur</title>
  <link rel="stylesheet" href="../css/register_admin.css">
</head>
<body>

  <h2>Inscription Administrateur</h2>

  <form action="../process/register_admin_process.php" method="POST">
    <label for="prenom">Prénom :</label><br>
    <input type="text" id="prenom" name="prenom" required><br><br>

    <label for="nom">Nom :</label><br>
    <input type="text" id="nom" name="nom" required><br><br>

    <label for="username">Nom d'utilisateur :</label><br>
    <input type="text" id="username" name="username" required><br><br>

    <label for="email">Email :</label><br>
    <input type="email" id="email" name="email" required><br><br>

    <label for="password">Mot de passe :</label><br>
    <input type="password" id="password" name="password" required><br><br>

    <!-- Champ facultatif : fonction du poste -->
    <label for="fonction">Fonction (facultatif) :</label><br>
    <input type="text" id="fonction" name="fonction"><br><br>

    <input type="submit" value="S'inscrire">
  </form>

  <p><a href="register_choice.php">← Retour</a></p>

</body>
</html>
