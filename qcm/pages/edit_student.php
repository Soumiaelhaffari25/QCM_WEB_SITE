<?php
session_start();
require_once '../includes/db.php';

// Vérifie si l'utilisateur est un administrateur
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Vérifie si un ID d'étudiant est passé dans l'URL
if (isset($_GET['id'])) {
    $student_id = $_GET['id'];

    // Récupère les informations de l'étudiant
    $sql = "SELECT id, prenom, nom, username, email, filiere FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Si l'étudiant existe, pré-remplir le formulaire
    if ($result->num_rows > 0) {
        $student = $result->fetch_assoc();
    } else {
        echo "Étudiant non trouvé.";
        exit();
    }
} else {
    echo "Aucun étudiant sélectionné.";
    exit();
}

// Traitement du formulaire de mise à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $filiere = $_POST['filiere'];

    // Mettre à jour les informations de l'étudiant
    $update_sql = "UPDATE users SET prenom = ?, nom = ?, email = ?, filiere = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssssi", $prenom, $nom, $email, $filiere, $student_id);

    if ($update_stmt->execute()) {
        header("Location: manage_students.php?message=Etudiant modifié avec succès");
        exit();
    } else {
        echo "Erreur lors de la mise à jour des informations.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier Étudiant</title>
  <link rel="stylesheet" href="../css/edit_s.css">
</head>
<body>

  <h2>Modifier l'Étudiant</h2>

  <p><a href="manage_students.php">Retour à la gestion des étudiants</a></p>

  <form action="edit_student.php?id=<?php echo $student_id; ?>" method="POST">
    <label for="prenom">Prénom:</label>
    <input type="text" name="prenom" id="prenom" value="<?php echo $student['prenom']; ?>" required>

    <label for="nom">Nom:</label>
    <input type="text" name="nom" id="nom" value="<?php echo $student['nom']; ?>" required>

    <label for="email">Email:</label>
    <input type="email" name="email" id="email" value="<?php echo $student['email']; ?>" required>

    <label for="filiere">Filière:</label>
    <input type="text" name="filiere" id="filiere" value="<?php echo $student['filiere']; ?>" required>

    <input type="submit" value="Mettre à jour">
  </form>

</body>
</html>
