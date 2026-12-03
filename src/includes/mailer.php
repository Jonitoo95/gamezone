<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../config/environment.php';
require_once __DIR__ . '/../lib/phpmailer/Exception.php';
require_once __DIR__ . '/../lib/phpmailer/PHPMailer.php';
require_once __DIR__ . '/../lib/phpmailer/SMTP.php';

function creerMailer() {
    global $config;
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = $config['SMTP_HOST'];
    $mail->SMTPAuth   = true;
    $mail->Username   = $config['SMTP_USER'];
    $mail->Password   = $config['SMTP_PASSWORD'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = (int)$config['SMTP_PORT'];
    $mail->CharSet    = 'UTF-8';
    $mail->setFrom($config['SMTP_FROM'], $config['SMTP_FROM_NAME']);
    return $mail;
}

function envoyerConfirmationInscription($destinataire, $prenom, $nom, $jeu) {
    try {
        $mail = creerMailer();
        $mail->addAddress($destinataire, "$prenom $nom");

        $mail->isHTML(true);
        $mail->Subject = "Confirmation d'inscription au tournoi GameZone";
        // Ces valeurs sont affichees dans un email HTML.
        $prenom = htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8');
        $nom = htmlspecialchars($nom, ENT_QUOTES, 'UTF-8');
        $jeu = htmlspecialchars($jeu, ENT_QUOTES, 'UTF-8');
        $mail->Body    = "Bonjour $prenom $nom,<br><br>Votre inscription au tournoi GameZone pour le tournoi <b>$jeu</b> a bien été enregistrée !<br><br>Préparez-vous pour le tournoi !";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("GameZone : échec de l'envoi de confirmation.");
        return false;
    }
}

// Email envoyé après la création d'un compte sur le site (mission 3).
function envoyerBienvenue($destinataire, $prenom, $nom) {
    try {
        $mail = creerMailer();
        $mail->addAddress($destinataire, "$prenom $nom");

        $mail->isHTML(true);
        $mail->Subject = "Bienvenue sur GameZone";
        $prenom = htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8');
        $nom = htmlspecialchars($nom, ENT_QUOTES, 'UTF-8');
        $mail->Body    = "Bonjour $prenom $nom,<br><br>Votre compte GameZone a bien été créé !<br><br>Vous pouvez maintenant vous inscrire aux tournois.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("GameZone : échec de l'envoi de l'email de bienvenue : " . $e->getMessage());
        return false;
    }
}
