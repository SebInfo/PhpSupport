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

## Étape 4 — Routage et contrôleur frontal

`public/index.php` est maintenant le seul point d'entrée PHP public. Il joue
deux rôles visibles dans le même fichier : le contrôleur frontal initialise les
dépendances communes ; le `switch` fait le routage en choisissant explicitement
un contrôleur et une méthode. La valeur de `page` ne sert jamais à construire un
nom de fichier, de classe ou de méthode.

Extrait à projeter :

```php
case 'taches':
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $tacheControleur->afficher();
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $tacheControleur->traiter();
        exit;
    }

    repondreMethodeNonAutorisee(['GET', 'POST']);
```

Les routes sont les suivantes :

| URL | Méthodes | Action |
| --- | --- | --- |
| `index.php` | GET, POST | Liste des tâches par défaut et actions du formulaire |
| `index.php?page=taches` | GET, POST | Affichage et actions sur les tâches |
| `index.php?page=connexion` | GET, POST | Formulaire et traitement de connexion |
| `index.php?page=inscription` | GET, POST | Formulaire et création de compte |
| `index.php?page=administration` | GET | Administration réservée au rôle admin |
| `index.php?page=deconnexion` | POST | Déconnexion |

Une route inconnue, ou une valeur `page` qui n'est pas une chaîne, répond 404.
Une méthode interdite répond 405 et indique les méthodes acceptées dans l'en-tête
`Allow`. Les anciens scripts `connexion.php`, `inscription.php`,
`administration.php` et `deconnexion.php` ont été retirés : leurs anciennes URLs
répondent donc désormais 404. Le frontal vérifie aussi le chemin demandé car le
serveur de développement PHP peut autrement diriger une URL absente vers
`index.php`. Tous les liens, redirections et formulaires visent les routes
ci-dessus.

Arborescence finale utile :

```text
config/
  connexion-bdd.php
  fonctions.php
  session.php
public/
  index.php
  validation.js
src/
  Controleurs/
  Modeles/
vues/
  taches.php
  connexion.php
  inscription.php
  administration.php
```

## Vérifications réalisées

Après chaque étape : syntaxe PHP des fichiers concernés, autoload PSR-4,
`composer check-platform-reqs`, contrôle des diffs et connexion PDO MySQL locale.
Les tests HTTP locaux ont couvert l'inscription invalide, valide et en doublon,
la vérification de l'empreinte, la connexion invalide et valide, la régénération
de l'identifiant de session, le CRUD des tâches, les réponses 403 utilisateur
et 200 admin, la déconnexion POST (303), son refus en GET (405 avec `Allow`),
l'accès refusé après déconnexion, les routes inconnues (404) et les méthodes
incorrectes (405). Des comptes et tâches temporaires ont été supprimés après les
tests.

Les protections conservées sont les requêtes PDO préparées, les validations côté
serveur, l'échappement HTML, le hachage et la vérification des mots de passe,
les attributs de session, la régénération après connexion, le contrôle du rôle
côté serveur et la déconnexion POST. Comme au Live 3, il n'y a pas de protection
CSRF, de limitation des tentatives, de confirmation par email ou de récupération
de mot de passe : ce projet reste un support pédagogique et non une application
de production.

## Démonstration finale

1. Dans VS Code, ouvrir `public/index.php`, puis suivre la route `taches` vers
   `TacheControleur`, `ListeTaches` et `vues/taches.php`.
2. Dans le navigateur, ouvrir `index.php?page=connexion`, puis se connecter et
   ajouter une tâche pour observer la redirection 303.
3. Ouvrir `index.php?page=inconnue` pour montrer le 404, puis demander
   `index.php?page=deconnexion` en GET pour montrer le 405 et `Allow: POST`.
4. Avec un utilisateur simple, ouvrir la route `administration` pour montrer le
   403 ; reconnecter un compte admin pour montrer la même route autorisée.
