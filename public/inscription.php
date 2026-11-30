<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Utilisateur;

/**
 * Échappe un texte avant de l'insérer dans le HTML.
 */
function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$configuration = require __DIR__ . '/../config/database.php';
$pdo = new PDO(
    $configuration['dsn'],
    $configuration['utilisateur'],
    $configuration['mot_de_passe'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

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
?>
<h1>Créer un compte</h1>

<?php if ($message !== ''): ?>
    <p><?= e($message) ?></p>
<?php endif; ?>

<?php if ($erreur !== ''): ?>
    <p role="alert"><?= e($erreur) ?></p>
<?php endif; ?>

<form method="post">
    <p>
        <label for="email">Adresse email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?= e($email) ?>"
            required
        >
    </p>

    <p>
        <label for="mot_de_passe">Mot de passe</label>
        <input
            type="password"
            id="mot_de_passe"
            name="mot_de_passe"
            required
            minlength="12"
        >
    </p>

    <p>
        <label for="confirmation_mot_de_passe">Confirmation du mot de passe</label>
        <input
            type="password"
            id="confirmation_mot_de_passe"
            name="confirmation_mot_de_passe"
            required
            minlength="12"
        >
    </p>

    <button type="submit">Créer mon compte</button>
</form>
