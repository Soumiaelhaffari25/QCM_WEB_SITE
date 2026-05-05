<?php
session_start();
require_once '../includes/db.php';

// Vérifie que l'utilisateur est connecté et est un étudiant
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'etudiant') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Vérifie si l'étudiant a déjà passé le QCM
$stmt = $conn->prepare("SELECT score FROM qcm_result WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$has_passed = $result->num_rows > 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord Étudiant</title>
    <link rel="stylesheet" href="../css/student_dashboard.css">
</head>
<body>

<h2>Bienvenue, <?= htmlspecialchars($username) ?> 👋</h2>

<?php if ($has_passed): 
    $data = $result->fetch_assoc(); ?>
    <p>✅ Vous avez déjà passé le QCM.</p>
    <p><strong>Score :</strong> <?= $data['score'] ?>/20</p>
<?php else: ?>
    <p>⚠️ Vous n'avez pas encore passé le QCM.</p>
    <a href="qcm.php"><button>Passer le QCM</button></a>
<?php endif; ?>

<br><br>
<a href="logout.php"><button>Se déconnecter</button></a>

</body>
</html>
