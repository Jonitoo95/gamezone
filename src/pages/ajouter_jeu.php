<?php
// La session est déjà démarrée par le composant avant cette vérification.
if (!isset($_SESSION['id']) || ($_SESSION['type'] ?? 0) != 1) {
    header('Location: connexion.php');
    exit;
}

$messagesErreur = [
    'champs' => 'Saisissez un nom de 50 caractères maximum et une description de longueur raisonnable.',
    'fichier' => 'Sélectionnez un logo et vérifiez que son envoi s’est terminé correctement.',
    'note' => 'La note doit être comprise entre 0 et 5.',
    'taille' => 'Le logo ne doit pas dépasser 2 Mo.',
    'format' => 'Le logo doit être une image JPEG, PNG ou WebP.',
    'enregistrement' => 'Impossible d’enregistrer le logo. Vérifiez le dossier images/jeux/ et ses droits d’écriture.',
    'bdd' => 'Le jeu n’a pas pu être enregistré. Réessayez plus tard.'
];
$erreur = '';
$code = $_GET['erreur'] ?? '';
if (isset($messagesErreur[$code])) {
    $erreur = $messagesErreur[$code];
}
