<?php
// Préparer les données utilisées par assets/components/admin_tournoi.php.

// Contrôle d'accès administrateur (Section 13 du modop)
if (!isset($_SESSION['id']) || ($_SESSION['type'] ?? 0) != 1) {
    header("Location: connexion.php");
    exit;
}

require_once __DIR__ . '/../config/conf.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$est_modification = ($id > 0);

$nom = "";
$date = "";
$jeu_id = 0;
$erreur = "";

// Si modification, charger les données existantes
if ($est_modification) {
    $req = "SELECT * FROM {$prefixe}tournoi WHERE id = ?";
    $stmt = mysqli_prepare($connexion, $req);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    if ($t = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
        $nom = $t['nom'];
        $date = $t['date'];
        $jeu_id = (int)$t['jeu_id'];
    } else {
        header("Location: tournois.php?erreur=non_trouve");
        exit;
    }
}

// Traitement du formulaire lors de la soumission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $jeu_id = (int)($_POST['jeu_id'] ?? 0);

    if ($nom === '' || mb_strlen($nom) > 100 || $jeu_id < 1 || $date === '') {
        $erreur = 'Vérifiez le nom (100 caractères maximum), le jeu et la date.';
    } else {
        if ($est_modification) {
            $sql = "UPDATE {$prefixe}tournoi SET nom = ?, date = ?, jeu_id = ? WHERE id = ?";
            $stmt = mysqli_prepare($connexion, $sql);
            mysqli_stmt_bind_param($stmt, 'ssii', $nom, $date, $jeu_id, $id);
            $message = 'modifie';
        } else {
            $sql = "INSERT INTO {$prefixe}tournoi (nom, date, jeu_id) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($connexion, $sql);
            mysqli_stmt_bind_param($stmt, 'ssi', $nom, $date, $jeu_id);
            $message = 'cree';
        }

        // s = texte, i = entier. La redirection est commune aux deux cas.
        try {
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            mysqli_close($connexion);
            header("Location: tournois.php?msg=$message");
            exit;
        } catch (mysqli_sql_exception $e) {
            error_log('GameZone : enregistrement du tournoi impossible.');
            $erreur = 'Enregistrement impossible. Vérifiez le jeu sélectionné ou réessayez plus tard.';
        }
    }
}

// Récupération de la liste des jeux disponibles pour le <select>
$req_jeux = "SELECT id, nom FROM {$prefixe}jeux ORDER BY nom ASC";
$res_jeux = mysqli_query($connexion, $req_jeux);
$liste_jeux = mysqli_fetch_all($res_jeux, MYSQLI_ASSOC);
mysqli_close($connexion);
