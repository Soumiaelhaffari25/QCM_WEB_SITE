<?php
session_start();
require_once '../includes/db.php';

// Vérification si l'utilisateur est connecté et s'il est un administrateur
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Requête pour récupérer les scores des étudiants
$query = "SELECT users.prenom, users.nom, qcm_result.score, qcm_result.date_passage 
          FROM qcm_result
          JOIN users ON qcm_result.user_id = users.id
          ORDER BY qcm_result.date_passage DESC";


// Exécution de la requête
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scores des étudiants</title>
    <link rel="stylesheet" href="../css/score.css">
</head>
<body>

    <h1>Scores des étudiants</h1>
    
    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Prénom</th>
                    <th>Nom</th>
                    <th>Score</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['prenom']); ?></td>
                        <td><?php echo htmlspecialchars($row['nom']); ?></td>
                        <td><?php echo htmlspecialchars($row['score']); ?></td>
                        <td><?php echo htmlspecialchars($row['date_passage']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aucun score n'a été enregistré pour le moment.</p>
    <?php endif; ?>
    
    <a href="admin_dashboard.php">Retour au tableau de bord</a>

</body>
</html>

<?php
// Fermeture de la connexion
$conn->close();
?>
