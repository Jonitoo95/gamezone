<?php
require_once __DIR__ . '/../includes/session.php';

// Contrôle de session
if (!isset($_SESSION['id'])) {
    header("Location: ../../assets/components/connexion.php");
    exit;
}

// Le formulaire choisit entre deux pages connues pour le retour après suppression.
$pageRetour = 'tournois.php';
if (isset($_POST['origine']) && $_POST['origine'] === 'profil') {
    $pageRetour = 'profil.php';
}

$tournoi_id = (int)($_POST['tournoi_id'] ?? 0);
if ($tournoi_id < 1) {
    header("Location: ../../assets/components/$pageRetour");
    exit;
}

$joueur_id = (int)$_SESSION['id'];
require_once __DIR__ . '/../config/conf.php';

// Suppression de l'inscription pour ce joueur et ce tournoi
$req_delete = "DELETE FROM {$prefixe}inscrire WHERE joueur_id = ? AND tournoi_id = ?";
$stmt = mysqli_prepare($connexion, $req_delete);
mysqli_stmt_bind_param($stmt, 'ii', $joueur_id, $tournoi_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

mysqli_close($connexion);
header("Location: ../../assets/components/$pageRetour?msg=desinscrit");
exit;
