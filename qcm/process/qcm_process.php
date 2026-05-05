<?php
session_start();
require_once '../includes/db.php';

// Vérifier si l'étudiant est connecté et qu'il n'a pas déjà soumis le QCM
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Vérification si le QCM est soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $score = 0;
    
    // Supposons que les questions sont stockées dans un tableau avec des réponses
    $questions = [
        1 => $_POST['question_1'],
        2 => $_POST['question_2'],
        3 => $_POST['question_3'],
        // Ajoute toutes les questions ici...
    ];

    // Vérifier les réponses et calculer le score
    foreach ($questions as $question_id => $response) {
        $query = "SELECT bonne_reponse FROM quiz_questions WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $question_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $correct_answer = $result->fetch_assoc()['bonne_reponse'];

        if ($response == $correct_answer) {
            $score++;
        }
    }

    // Enregistrer le score dans la base de données
    $query = "INSERT INTO qcm_result (user_id, score, date_passage) VALUES (?, ?, NOW())";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $user_id, $score);
    if ($stmt->execute()) {
        header("Location: ../pages/results.php?score=$score");
        exit();
    } else {
        echo "Erreur lors de l'enregistrement du score.";
    }
} else {
    echo "Accès non autorisé.";
}
?>
