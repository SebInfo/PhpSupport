<?php

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/session.php';
require __DIR__ . '/../config/fonctions.php';

use App\Controleurs\AdministrationControleur;
use App\Modeles\Utilisateur;

$pdo = require __DIR__ . '/../config/connexion-bdd.php';
$controleur = new AdministrationControleur(new Utilisateur($pdo));
$controleur->afficher();
