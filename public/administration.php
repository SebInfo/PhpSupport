<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/session.php';
require __DIR__ . '/../config/fonctions.php';

use App\Modeles\Utilisateur;

if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: connexion.php');
    exit;
}

if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    exit('Accès interdit.');
}

$pdo = require __DIR__ . '/../config/connexion-bdd.php';

$gestionUtilisateurs = new Utilisateur($pdo);
$utilisateurs = $gestionUtilisateurs->tousPourAdministration();

require __DIR__ . '/../vues/administration.php';
