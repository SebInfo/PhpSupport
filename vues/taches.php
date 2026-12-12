<link rel="stylesheet" href="style.css">

<h1><?= e($projet['nom']) ?></h1>

<?php if ($projet['description'] !== ''): ?>
    <p><?= e($projet['description']) ?></p>
<?php endif; ?>

<p><a href="index.php?page=projets">Retour à mes projets</a></p>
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

<h2>Tâches</h2>

<?php if ($taches === []): ?>
    <p>Aucune tâche pour ce projet.</p>
<?php else: ?>
    <ul>
        <?php foreach ($taches as $tache): ?>
            <?php $statut = $statuts[$tache['statut']]; ?>
            <li>
                <strong><?= e($tache['titre']) ?></strong>
                <span class="<?= e($statut['classe']) ?>">
                    <?= e($statut['libelle']) ?>
                </span>

                <div class="actions-tache">
                    <form class="formulaire-action" method="post" action="index.php?page=taches&amp;projet_id=<?= (int) $projet['id'] ?>">
                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                        <input type="hidden" name="action" value="modifier_statut">
                        <input type="hidden" name="projet_id" value="<?= (int) $projet['id'] ?>">
                        <input type="hidden" name="id" value="<?= (int) $tache['id'] ?>">
                        <label for="statut-<?= (int) $tache['id'] ?>">Statut</label>
                        <select id="statut-<?= (int) $tache['id'] ?>" name="statut">
                            <?php foreach ($statuts as $valeur => $details): ?>
                                <option value="<?= e($valeur) ?>"<?= $valeur === $tache['statut'] ? ' selected' : '' ?>>
                                    <?= e($details['libelle']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit">Enregistrer le statut</button>
                    </form>

                    <form class="formulaire-action" method="post" action="index.php?page=taches&amp;projet_id=<?= (int) $projet['id'] ?>">
                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                        <input type="hidden" name="action" value="supprimer">
                        <input type="hidden" name="projet_id" value="<?= (int) $projet['id'] ?>">
                        <input type="hidden" name="id" value="<?= (int) $tache['id'] ?>">
                        <button class="bouton-supprimer" type="submit">Supprimer</button>
                    </form>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<h2>Ajouter une tâche</h2>
<form method="post" action="index.php?page=taches&amp;projet_id=<?= (int) $projet['id'] ?>" id="formulaire-tache">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <input type="hidden" name="action" value="ajouter">
    <input type="hidden" name="projet_id" value="<?= (int) $projet['id'] ?>">
    <label for="titre">Nouvelle tâche</label>
    <input type="text" id="titre" name="titre" value="<?= e($titre) ?>" required maxlength="120">
    <button type="submit">Ajouter</button>
</form>
