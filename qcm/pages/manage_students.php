<?php if (isset($_GET['message'])): ?>
    <p style="color: green; font-weight: bold;">
        <?php echo htmlspecialchars($_GET['message']); ?>
    </p>
<?php endif; ?>

<?php
session_start();
require_once '../includes/db.php';

// Vérifie si l'utilisateur est un administrateur
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Récupérer tous les étudiants depuis la base de données
$sql = "SELECT id, prenom, nom, username, email, filiere, date_inscription FROM users WHERE role = 'etudiant'";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Gestion des Étudiants</title>
  <link rel="stylesheet" href="../css/manage_s.css">
</head>
<body>

  <h2>Gestion des Étudiants</h2>

  <p><a href="admin_dashboard.php">Retour au Tableau de bord</a></p>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Prénom</th>
        <th>Nom</th>
        <th>Nom d'utilisateur</th>
        <th>Email</th>
        <th>Filière</th>
        <th>Date d'inscription</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if ($result->num_rows > 0) {
        // Affichage des étudiants
        while ($row = $result->fetch_assoc()) {
          echo "<tr>";
          echo "<td>" . $row['id'] . "</td>";
          echo "<td>" . $row['prenom'] . "</td>";
          echo "<td>" . $row['nom'] . "</td>";
          echo "<td>" . $row['username'] . "</td>";
          echo "<td>" . $row['email'] . "</td>";
          echo "<td>" . $row['filiere'] . "</td>";
          echo "<td>" . $row['date_inscription'] . "</td>";
          echo "<td>
                  <a href='edit_student.php?id=" . $row['id'] . "'>Modifier</a> | 
                  <a href='delete_student.php?id=" . $row['id'] . "' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer cet étudiant ?\");'>Supprimer</a>
                </td>";
          echo "</tr>";
        }
      } else {
        echo "<tr><td colspan='8'>Aucun étudiant trouvé</td></tr>";
      }
      ?>
    </tbody>
  </table>

</body>
</html>
