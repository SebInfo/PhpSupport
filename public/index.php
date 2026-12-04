<?php

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/session.php';
require __DIR__ . '/../config/fonctions.php';

use App\Controleurs\TacheControleur;
use App\Modeles\ListeTaches;

$pdo = require __DIR__ . '/../config/connexion-bdd.php';
$controleur = new TacheControleur(new ListeTaches($pdo));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controleur->traiter();
} else {
    $controleur->afficher();
}
