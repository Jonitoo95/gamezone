<?php
require_once __DIR__ . '/environment.php';

// Un nom de table ne peut pas être remplacé par un ? dans une requête SQL.
$prefixe = $config['DB_PREFIX'];
if (!preg_match('/^[a-zA-Z0-9_]+$/', $prefixe)) {
    http_response_code(500);
    exit('Le préfixe des tables est invalide dans le .env.');
}

try {
    $connexion = mysqli_connect(
        $config['DB_HOST'],
        $config['DB_USER'],
        $config['DB_PASSWORD'],
        $config['DB_NAME']
    );
    mysqli_set_charset($connexion, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('GameZone : connexion MySQL impossible.');
    http_response_code(503);
    exit('La base de données est momentanément indisponible.');
}
