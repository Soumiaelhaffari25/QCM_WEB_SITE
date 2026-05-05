<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription Étudiant</title>
  <link rel="stylesheet" href="../css/register_student.css">
</head>
<body>

  <h2>Inscription Étudiant</h2>

  <form action="../process/register_student_process.php" method="POST">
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

    <label for="filiere">Filière :</label><br>
    <input type="text" id="filiere" name="filiere" required><br><br>

    <input type="submit" value="S'inscrire">
  </form>

  <p><a href="register_choice.php">← Retour</a></p>

</body>
</html>
