<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/session.php';
require __DIR__ . '/../config/fonctions.php';

use App\Modeles\ListeTaches;

if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: connexion.php');
    exit;
}

$pdo = require __DIR__ . '/../config/connexion-bdd.php';

$listeTaches = new ListeTaches($pdo);
$titre = '';
$erreur = '';
$message = '';

if (isset($_GET['message']) && $_GET['message'] === 'ajoutee') {
    $message = 'La tâche a été ajoutée.';
}

if (isset($_GET['message']) && $_GET['message'] === 'terminee') {
    $message = 'La tâche a été terminée.';
}

if (isset($_GET['message']) && $_GET['message'] === 'supprimee') {
    $message = 'La tâche a été supprimée.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'ajouter') {
        $brut = $_POST['titre'] ?? '';
        $titre = is_string($brut) && mb_check_encoding($brut, 'UTF-8')
            ? mb_trim($brut, null, 'UTF-8')
            : '';

        if ($titre === '' || mb_strlen($titre, 'UTF-8') > 120) {
            http_response_code(422);
            $erreur = 'Le titre doit contenir entre 1 et 120 caractères.';
        } else {
            $listeTaches->ajouter($titre);
            header('Location: index.php?message=ajoutee', true, 303);
            exit;
        }
    } elseif (
        !isset($_POST['id'])
        || !is_string($_POST['id'])
        || !ctype_digit($_POST['id'])
        || (int) $_POST['id'] < 1
    ) {
        $message = 'L’identifiant de la tâche est invalide.';
    } elseif ($action === 'terminer') {
        $listeTaches->terminer((int) $_POST['id']);
        header('Location: index.php?message=terminee', true, 303);
        exit;
    } elseif ($action === 'supprimer') {
        $listeTaches->supprimer((int) $_POST['id']);
        header('Location: index.php?message=supprimee', true, 303);
        exit;
    } else {
        $message = 'L’action demandée est invalide.';
    }
}

$taches = $listeTaches->toutes();
$emailConnecte = (string) $_SESSION['email'];
$estAdministrateur = ($_SESSION['role'] ?? '') === 'admin';

require __DIR__ . '/../vues/taches.php';
