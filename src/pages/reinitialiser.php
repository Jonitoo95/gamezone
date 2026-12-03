<?php
// Préparer les données utilisées par assets/components/reinitialiser.php.
require_once __DIR__ . '/../config/conf.php';

// 1. On vérifie qu'il y a bien un token dans l'URL
if (!isset($_GET['token']) || empty($_GET['token'])) {
    die("Lien invalide ou manquant.");
}

$token = $_GET['token'];

// 2. On vérifie si le token existe, n'est pas utilisé, et n'est pas expiré
$req = "SELECT id FROM {$prefixe}reset_password WHERE token = ? AND utilise = 0 AND expiration > NOW()";
$stmt = mysqli_prepare($connexion, $req);
mysqli_stmt_bind_param($stmt, "s", $token);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    die("Ce lien est invalide, expiré, ou a déjà été utilisé.");
}
mysqli_stmt_close($stmt);
mysqli_close($connexion);
