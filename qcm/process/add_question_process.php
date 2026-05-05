<?php
session_start();
require_once '../includes/db.php';

// Vérification si l'utilisateur est connecté et s'il est un administrateur
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Vérification des champs du formulaire
if (
    isset($_POST['question'], $_POST['option_a'], $_POST['option_b'], $_POST['option_c'], $_POST['option_d'], $_POST['bonne_reponse'], $_POST['categorie'])
) {
    // Récupération des données du formulaire et nettoyage
    $question = trim($_POST['question']);
    $a = trim($_POST['option_a']);
    $b = trim($_POST['option_b']);
    $c = trim($_POST['option_c']);
    $d = trim($_POST['option_d']);
    $correct = $_POST['bonne_reponse']; // Option correcte
    $subject = $_POST['categorie']; // Catégorie (Maths, Economie)

    // Préparation de la requête SQL pour insérer la nouvelle question
    $stmt = $conn->prepare("INSERT INTO quiz_questions (question, option_a, option_b, option_c, option_d, bonne_reponse, categorie) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $question, $a, $b, $c, $d, $correct, $subject);

    // Exécution de la requête
    if ($stmt->execute()) {
        // Si l'insertion est réussie, rediriger vers la page de gestion des questions avec un message de succès
        header("Location: ../pages/manage_questions.php?success=1");
        exit();
    } else {
        // En cas d'erreur dans l'insertion
        echo "Erreur lors de l'ajout de la question : " . $stmt->error;
    }

    // Fermeture de la requête
    $stmt->close();
} else {
    // Si un champ est manquant, afficher un message d'erreur
    echo "Tous les champs sont requis.";
}

// Fermeture de la connexion à la base de données
$conn->close();
?>
