<?php
require_once __DIR__ . '/../includes/session.php';
if (!isset($_SESSION['id'])) {
    header('Location: ../../assets/components/connexion.php');
    exit;
}

// Étape 4 : les champs viennent du formulaire, l'identité vient de la session.
$idJoueur = (int)$_SESSION['id'];
$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email = trim($_POST['email'] ?? '');
if ($nom === '' || $prenom === '' || mb_strlen($nom) > 50 || mb_strlen($prenom) > 50
    || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    header('Location: ../../assets/components/profil.php?erreur=champs');
    exit;
}

require_once __DIR__ . '/../config/conf.php';
// L'adresse actuelle du joueur reste autorisée, celle d'un autre compte est refusée.
$requete = "SELECT id FROM {$prefixe}joueur WHERE email = ? AND id <> ?";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, 'si', $email, $idJoueur);
mysqli_stmt_execute($stmt);
$existe = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
if ($existe) {
    header('Location: ../../assets/components/profil.php?erreur=email');
    exit;
}

$requete = "UPDATE {$prefixe}joueur SET nom = ?, prenom = ?, email = ? WHERE id = ?";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, 'sssi', $nom, $prenom, $email, $idJoueur);
try {
    mysqli_stmt_execute($stmt);
} catch (mysqli_sql_exception $e) {
    error_log('GameZone : modification du profil impossible.');
    header('Location: ../../assets/components/profil.php?erreur=serveur');
    exit;
}
mysqli_stmt_close($stmt);
mysqli_close($connexion);
$_SESSION['nom'] = $nom;
header('Location: ../../assets/components/profil.php?msg=profil_modifie');
exit;
