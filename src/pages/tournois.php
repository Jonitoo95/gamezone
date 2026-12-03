<?php
// Préparer les données utilisées par assets/components/tournois.php.
require_once __DIR__ . '/../config/conf.php';
require_once __DIR__ . '/../includes/images.php';

// Chaque code reçu dans l'URL correspond à un texte du tableau.
$messagesSucces = [
    'compte_cree' => "Inscription enregistrée ! Bienvenue sur GameZone.",
    'inscrit' => "Votre inscription au tournoi a bien été enregistrée !",
    'desinscrit' => "Votre désinscription a bien été prise en compte.",
    'cree' => "Le tournoi a été créé avec succès.",
    'modifie' => "Le tournoi a été modifié avec succès.",
    'supprime' => "Le tournoi et ses inscriptions ont été supprimés."
];

$messagesErreur = [
    'deja_inscrit' => "Vous êtes déjà inscrit à ce tournoi !",
    'non_trouve' => "Tournoi introuvable."
];

$message = '';
$messageType = '';

// ?? donne une valeur vide si le paramètre n'est pas présent dans l'URL.
$code = $_GET['msg'] ?? '';
if (isset($messagesSucces[$code])) {
    $message = $messagesSucces[$code];
    $messageType = 'success-banner';
}

// Comme avant, une erreur reconnue est prioritaire sur la confirmation.
$code = $_GET['erreur'] ?? '';
if (isset($messagesErreur[$code])) {
    $message = $messagesErreur[$code];
    $messageType = 'error-banner';
}

// Récupération des tournois avec le nom du jeu et son logo (Section 5 du modop)
$requete = "SELECT t.id, t.nom, t.date, j.nom AS jeu, j.logo
            FROM {$prefixe}tournoi t
            INNER JOIN {$prefixe}jeux j ON t.jeu_id = j.id
            ORDER BY t.date ASC";
$resultat = mysqli_query($connexion, $requete);

// Si le joueur est connecté, on récupère la liste des tournois auxquels il est déjà inscrit
$mes_inscriptions = [];
if (isset($_SESSION['id'])) {
    $joueur_id = (int)$_SESSION['id'];
    $req_insc = "SELECT tournoi_id FROM {$prefixe}inscrire WHERE joueur_id = ?";
    $stmt = mysqli_prepare($connexion, $req_insc);
    mysqli_stmt_bind_param($stmt, 'i', $joueur_id);
    mysqli_stmt_execute($stmt);
    $res_insc = mysqli_stmt_get_result($stmt);
    while ($row_i = mysqli_fetch_assoc($res_insc)) {
        $mes_inscriptions[] = $row_i['tournoi_id'];
    }
}
$liste_tournois = [];
while ($tournoi = mysqli_fetch_assoc($resultat)) {
    $tournoi['logo_url'] = cheminLogoJeu($tournoi['logo']);
    $liste_tournois[] = $tournoi;
}
mysqli_close($connexion);
