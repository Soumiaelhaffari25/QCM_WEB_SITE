<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Question</title>
    <link rel="stylesheet" href="../css/add_q.css"> <!-- Ajoute ton CSS ici -->
</head>
<body>
    <h2>Ajouter une nouvelle question</h2>
    
    <form action="../process/add_question_process.php" method="POST">
        <label for="question">Question :</label>
        <input type="text" name="question" id="question" placeholder="Entrez la question" required>

        <label for="option_a">Option A :</label>
        <input type="text" name="option_a" id="option_a" placeholder="Option A" required>

        <label for="option_b">Option B :</label>
        <input type="text" name="option_b" id="option_b" placeholder="Option B" required>

        <label for="option_c">Option C :</label>
        <input type="text" name="option_c" id="option_c" placeholder="Option C" required>

        <label for="option_d">Option D :</label>
        <input type="text" name="option_d" id="option_d" placeholder="Option D" required>

        <label for="bonne_reponse">Bonne réponse :</label>
        <select name="bonne_reponse" id="bonne_reponse" required>
            <option value="a">Option A</option>
            <option value="b">Option B</option>
            <option value="c">Option C</option>
            <option value="d">Option D</option>
        </select>

        <label for="categorie">Catégorie :</label>
        <select name="categorie" id="categorie" required>
            <option value="maths">Maths</option>
            <option value="economy">Economie</option>
        </select>

        <button type="submit">Ajouter la question</button>
    </form>

    <a href="admin_dashboard.php">Retour au tableau de bord</a>
</body>
</html>
