<link rel="stylesheet" href="style.css">

<h1>Connexion</h1>

<?php if ($message !== ''): ?>
    <p class="message"><?= e($message) ?></p>
    <p><a class="bouton" href="index.php?page=connexion">Se connecter</a></p>
<?php endif; ?>

<?php if ($erreur !== ''): ?>
    <p role="alert"><?= e($erreur) ?></p>
<?php endif; ?>

<form method="post" action="index.php?page=connexion">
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

<p><a href="index.php?page=inscription">Créer un compte</a></p>
