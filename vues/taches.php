<h1>Mes tâches</h1>

<p>Connecté avec l'adresse <?= e($emailConnecte) ?></p>

<?php if ($estAdministrateur): ?>
    <?php // Masquer ce lien ne protège pas la page : le contrôle est aussi côté serveur. ?>
    <p><a href="index.php?page=administration">Administration</a></p>
<?php endif; ?>

<form method="post" action="index.php?page=deconnexion">
    <button type="submit">Se déconnecter</button>
</form>

<ul>
    <?php foreach ($taches as $tache): ?>
        <li>
            <?= e($tache['titre']) ?>

            <?php if ((int) $tache['terminee'] === 1): ?>
                <strong>Terminée</strong>
            <?php else: ?>
                <form method="post" action="index.php?page=taches">
                    <input type="hidden" name="action" value="terminer">
                    <input type="hidden" name="id" value="<?= (int) $tache['id'] ?>">
                    <button type="submit">Terminer</button>
                </form>
            <?php endif; ?>

            <form method="post" action="index.php?page=taches">
                <input type="hidden" name="action" value="supprimer">
                <input type="hidden" name="id" value="<?= (int) $tache['id'] ?>">
                <button type="submit">Supprimer</button>
            </form>
        </li>
    <?php endforeach; ?>
</ul>

<?php if ($message !== ''): ?>
    <p><?= e($message) ?></p>
<?php endif; ?>

<form method="post" action="index.php?page=taches" id="formulaire-tache">
    <input type="hidden" name="action" value="ajouter">
    <label for="titre">Nouvelle tâche</label>
    <?php if ($erreur !== ''): ?>
        <p role="alert"><?= e($erreur) ?></p>
    <?php endif; ?>
    <input
        type="text"
        id="titre"
        name="titre"
        value="<?= e($titre) ?>"
        required
        maxlength="120"
    >
    <button type="submit">Ajouter</button>
</form>

<script src="validation.js"></script>
