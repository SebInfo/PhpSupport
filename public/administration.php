<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/session.php';

use App\Modeles\Utilisateur;

/**
 * Échappe un texte avant de l'insérer dans le HTML.
 */
function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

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
?>
<h1>Administration</h1>

<p><a href="index.php">Retour aux tâches</a></p>

<table>
    <thead>
        <tr>
            <th scope="col">Adresse email</th>
            <th scope="col">Rôle</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($utilisateurs as $utilisateur): ?>
            <tr>
                <td><?= e($utilisateur['email']) ?></td>
                <td><?= e($utilisateur['role']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
