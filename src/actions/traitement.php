<?php
session_start();

$email = trim($_POST['email'] ?? '');
$mdp = $_POST['mdp'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $mdp === '') {
    header('Location: ../../assets/components/connexion.php?erreur=identifiants');
    exit;
}

require_once __DIR__ . '/../config/conf.php';

// Le ? représente une valeur. L'email est envoyé séparément du code SQL.
$requete = "SELECT id, nom, mdp, type FROM {$prefixe}joueur WHERE email = ?";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, 's', $email); // s = chaîne de caractères
mysqli_stmt_execute($stmt);
$resultat = mysqli_stmt_get_result($stmt);
$joueur = mysqli_fetch_assoc($resultat);
mysqli_stmt_close($stmt);
mysqli_close($connexion);

if (!$joueur || !password_verify($mdp, $joueur['mdp'])) {
    header('Location: ../../assets/components/connexion.php?erreur=identifiants');
    exit;
}

// Changer l'identifiant de session après la connexion.
session_regenerate_id(true);
$_SESSION['id'] = $joueur['id'];
$_SESSION['type'] = $joueur['type'];
$_SESSION['nom'] = $joueur['nom'];
header('Location: ../../assets/components/tournois.php');
exit;
