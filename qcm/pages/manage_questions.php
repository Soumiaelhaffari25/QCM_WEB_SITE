<?php
session_start();
require_once '../includes/db.php';

// Vérifier que c'est bien un administrateur connecté
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Récupérer toutes les questions
$sql = "SELECT * FROM quiz_questions";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gérer les Questions</title>
</head>
<body>
    <h1>Gestion des questions du QCM</h1>

    <p><a href="add_question.php">➕ Ajouter une nouvelle question</a></p>
    <link rel="stylesheet" href="../css/manage_question.css">


    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Question</th>
                <th>Option A</th>
                <th>Option B</th>
                <th>Option C</th>
                <th>Option D</th>
                <th>Réponse correcte</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['question']) ?></td>
                <td><?= htmlspecialchars($row['option_a']) ?></td>
                <td><?= htmlspecialchars($row['option_b']) ?></td>
                <td><?= htmlspecialchars($row['option_c']) ?></td>
                <td><?= htmlspecialchars($row['option_d']) ?></td>
                <td><?= strtoupper($row['bonne_reponse']) ?></td>
                <td>
                    <a href="edit_question.php?id=<?= $row['id'] ?>">✏️ Modifier</a> | 
                    <a href="delete_question.php?id=<?= $row['id'] ?>" onclick="return confirm('Supprimer cette question ?');">🗑️ Supprimer</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>

