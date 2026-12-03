<?php
// Le .env utilise le format simple CLE="valeur". PHP le lit dans un tableau.
$fichierEnv = __DIR__ . '/../../.env';
if (!is_readable($fichierEnv)) {
    http_response_code(500);
    exit('Configuration manquante : créez le fichier .env à la racine du projet.');
}

// RAW garde les valeurs sous forme de texte, sans interpréter true, false, etc.
$config = parse_ini_file($fichierEnv, false, INI_SCANNER_RAW);
$clesObligatoires = ['APP_URL', 'DB_HOST', 'DB_USER', 'DB_PASSWORD', 'DB_NAME',
    'DB_PREFIX', 'SMTP_HOST', 'SMTP_USER', 'SMTP_PASSWORD', 'SMTP_PORT',
    'SMTP_FROM', 'SMTP_FROM_NAME'];

foreach ($clesObligatoires as $cle) {
    if ($config === false || !array_key_exists($cle, $config)) {
        http_response_code(500);
        exit('Configuration incomplète : vérifiez le fichier .env.');
    }
}
