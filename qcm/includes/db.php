<?php
$host = 'localhost';
$user = 'root';
$password = ''; // Par défaut avec WampServer, pas de mot de passe
$dbname = 'insea_school';

// Connexion à MySQL avec mysqli
$conn = new mysqli($host, $user, $password, $dbname);

// Vérifie la connexion
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}
?>
