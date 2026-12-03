<?php
session_start();

$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email = trim($_POST['email'] ?? '');
$mdp = $_POST['mdp'] ?? '';

if ($nom === '' || $prenom === '' || mb_strlen($nom) > 50 || mb_strlen($prenom) > 50
    || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100
    || mb_strlen($mdp) < 8 || strlen($mdp) > 72) {
    header('Location: ../../assets/components/inscription.php?erreur=champs');
    exit;
}

require_once __DIR__ . '/../config/conf.php';

// Vérifier si l'adresse est déjà utilisée.
$stmt = mysqli_prepare($connexion, "SELECT id FROM {$prefixe}joueur WHERE email = ?");
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$resultat = mysqli_stmt_get_result($stmt);
if (mysqli_fetch_assoc($resultat)) {
    header('Location: ../../assets/components/inscription.php?erreur=email');
    exit;
}
mysqli_stmt_close($stmt);

$hash = password_hash($mdp, PASSWORD_DEFAULT);
$requete = "INSERT INTO {$prefixe}joueur (nom, prenom, email, mdp, type) VALUES (?, ?, ?, ?, 0)";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, 'ssss', $nom, $prenom, $email, $hash);

try {
    mysqli_stmt_execute($stmt);
} catch (mysqli_sql_exception $e) {
    error_log('GameZone : inscription impossible, code SQL ' . $e->getCode());
    header('Location: ../../assets/components/inscription.php?erreur=serveur');
    exit;
}

session_regenerate_id(true);
$_SESSION['id'] = mysqli_insert_id($connexion);
$_SESSION['type'] = 0;
$_SESSION['nom'] = $nom;
mysqli_stmt_close($stmt);
mysqli_close($connexion);

require_once __DIR__ . '/../includes/mailer.php';
envoyerBienvenue($email, $prenom, $nom);
header('Location: ../../assets/components/tournois.php?msg=compte_cree');
exit;
