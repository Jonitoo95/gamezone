<?php
// Préparer les données utilisées par assets/components/joueurs.php.
if (!isset($_SESSION['id']) || ($_SESSION['type'] ?? 0) != 1) {
    header('Location: connexion.php');
    exit;
}
require_once __DIR__ . '/../config/conf.php';
$requete = "SELECT id, nom, prenom, email, type FROM {$prefixe}joueur ORDER BY nom ASC";
$resultat = mysqli_query($connexion, $requete);
$liste_joueurs = mysqli_fetch_all($resultat, MYSQLI_ASSOC);
mysqli_close($connexion);
