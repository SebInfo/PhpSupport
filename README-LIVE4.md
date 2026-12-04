# Live 4 — Refactorisation progressive vers MVC

## Point de départ et prérequis

La branche `live4-mvc` part du commit `70888d0d82ba731d0f61e03f8514c6a4a32df14f`
de `live3-authentification`. Le Live 3 conserve ses fonctions : inscription,
connexion, sessions, rôles, administration, tâches et déconnexion par POST.

Prévoir PHP 8.4 avec `pdo_mysql` et `mbstring`, MySQL 8.4 LTS et Composer.
Créer `config/database.php` à partir de `config/database.php.example`, puis :

```bash
composer install
php -S localhost:8001 -t public
```

## Avant et après

Au Live 3, chaque page publique créait sa connexion PDO et mélangeait la
réception de la requête, le traitement et le HTML. L'objectif du Live 4 est de
réorganiser le même programme, progressivement, sans framework ni nouvelle
fonction métier.

## Étape 1 — Organiser les modèles et centraliser PDO

Les classes déplacées dans `src/Modeles/` représentent l'accès aux données du
programme : `ListeTaches` exécute les requêtes des tâches et `Utilisateur` celles
des comptes. Un modèle ne se réduit pas forcément à un DAO : il rassemble les
données, leurs règles utiles et leur accès dans le périmètre du programme.

`config/connexion-bdd.php` lit la configuration locale ignorée par Git et
retourne le même objet PDO configuré avec les erreurs en exception. Les pages
injectent ensuite cet objet dans leurs modèles. Il n'y a ni singleton ni classe
de connexion à apprendre.

Fichiers principaux :

- `src/Modeles/ListeTaches.php` et `src/Modeles/Utilisateur.php` ;
- `config/connexion-bdd.php` ;
- les quatre pages publiques qui créaient auparavant PDO.

À montrer : ouvrir `src/Modeles/ListeTaches.php`, suivre sa requête préparée
`ajouter()` depuis `public/index.php`, puis ouvrir `config/connexion-bdd.php`.
Tester le CRUD, l'inscription et la connexion dans le navigateur.

Les protections existantes sont conservées : requêtes préparées, validation
serveur, échappement HTML, hachage des mots de passe, sessions et déconnexion
POST. Le Live 3 ne possédait pas de jeton CSRF ; cette étape n'en ajoute pas.

## Étape 2 — Séparer les vues de la logique applicative

Le HTML des quatre écrans est désormais dans `vues/`, hors de `public/` :
`taches.php`, `connexion.php`, `inscription.php` et `administration.php`.
Chaque point d'entrée public conserve provisoirement la requête HTTP, les
contrôles d'accès, les validations, les appels aux modèles et les redirections.
Il prépare ensuite les variables de présentation et charge sa vue avec
`require`.

Les vues affichent des variables déjà préparées, des conditions et des boucles,
mais elles ne font aucune requête SQL, validation, redirection ou décision
d'autorisation. `config/fonctions.php` contient le seul helper `e()` partagé
pour l'échappement HTML.

Fichiers principaux :

- `vues/taches.php`, à suivre avec la variable `$taches` ;
- les trois autres vues et `config/fonctions.php` ;
- les pages de `public/`, devenues plus faciles à lire avant la vue.

À montrer : partir de `$taches = $listeTaches->toutes()` dans `public/index.php`,
puis passer à `vues/taches.php` pour observer le `foreach`. Modifier brièvement
le titre `<h1>` dans la vue permet de constater que le traitement ne change pas ;
restaurer ensuite le titre avant de poursuivre.

## Étape 3 — Introduire les contrôleurs MVC

`src/Controleurs/` contient trois classes concrètes : `TacheControleur`,
`AuthentificationControleur` et `AdministrationControleur`. Un contrôleur reçoit
la demande, vérifie d'abord les accès requis, appelle le modèle injecté par son
constructeur, puis choisit une vue ou une redirection.

Les fichiers publics restent provisoirement des points d'entrée distincts. Ils
chargent Composer et la configuration utile, construisent le modèle et le
contrôleur, puis appellent une méthode explicite. Ils ne dupliquent plus les
validations ni les traitements.

Extrait à projeter dans `public/index.php` :

```php
$controleur = new TacheControleur(new ListeTaches($pdo));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controleur->traiter();
} else {
    $controleur->afficher();
}
```

Puis ouvrir `TacheControleur::afficher()` et suivre : contrôle de session,
`$this->listeTaches->toutes()`, variables de présentation, puis `require` de la
vue. Ouvrir aussi `AdministrationControleur::afficher()` pour montrer que le
test du rôle précède la requête SQL. Tester une connexion, une action sur une
tâche et l'accès HTTP 403 d'un utilisateur ordinaire à l'administration.
