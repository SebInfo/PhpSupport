<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/session.php';
require __DIR__ . '/../config/fonctions.php';

use App\Modeles\Utilisateur;

if (isset($_SESSION['utilisateur_id'])) {
    header('Location: index.php', true, 303);
    exit;
}

$pdo = require __DIR__ . '/../config/connexion-bdd.php';

$gestionUtilisateurs = new Utilisateur($pdo);
$email = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailSaisi = $_POST['email'] ?? '';
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    $email = is_string($emailSaisi) ? trim($emailSaisi) : '';

    if (is_string($motDePasse) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $utilisateur = $gestionUtilisateurs->rechercherParEmail($email);

        if ($utilisateur !== null) {
            $motDePasseValide = password_verify(
                $motDePasse,
                $utilisateur['mot_de_passe']
            );

            if ($motDePasseValide) {
                // Renouvelle l'identifiant pour limiter la fixation de session.
                session_regenerate_id(true);

                $_SESSION['utilisateur_id'] = $utilisateur['id'];
                $_SESSION['email'] = $utilisateur['email'];
                $_SESSION['role'] = $utilisateur['role'];

                header('Location: index.php', true, 303);
                exit;
            }
        }
    }

    // Le message reste identique pour ne pas révéler l'existence d'un compte.
    $erreur = 'Adresse email ou mot de passe incorrect.';
    http_response_code(422);
}
require __DIR__ . '/../vues/connexion.php';
