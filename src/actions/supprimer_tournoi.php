<?php
session_start();

// 1. Contrôle des droits administrateur (Section 13 du modop)
if (!isset($_SESSION['id']) || ($_SESSION['type'] ?? 0) != 1) {
    header("Location: ../../assets/components/connexion.php");
    exit;
}

$tournoi_id = (int)($_POST['id'] ?? 0);
if ($tournoi_id < 1) {
    header("Location: ../../assets/components/tournois.php");
    exit;
}

require_once __DIR__ . '/../config/conf.php';

// Les deux suppressions réussissent ensemble, sinon on annule tout.
mysqli_begin_transaction($connexion);
try {
    // 1. Supprimer d'abord les inscriptions du tournoi (Section 12 du modop)
    $stmt = mysqli_prepare($connexion, "DELETE FROM {$prefixe}inscrire WHERE tournoi_id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $tournoi_id);
    mysqli_stmt_execute($stmt);

    // 2. Puis supprimer le tournoi
    $stmt = mysqli_prepare($connexion, "DELETE FROM {$prefixe}tournoi WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $tournoi_id);
    mysqli_stmt_execute($stmt);

    mysqli_commit($connexion);
} catch (mysqli_sql_exception $e) {
    mysqli_rollback($connexion);
    error_log('GameZone : suppression du tournoi impossible.');
    http_response_code(500);
    exit('Le tournoi n’a pas pu être supprimé.');
}

mysqli_close($connexion);
header("Location: ../../assets/components/tournois.php?msg=supprime");
exit;
?>
