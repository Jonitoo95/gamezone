<?php
// Préparer les données utilisées par assets/components/jeux.php.
require_once __DIR__ . '/../config/conf.php';
require_once __DIR__ . '/../includes/images.php';
$requete = "SELECT nom, description, logo, note FROM {$prefixe}jeux ORDER BY nom ASC";
$resultat = mysqli_query($connexion, $requete);
$liste_jeux = [];
while ($jeu = mysqli_fetch_assoc($resultat)) {
    $jeu['logo_url'] = cheminLogoJeu($jeu['logo']);
    $liste_jeux[] = $jeu;
}
mysqli_close($connexion);
