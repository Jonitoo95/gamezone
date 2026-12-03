<?php
session_start();
require_once __DIR__ . '/../config/conf.php';

use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../includes/mailer.php';

$email = trim($_POST['email'] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../../assets/components/mot_de_passe_oublie.php?erreur=email");
    exit;
}

// Vérification de l'email avec une requête préparée
$req = "SELECT id FROM {$prefixe}joueur WHERE email = ?";
$stmt = mysqli_prepare($connexion, $req);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    $joueur_id = $row['id'];
    
    // Génération du token
    $token = bin2hex(random_bytes(32));
    
    // Expiration dans 30 minutes
    $expiration = date("Y-m-d H:i:s", time() + 1800);
    
    // Insertion dans la table
    $insert = "INSERT INTO {$prefixe}reset_password (joueur_id, token, expiration, utilise) VALUES (?, ?, ?, 0)";
    $stmt_insert = mysqli_prepare($connexion, $insert);
    mysqli_stmt_bind_param($stmt_insert, "iss", $joueur_id, $token, $expiration);
    
    if (mysqli_stmt_execute($stmt_insert)) {
        
        try {
            $mail = creerMailer();
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = "Réinitialisation de votre mot de passe";
            
            $lien = rtrim($config['APP_URL'], '/') . '/assets/components/reinitialiser.php?token=' . urlencode($token);
            $lien = htmlspecialchars($lien, ENT_QUOTES, 'UTF-8');
            $mail->Body    = "Pour réinitialiser votre mot de passe, cliquez ici : <a href='$lien'>Lien de réinitialisation</a>";

            $mail->send();
        } catch (Exception $e) {
            // Le visiteur voit le même message, mais l'erreur est notée dans le journal du serveur.
            error_log("GameZone : échec de l'email de réinitialisation : " . $e->getMessage());
        }
    }
}

// Redirection
header("Location: ../../assets/components/mot_de_passe_oublie.php?msg=envoye");
exit;
