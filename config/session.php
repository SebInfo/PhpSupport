<?php

// Refuse un identifiant de session inconnu du serveur.
ini_set('session.use_strict_mode', '1');

// Accepte uniquement le cookie de session, pas un identifiant dans l'URL.
ini_set('session.use_only_cookies', '1');

// La détection se limite à la connexion directe, sans en-tête de proxy non vérifié.
$https = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';

// Ces paramètres doivent être définis avant le démarrage de la session.
session_set_cookie_params([
    // 0 : le navigateur supprime le cookie quand sa session se termine.
    'lifetime' => 0,
    // Le cookie est valable pour toutes les pages de l'application.
    'path' => '/',
    // JavaScript ne peut pas lire le cookie de session.
    'httponly' => true,
    // Le cookie passe uniquement par HTTPS lorsque HTTPS est utilisé.
    'secure' => $https,
    // Limite l'envoi du cookie lors de certaines navigations intersites.
    'samesite' => 'Lax',
]);

session_start();
