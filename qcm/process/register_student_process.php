<?php
session_start();
require_once '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $prenom = trim($_POST["prenom"]);
    $nom = trim($_POST["nom"]);
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $filiere = trim($_POST["filiere"]);

    // Vérifie que tous les champs sont remplis
    if (empty($prenom) || empty($nom) || empty($username) || empty($email) || empty($password) || empty($filiere)) {
        $_SESSION['error'] = "Tous les champs sont obligatoires.";
        header("Location: ../pages/register_student.php");
        exit();
    }

    // Hachage du mot de passe
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Requête d'insertion
    $stmt = $conn->prepare("INSERT INTO users (prenom, nom, username, email, password, role, filiere) VALUES (?, ?, ?, ?, ?, 'etudiant', ?)");
    $stmt->bind_param("ssssss", $prenom, $nom, $username, $email, $hashed_password, $filiere);

    if ($stmt->execute()) {
        header("Location: ../pages/inscription_success.php");
        exit();
    } else {
        $_SESSION['error'] = "Erreur lors de l'inscription.";
        header("Location: ../pages/register_student.php");
        exit();
    }
} else {
    header("Location: ../pages/register_student.php");
    exit();
}
