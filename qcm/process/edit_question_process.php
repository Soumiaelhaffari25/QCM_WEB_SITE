<?php
session_start();
require_once '../includes/db.php';

// Vérifie si l'utilisateur est un administrateur
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Vérifie que tous les champs sont envoyés
if (
    isset($_POST['id'], $_POST['question'], $_POST['option_a'], $_POST['option_b'],
          $_POST['option_c'], $_POST['option_d'], $_POST['bonne_reponse'], $_POST['categorie'])
) {
    $id = intval($_POST['id']);
    $question = trim($_POST['question']);
    $a = trim($_POST['option_a']);
    $b = trim($_POST['option_b']);
    $c = trim($_POST['option_c']);
    $d = trim($_POST['option_d']);
    $correct = trim($_POST['bonne_reponse']);
    $categorie = trim($_POST['categorie']);

    // Préparer la requête de mise à jour
    $stmt = $conn->prepare("UPDATE quiz_questions SET question = ?, option_a = ?, option_b = ?, option_c = ?, option_d = ?, bonne_reponse = ?, categorie = ? WHERE id = ?");
    $stmt->bind_param("sssssssi", $question, $a, $b, $c, $d, $correct, $categorie, $id);

    if ($stmt->execute()) {
        header("Location: ../pages/manage_questions.php?update=success");
        exit();
    } else {
        echo "Erreur lors de la mise à jour : " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Tous les champs sont requis.";
}

$conn->close();
?>
