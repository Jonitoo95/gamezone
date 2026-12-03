<?php
session_start();

// Contrôle des droits administrateur (Section 13 du modop)
if (!isset($_SESSION['id']) || ($_SESSION['type'] ?? 0) != 1) {
    header("Location: ../../assets/components/connexion.php");
    exit;
}

$tournoi_id = (int)($_POST['tournoi_id'] ?? 0);
$joueur_id = (int)($_POST['joueur_id'] ?? 0);
if ($tournoi_id < 1 || $joueur_id < 1) {
    header("Location: ../../assets/components/tournois.php");
    exit;
}

require_once __DIR__ . '/../config/conf.php';

// Suppression de l'inscription (Section 10 du modop)
$requete = "DELETE FROM {$prefixe}inscrire WHERE joueur_id = ? AND tournoi_id = ?";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, 'ii', $joueur_id, $tournoi_id);
mysqli_stmt_execute($stmt);

mysqli_close($connexion);
header("Location: ../../assets/components/admin_inscrits.php?tournoi_id=$tournoi_id&msg=supprime");
exit;
?>
