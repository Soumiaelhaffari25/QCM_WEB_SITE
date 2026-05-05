<?php
session_start();
require_once '../includes/db.php';

// Vérifie si l'utilisateur est bien un admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Vérifie si un ID de question a été passé en paramètre
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $question_id = intval($_GET['id']);

    // Requête de suppression
    $stmt = $conn->prepare("DELETE FROM quiz_questions WHERE id = ?");
    $stmt->bind_param("i", $question_id);

    if ($stmt->execute()) {
        // Redirection avec message de succès
        header("Location: ../pages/manage_questions.php?delete=success");
        exit();
    } else {
        echo "Erreur lors de la suppression de la question : " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "ID de question invalide.";
}

$conn->close();
?>
