<?php

/**
 * Crée la connexion PDO commune à l'application.
 *
 * Les identifiants restent dans config/database.php, qui est ignoré par Git.
 */
$configuration = require __DIR__ . '/database.php';

return new PDO(
    $configuration['dsn'],
    $configuration['utilisateur'],
    $configuration['mot_de_passe'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
