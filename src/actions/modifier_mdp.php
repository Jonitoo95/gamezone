<?php
require_once __DIR__ . '/../includes/session.php';
if (!isset($_SESSION['id'])) {
    header('Location: ../../assets/components/connexion.php');
    exit;
}

// Étape 5 : hacher le nouveau mot de passe du joueur identifié par sa session.
$idJoueur = (int)$_SESSION['id'];
$nouveauMdp = $_POST['nouveau_mdp'] ?? '';
if (mb_strlen($nouveauMdp) < 8 || strlen($nouveauMdp) > 72) {
    header('Location: ../../assets/components/profil.php?erreur=mdp');
    exit;
}
$hash = password_hash($nouveauMdp, PASSWORD_DEFAULT);
require_once __DIR__ . '/../config/conf.php';
$requete = "UPDATE {$prefixe}joueur SET mdp = ? WHERE id = ?";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, 'si', $hash, $idJoueur);
try {
    mysqli_stmt_execute($stmt);
} catch (mysqli_sql_exception $e) {
    error_log('GameZone : modification du mot de passe impossible.');
    header('Location: ../../assets/components/profil.php?erreur=serveur');
    exit;
}
mysqli_stmt_close($stmt);
mysqli_close($connexion);
header('Location: ../../assets/components/profil.php?msg=mdp_modifie');
exit;
