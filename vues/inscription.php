<link rel="stylesheet" href="style.css">

<h1>Créer un compte</h1>

<?php if ($message !== ''): ?>
    <p><?= e($message) ?></p>
<?php endif; ?>

<?php if ($erreur !== ''): ?>
    <p role="alert"><?= e($erreur) ?></p>
<?php endif; ?>

<form method="post" action="index.php?page=inscription">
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
