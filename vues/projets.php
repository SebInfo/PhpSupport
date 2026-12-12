<link rel="stylesheet" href="style.css">

<h1>Mes projets</h1>

<p>Connecté avec l'adresse <?= e($emailConnecte) ?></p>

<?php if ($estAdministrateur): ?>
    <p><a href="index.php?page=administration">Administration</a></p>
<?php endif; ?>

<form method="post" action="index.php?page=deconnexion">
    <button type="submit">Se déconnecter</button>
</form>

<?php if ($message !== ''): ?>
    <p><?= e($message) ?></p>
<?php endif; ?>

<?php if ($erreur !== ''): ?>
    <p role="alert"><?= e($erreur) ?></p>
<?php endif; ?>

<h2>Liste des projets</h2>

<?php if ($projets === []): ?>
    <p>Aucun projet pour le moment.</p>
<?php else: ?>
    <ul>
        <?php foreach ($projets as $projet): ?>
            <li>
                <strong><?= e($projet['nom']) ?></strong>
                <?php if ($projet['description'] !== ''): ?>
                    <p><?= e($projet['description']) ?></p>
                <?php endif; ?>
                <a href="index.php?page=taches&amp;projet_id=<?= (int) $projet['id'] ?>">
                    Ouvrir
                </a>
                <a href="index.php?page=projets&amp;id=<?= (int) $projet['id'] ?>">
                    Modifier
                </a>
                <form
                    method="post"
                    action="index.php?page=projets"
                    onsubmit="return confirm('Le projet et toutes ses tâches seront définitivement supprimés.');"
                >
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <input type="hidden" name="action" value="supprimer">
                    <input type="hidden" name="id" value="<?= (int) $projet['id'] ?>">
                    <button type="submit">Supprimer</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php if ($projetEdition !== null): ?>
    <h2>Modifier un projet</h2>
    <form method="post" action="index.php?page=projets">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="modifier">
        <input type="hidden" name="id" value="<?= (int) $projetEdition['id'] ?>">
        <p>
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="<?= e($projetEdition['nom']) ?>" required maxlength="120">
        </p>
        <p>
            <label for="description">Description</label>
            <textarea id="description" name="description" maxlength="500"><?= e($projetEdition['description']) ?></textarea>
        </p>
        <button type="submit">Enregistrer</button>
        <a href="index.php?page=projets">Annuler</a>
    </form>
<?php else: ?>
    <h2>Ajouter un projet</h2>
    <form method="post" action="index.php?page=projets">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="ajouter">
        <p>
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="<?= e($nom) ?>" required maxlength="120">
        </p>
        <p>
            <label for="description">Description</label>
            <textarea id="description" name="description" maxlength="500"><?= e($description) ?></textarea>
        </p>
        <button type="submit">Ajouter</button>
    </form>
<?php endif; ?>
