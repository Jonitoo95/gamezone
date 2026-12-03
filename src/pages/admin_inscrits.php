<?php
// Préparer les données utilisées par assets/components/admin_inscrits.php.

// 1. Contrôle des droits administrateur (Section 13 du modop)
if (!isset($_SESSION['id']) || ($_SESSION['type'] ?? 0) != 1) {
    header("Location: connexion.php");
    exit;
}

if (!isset($_GET['tournoi_id']) || empty($_GET['tournoi_id'])) {
    header("Location: tournois.php");
    exit;
}

$tournoi_id = (int)$_GET['tournoi_id'];
require_once __DIR__ . '/../config/conf.php';

// Récupérer les informations du tournoi
$req_tournoi = "SELECT t.nom, t.date, j.nom AS jeu 
                FROM {$prefixe}tournoi t
                INNER JOIN {$prefixe}jeux j ON t.jeu_id = j.id
                WHERE t.id = ?";
$stmt = mysqli_prepare($connexion, $req_tournoi);
mysqli_stmt_bind_param($stmt, 'i', $tournoi_id);
mysqli_stmt_execute($stmt);
$tournoi = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$tournoi) {
    header("Location: tournois.php?erreur=non_trouve");
    exit;
}

$date_fr = date("d/m/Y", strtotime($tournoi['date']));

// Récupérer la liste des inscrits au tournoi (Section 9 du modop)
$requete = "SELECT j.id, j.nom, j.prenom, j.email
            FROM {$prefixe}inscrire i
            INNER JOIN {$prefixe}joueur j ON i.joueur_id = j.id
            WHERE i.tournoi_id = ?
            ORDER BY j.nom ASC";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, 'i', $tournoi_id);
mysqli_stmt_execute($stmt);
$resultat = mysqli_stmt_get_result($stmt);
$nb_inscrits = mysqli_num_rows($resultat);
$liste_joueurs = mysqli_fetch_all($resultat, MYSQLI_ASSOC);
mysqli_close($connexion);
