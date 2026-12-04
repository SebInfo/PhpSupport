<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/fonctions.php';

use App\Modeles\Utilisateur;

$pdo = require __DIR__ . '/../config/connexion-bdd.php';

$gestionUtilisateurs = new Utilisateur($pdo);
$email = '';
$erreur = '';
$message = '';

if (isset($_GET['message']) && $_GET['message'] === 'compte-cree') {
    $message = 'Votre compte a été créé. Vous pourrez vous connecter à la prochaine étape.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailSaisi = $_POST['email'] ?? '';
    $motDePasse = $_POST['mot_de_passe'] ?? '';
    $confirmationMotDePasse = $_POST['confirmation_mot_de_passe'] ?? '';

    $email = is_string($emailSaisi) ? trim($emailSaisi) : '';

    if (!is_string($motDePasse) || !is_string($confirmationMotDePasse)) {
        $erreur = 'Les données du formulaire sont invalides.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $erreur = 'Saisissez une adresse email valide.';
    } elseif (mb_strlen($motDePasse, 'UTF-8') < 12) {
        $erreur = 'Le mot de passe doit contenir au moins 12 caractères.';
    } elseif (strlen($motDePasse) > 72) {
        // PASSWORD_DEFAULT utilise actuellement bcrypt, limité à 72 octets.
        $erreur = 'Le mot de passe est trop long.';
    } elseif ($motDePasse !== $confirmationMotDePasse) {
        $erreur = 'La confirmation du mot de passe est incorrecte.';
    } elseif ($gestionUtilisateurs->rechercherParEmail($email) !== null) {
        $erreur = 'Cette adresse email est déjà utilisée.';
    } else {
        $empreinte = password_hash(
            $motDePasse,
            PASSWORD_DEFAULT
        );

        try {
            $gestionUtilisateurs->ajouter($email, $empreinte);
            header('Location: inscription.php?message=compte-cree', true, 303);
            exit;
        } catch (\PDOException) {
            // La contrainte UNIQUE peut détecter un doublon entre deux requêtes.
            $erreur = 'Cette adresse email est déjà utilisée.';
        }
    }

    if ($erreur !== '') {
        http_response_code(422);
    }
}
require __DIR__ . '/../vues/inscription.php';
