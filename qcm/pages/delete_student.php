<?php
session_start();
require_once '../includes/db.php';

// Vérifier que c'est bien un administrateur connecté
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Vérifier que l'ID de l'étudiant est fourni
if (isset($_GET['id'])) {
    $student_id = $_GET['id'];

    // Supprimer l'étudiant de la base de données
    $sql = "DELETE FROM users WHERE id = ? AND role = 'etudiant'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $student_id);

    if ($stmt->execute()) {
        // Rediriger vers la gestion avec un message de succès
        header("Location: manage_students.php?message=Étudiant supprimé avec succès");
        exit();
    } else {
        echo "Erreur lors de la suppression de l'étudiant.";
    }
} else {
    echo "Aucun étudiant spécifié.";
}
?>
