<?php
session_start();

// 1. Contrôle d'accès : seul un utilisateur connecté peut s'inscrire (Section 6 & 13 du modop)
if (!isset($_SESSION['id'])) {
    header("Location: ../../assets/components/connexion.php");
    exit;
}

// 2. Vérification du paramètre tournoi_id
$tournoi_id = (int)($_POST['tournoi_id'] ?? 0);
if ($tournoi_id < 1) {
    header("Location: ../../assets/components/tournois.php");
    exit;
}

$joueur_id = (int)$_SESSION['id'];
require_once __DIR__ . '/../config/conf.php';

// 3. Vérifier que le tournoi existe bien en base
$req_tournoi = "SELECT t.nom AS tournoi_nom, j.nom AS jeu_nom
                FROM {$prefixe}tournoi t
                INNER JOIN {$prefixe}jeux j ON t.jeu_id = j.id
                WHERE t.id = ?";
$stmt = mysqli_prepare($connexion, $req_tournoi);
mysqli_stmt_bind_param($stmt, 'i', $tournoi_id);
mysqli_stmt_execute($stmt);
$tournoi = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$tournoi) {
    mysqli_close($connexion);
    header("Location: ../../assets/components/tournois.php?erreur=non_trouve");
    exit;
}

// 4. Vérifier une double inscription (Section 8 du modop)
$req_verif = "SELECT * FROM {$prefixe}inscrire WHERE joueur_id = ? AND tournoi_id = ?";
$stmt = mysqli_prepare($connexion, $req_verif);
mysqli_stmt_bind_param($stmt, 'ii', $joueur_id, $tournoi_id);
mysqli_stmt_execute($stmt);

if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
    // Le joueur est déjà inscrit
    mysqli_close($connexion);
    header("Location: ../../assets/components/tournois.php?erreur=deja_inscrit");
    exit;
}

// 5. Enregistrer l'inscription dans la table AP3_inscrire (Section 7 du modop)
$req_insert = "INSERT INTO {$prefixe}inscrire (joueur_id, tournoi_id) VALUES (?, ?)";
$stmt = mysqli_prepare($connexion, $req_insert);
mysqli_stmt_bind_param($stmt, 'ii', $joueur_id, $tournoi_id);
mysqli_stmt_execute($stmt);

// 6. Récupérer les informations du joueur pour le mail de confirmation
$req_user = "SELECT email, prenom, nom FROM {$prefixe}joueur WHERE id = ?";
$stmt = mysqli_prepare($connexion, $req_user);
mysqli_stmt_bind_param($stmt, 'i', $joueur_id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_close($connexion);

if ($user) {
    require_once __DIR__ . '/../includes/mailer.php';
    envoyerConfirmationInscription($user['email'], $user['prenom'], $user['nom'], $tournoi['tournoi_nom']);
}

header("Location: ../../assets/components/tournois.php?msg=inscrit");
exit;
