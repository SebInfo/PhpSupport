<?php

namespace App\Controleurs;

use App\Modeles\Utilisateur;
use PDOException;

/**
 * Traite l'inscription, la connexion et la déconnexion des utilisateurs.
 */
class AuthentificationControleur
{
    public function __construct(private Utilisateur $gestionUtilisateurs)
    {
    }

    /**
     * Affiche le formulaire de connexion ou vérifie les identifiants envoyés.
     */
    public function connexion(): void
    {
        if (isset($_SESSION['utilisateur_id'])) {
            header('Location: index.php?page=projets', true, 303);
            exit;
        }

        $email = '';
        $erreur = '';
        $message = '';

        if (isset($_GET['message']) && $_GET['message'] === 'compte-cree') {
            $message = 'Votre compte a été créé. Vous pouvez maintenant vous connecter.';
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $emailSaisi = $_POST['email'] ?? '';
            $motDePasse = $_POST['mot_de_passe'] ?? '';

            $email = is_string($emailSaisi) ? trim($emailSaisi) : '';

            if (is_string($motDePasse) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $utilisateur = $this->gestionUtilisateurs->rechercherParEmail($email);

                if ($utilisateur !== null && password_verify(
                    $motDePasse,
                    $utilisateur['mot_de_passe']
                )) {
                    // Renouvelle l'identifiant pour limiter la fixation de session.
                    session_regenerate_id(true);

                    $_SESSION['utilisateur_id'] = $utilisateur['id'];
                    $_SESSION['email'] = $utilisateur['email'];
                    $_SESSION['role'] = $utilisateur['role'];

                    header('Location: index.php?page=projets', true, 303);
                    exit;
                }
            }

            // Le message reste identique pour ne pas révéler l'existence d'un compte.
            $erreur = 'Adresse email ou mot de passe incorrect.';
            http_response_code(422);
        }

        require __DIR__ . '/../../vues/connexion.php';
    }

    /**
     * Affiche le formulaire d'inscription ou crée un nouveau compte validé.
     */
    public function inscription(): void
    {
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
            } elseif ($this->gestionUtilisateurs->rechercherParEmail($email) !== null) {
                $erreur = 'Cette adresse email est déjà utilisée.';
            } else {
                $empreinte = password_hash($motDePasse, PASSWORD_DEFAULT);

                try {
                    $this->gestionUtilisateurs->ajouter($email, $empreinte);
                    header('Location: index.php?page=connexion&message=compte-cree', true, 303);
                    exit;
                } catch (PDOException) {
                    // La contrainte UNIQUE peut détecter un doublon entre deux requêtes.
                    $erreur = 'Cette adresse email est déjà utilisée.';
                }
            }

            if ($erreur !== '') {
                http_response_code(422);
            }
        }

        require __DIR__ . '/../../vues/inscription.php';
    }

    /**
     * Détruit la session uniquement pour une demande POST.
     */
    public function deconnexion(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Allow: POST');
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $parametresCookie = session_get_cookie_params();

            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $parametresCookie['path'],
                'domain' => $parametresCookie['domain'],
                'secure' => $parametresCookie['secure'],
                'httponly' => $parametresCookie['httponly'],
                'samesite' => 'Lax',
            ]);
        }

        session_destroy();

        header('Location: index.php?page=connexion', true, 303);
        exit;
    }
}
