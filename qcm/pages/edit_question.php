<?php
session_start();
require_once '../includes/db.php';

// Vérifie si l'utilisateur est un admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Vérifie si un ID est passé
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "ID invalide.";
    exit();
}

$id = intval($_GET['id']);

// Récupération de la question
$stmt = $conn->prepare("SELECT * FROM quiz_questions WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Question non trouvée.";
    exit();
}

$question = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier la Question</title>
    <link rel="stylesheet" href="../css/edit_q.css">
</head>
<body>

<h2>Modifier la Question</h2>

<form action="../process/edit_question_process.php" method="POST">
    <input type="hidden" name="id" value="<?= $question['id'] ?>">

    <label>Question :</label><br>
    <textarea name="question" required><?= htmlspecialchars($question['question']) ?></textarea><br><br>

    <label>Option A :</label><br>
    <input type="text" name="option_a" value="<?= htmlspecialchars($question['option_a']) ?>" required><br><br>

    <label>Option B :</label><br>
    <input type="text" name="option_b" value="<?= htmlspecialchars($question['option_b']) ?>" required><br><br>

    <label>Option C :</label><br>
    <input type="text" name="option_c" value="<?= htmlspecialchars($question['option_c']) ?>" required><br><br>

    <label>Option D :</label><br>
    <input type="text" name="option_d" value="<?= htmlspecialchars($question['option_d']) ?>" required><br><br>

    <label>Bonne réponse (A, B, C ou D) :</label><br>
    <input type="text" name="bonne_reponse" value="<?= htmlspecialchars($question['bonne_reponse']) ?>" required><br><br>

    <label>Catégorie :</label><br>
    <input type="text" name="categorie" value="<?= htmlspecialchars($question['categorie']) ?>" required><br><br>

    <button type="submit">Enregistrer</button>
</form>

<a href="manage_questions.php">Retour à la gestion des questions</a>

</body>
</html>
