<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/session.php';

use App\Utilisateur;

/**
 * Échappe un texte avant de l'insérer dans le HTML.
 */
function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if (isset($_SESSION['utilisateur_id'])) {
    header('Location: index.php', true, 303);
    exit;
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
?>
<h1>Connexion</h1>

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
        >
    </p>

    <button type="submit">Se connecter</button>
</form>

<p><a href="inscription.php">Créer un compte</a></p>
