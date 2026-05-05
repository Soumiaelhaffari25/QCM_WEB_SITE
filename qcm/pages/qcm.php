<?php
session_start();
require_once '../includes/db.php';

// Vérifie que l'utilisateur est connecté et est un étudiant
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'etudiant') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Récupère les questions du QCM
$stmt = $conn->prepare("SELECT * FROM quiz_questions");
$stmt->execute();
$questions = $stmt->get_result();

// Si le formulaire est soumis, traiter les réponses
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $score = 0;

    // Vérifie les réponses
    foreach ($questions as $index => $question) {
        $user_answer = $_POST['question' . $question['id']] ?? ''; // Récupère la réponse de l'étudiant

        // Si la réponse est correcte, on augmente le score
        if ($user_answer == $question['bonne_reponse']) {
            $score++;
        }
    }

    // Enregistre le score dans la base de données
    $stmt = $conn->prepare("INSERT INTO qcm_result (user_id, score) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $score);
    $stmt->execute();

    // Redirige vers le tableau de bord avec le score
    header("Location: student_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Passer le QCM</title>
    <link rel="stylesheet" href="../css/qcm.css">
</head>
<body>

<h2>Passer le QCM</h2>
<form action="qcm.php" method="POST">

<?php while ($question = $questions->fetch_assoc()): ?>
    <div class="question">
        <p><strong><?= $question['question'] ?></strong></p>
        <input type="radio" name="question<?= $question['id'] ?>" value="A" id="q<?= $question['id'] ?>_A" required>
        <label for="q<?= $question['id'] ?>_A"><?= $question['option_a'] ?></label><br>

        <input type="radio" name="question<?= $question['id'] ?>" value="B" id="q<?= $question['id'] ?>_B">
        <label for="q<?= $question['id'] ?>_B"><?= $question['option_b'] ?></label><br>

        <input type="radio" name="question<?= $question['id'] ?>" value="C" id="q<?= $question['id'] ?>_C">
        <label for="q<?= $question['id'] ?>_C"><?= $question['option_c'] ?></label><br>

        <input type="radio" name="question<?= $question['id'] ?>" value="D" id="q<?= $question['id'] ?>_D">
        <label for="q<?= $question['id'] ?>_D"><?= $question['option_d'] ?></label><br><br>
    </div>
<?php endwhile; ?>

<button type="submit">Soumettre le QCM</button>

</form>

</body>
</html>
