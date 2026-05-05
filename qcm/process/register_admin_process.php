<?php
session_start();
include '../includes/db.php';

// Vérification des données
if (
    isset($_POST['prenom'], $_POST['nom'], $_POST['username'], $_POST['email'], $_POST['password'])
    && !empty($_POST['prenom'])
    && !empty($_POST['nom'])
    && !empty($_POST['username'])
    && !empty($_POST['email'])
    && !empty($_POST['password'])
) {
    $prenom = htmlspecialchars(trim($_POST['prenom']));
    $nom = htmlspecialchars(trim($_POST['nom']));
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'admin';

    // Vérifier si l'username ou l'email existe déjà
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['error'] = "Nom d'utilisateur ou email déjà utilisé.";
        header("Location: ../pages/register_admin.php");
        exit();
    }
    $stmt->close();

    // Insertion dans la base de données
    $stmt = $conn->prepare("INSERT INTO users (prenom, nom, username, email, password, role) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $prenom, $nom, $username, $email, $password, $role);

    if ($stmt->execute()) {
        header("Location: ../pages/inscription_success.php");
        exit();
    } else {
        $_SESSION['error'] = "Erreur lors de l'inscription. Veuillez réessayer.";
        header("Location: ../pages/register_admin.php");
        exit();
    }

} else {
    $_SESSION['error'] = "Tous les champs sont obligatoires.";
    header("Location: ../pages/register_admin.php");
    exit();
}
?>
