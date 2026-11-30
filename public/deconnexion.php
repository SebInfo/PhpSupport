<?php
require __DIR__ . '/../config/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Méthode non autorisée.');
}

// Vide les valeurs enregistrées dans la session PHP en mémoire.
$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $parametresCookie = session_get_cookie_params();

    // Supprime le cookie du navigateur avec le même chemin et le même domaine.
    setcookie(session_name(), '', [
        'expires' => time() - 42000,
        'path' => $parametresCookie['path'],
        'domain' => $parametresCookie['domain'],
        'secure' => $parametresCookie['secure'],
        'httponly' => $parametresCookie['httponly'],
        'samesite' => 'Lax',
    ]);
}

// Détruit les données de session conservées côté serveur.
session_destroy();

header('Location: connexion.php', true, 303);
exit;
