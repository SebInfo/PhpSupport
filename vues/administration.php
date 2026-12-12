<link rel="stylesheet" href="style.css">

<h1>Administration</h1>

<p><a href="index.php?page=projets">Retour aux projets</a></p>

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
