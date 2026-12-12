<?php

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/session.php';
require __DIR__ . '/../config/fonctions.php';

use App\Controleurs\AdministrationControleur;
use App\Controleurs\AuthentificationControleur;
use App\Controleurs\ProjetControleur;
use App\Controleurs\TacheControleur;
use App\Modeles\ListeProjets;
use App\Modeles\ListeTaches;
use App\Modeles\Utilisateur;

$cheminDemande = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Le serveur de développement peut envoyer une ancienne URL absente vers index.php.
if (!is_string($cheminDemande) || !in_array($cheminDemande, ['/', '/index.php'], true)) {
    http_response_code(404);
    exit('Page introuvable.');
}

/**
 * Répond avec 405 quand une route existe mais n'accepte pas la méthode reçue.
 *
 * @param array<int, string> $methodesAutorisees
 */
function repondreMethodeNonAutorisee(array $methodesAutorisees): never
{
    header('Allow: ' . implode(', ', $methodesAutorisees));
    http_response_code(405);
    exit('Méthode non autorisée.');
}

$page = $_GET['page'] ?? 'projets';

if (!is_string($page)) {
    http_response_code(404);
    exit('Page introuvable.');
}

// Le contrôleur frontal crée les dépendances partagées une seule fois.
$pdo = require __DIR__ . '/../config/connexion-bdd.php';
$listeTaches = new ListeTaches($pdo);
$listeProjets = new ListeProjets($pdo);
$gestionUtilisateurs = new Utilisateur($pdo);
$tacheControleur = new TacheControleur($listeTaches, $listeProjets);
$projetControleur = new ProjetControleur($listeProjets);
$authentificationControleur = new AuthentificationControleur($gestionUtilisateurs);
$administrationControleur = new AdministrationControleur($gestionUtilisateurs);

switch ($page) {
    case 'projets':
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $projetControleur->afficher();
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $projetControleur->traiter();
            exit;
        }

        repondreMethodeNonAutorisee(['GET', 'POST']);

    case 'taches':
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $tacheControleur->afficher();
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tacheControleur->traiter();
            exit;
        }

        repondreMethodeNonAutorisee(['GET', 'POST']);

    case 'connexion':
        if ($_SERVER['REQUEST_METHOD'] === 'GET' || $_SERVER['REQUEST_METHOD'] === 'POST') {
            $authentificationControleur->connexion();
            exit;
        }

        repondreMethodeNonAutorisee(['GET', 'POST']);

    case 'inscription':
        if ($_SERVER['REQUEST_METHOD'] === 'GET' || $_SERVER['REQUEST_METHOD'] === 'POST') {
            $authentificationControleur->inscription();
            exit;
        }

        repondreMethodeNonAutorisee(['GET', 'POST']);

    case 'administration':
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $administrationControleur->afficher();
            exit;
        }

        repondreMethodeNonAutorisee(['GET']);

    case 'deconnexion':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $authentificationControleur->deconnexion();
            exit;
        }

        repondreMethodeNonAutorisee(['POST']);

    default:
        http_response_code(404);
        exit('Page introuvable.');
}
