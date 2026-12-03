<?php
// Démarrer la session avant tout affichage.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
