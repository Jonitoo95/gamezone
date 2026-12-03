<?php
require_once __DIR__ . '/../includes/session.php';

// Étape 2 : protéger aussi le traitement, pas seulement la page du formulaire.
if (!isset($_SESSION['id']) || ($_SESSION['type'] ?? 0) != 1) {
    header('Location: ../../assets/components/connexion.php');
    exit;
}

// Cette petite fonction évite de répéter la même redirection à chaque erreur.
function erreurAjoutJeu($code) {
    header('Location: ../../assets/components/ajouter_jeu.php?erreur=' . $code);
    exit;
}

$nom = trim($_POST['nom'] ?? '');
$description = trim($_POST['description'] ?? '');
if ($nom === '' || mb_strlen($nom) > 50) {
    erreurAjoutJeu('champs');
}

// Étape 3 : récupérer le fichier, vérifier l'envoi puis la limite de 2 Mo.
if (!isset($_FILES['logo']) || $_FILES['logo']['error'] !== UPLOAD_ERR_OK) {
    erreurAjoutJeu('fichier');
}
$logo = $_FILES['logo'];
if ($logo['size'] > 2 * 1024 * 1024) {
    erreurAjoutJeu('taille');
}

// Étape 4 : lire le vrai type du fichier, sans faire confiance à son nom.
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$type = finfo_file($finfo, $logo['tmp_name']);
finfo_close($finfo);

$typesAutorises = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp'
];
if (!isset($typesAutorises[$type])) {
    erreurAjoutJeu('format');
}

// Étape 5 : choisir un nom unique, avec l'extension du type réellement détecté.
$extension = $typesAutorises[$type];
$nomFichier = uniqid('jeu_', true) . '.' . $extension;
$chemin = 'images/jeux/' . $nomFichier; // Référence à enregistrer en base.
$destination = __DIR__ . '/../../' . $chemin; // Emplacement sur le disque.

// Vérifier la connexion avant de déplacer l'image pour éviter un fichier isolé.
require_once __DIR__ . '/../config/conf.php';

// Étape 6 : déplacer le fichier temporaire vers le dossier du projet.
if (!move_uploaded_file($logo['tmp_name'], $destination)) {
    erreurAjoutJeu('enregistrement');
}

// Étape 7 : ajouter le jeu avec une requête préparée MySQLi.
try {
    $requete = "INSERT INTO {$prefixe}jeux (nom, description, logo) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($connexion, $requete);
    mysqli_stmt_bind_param($stmt, 'sss', $nom, $description, $chemin);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
} catch (mysqli_sql_exception $e) {
    // Si l'insertion échoue, retirer l'image qui n'est liée à aucun jeu.
    unlink($destination);
    error_log('GameZone : ajout du jeu impossible, code SQL ' . $e->getCode());
    mysqli_close($connexion);
    erreurAjoutJeu('bdd');
}

mysqli_close($connexion);
header('Location: ../../assets/components/jeux.php?msg=ajoute');
exit;
