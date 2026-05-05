<?php
session_start();
require_once '../includes/db.php'; // Connexion à la BDD

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $role = trim($_POST["role"]);

    // Vérifie que tous les champs sont remplis
    if (empty($username) || empty($password) || empty($role)) {
        $_SESSION['error'] = "Veuillez remplir tous les champs.";
        header("Location: ../pages/login.php");
        exit();
    }

    // Préparation de la requête
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND role = ?");
    $stmt->bind_param("ss", $username, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    // Vérifie si l'utilisateur existe
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Vérifie le mot de passe
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($role === "etudiant") {
                header("Location: ../pages/student_dashboard.php");
            } else if ($role === "admin") {
                header("Location: ../pages/admin_dashboard.php");
            }
            exit();
        } else {
            $_SESSION['error'] = "Mot de passe incorrect.";
            header("Location: ../pages/login.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "Aucun utilisateur trouvé avec ce rôle.";
        header("Location: ../pages/login.php");
        exit();
    }
} else {
    header("Location: ../pages/login.php");
    exit();
}
