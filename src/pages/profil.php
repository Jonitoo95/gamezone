<?php
// Étapes 1 et 2 du modop : protéger le profil et lire le joueur de la session.
if (!isset($_SESSION['id'])) {
    header('Location: connexion.php');
    exit;
}
$idJoueur = (int)$_SESSION['id'];
require_once __DIR__ . '/../config/conf.php';

$requete = "SELECT id, nom, prenom, email FROM {$prefixe}joueur WHERE id = ?";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, 'i', $idJoueur);
mysqli_stmt_execute($stmt);
$joueur = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

// Un ancien compte supprimé ne doit plus donner accès à un profil.
if (!$joueur) {
    session_unset();
    session_destroy();
    header('Location: connexion.php');
    exit;
}

// Étape 6 : retrouver uniquement les tournois du joueur connecté.
$requete = "SELECT t.id, t.nom, t.date, j.nom AS jeu
            FROM {$prefixe}inscrire i
            INNER JOIN {$prefixe}tournoi t ON i.tournoi_id = t.id
            INNER JOIN {$prefixe}jeux j ON t.jeu_id = j.id
            WHERE i.joueur_id = ?
            ORDER BY t.date";
$stmt = mysqli_prepare($connexion, $requete);
mysqli_stmt_bind_param($stmt, 'i', $idJoueur);
mysqli_stmt_execute($stmt);
$tournois = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
mysqli_stmt_close($stmt);
mysqli_close($connexion);

$messagesSucces = [
    'profil_modifie' => 'Vos informations ont été enregistrées.',
    'mdp_modifie' => 'Votre mot de passe a été modifié.',
    'desinscrit' => 'Votre désinscription a bien été prise en compte.'
];
$messagesErreur = [
    'champs' => 'Vérifiez les champs : nom et prénom de 50 caractères maximum et email valide.',
    'email' => 'Cette adresse email est déjà utilisée.',
    'mdp' => 'Le mot de passe doit contenir au moins 8 caractères et ne pas dépasser 72 octets.',
    'serveur' => 'La modification a échoué. Réessayez plus tard.'
];
$message = '';
$messageType = '';
$code = $_GET['msg'] ?? '';
if (isset($messagesSucces[$code])) {
    $message = $messagesSucces[$code];
    $messageType = 'success-banner';
}
$code = $_GET['erreur'] ?? '';
if (isset($messagesErreur[$code])) {
    $message = $messagesErreur[$code];
    $messageType = 'error-banner';
}
