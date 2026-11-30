# Live 3 — Authentification, sessions et contrôle des droits d'accès

## Objectifs pédagogiques

Ce troisième live ajoute une authentification simple à l'application de tâches
développée lors des deux premiers lives. Il présente successivement :

1. l'inscription et le hachage des mots de passe ;
2. la connexion et les sessions PHP ;
3. les profils utilisateur et admin ;
4. la déconnexion et le durcissement des sessions.

Le code est prévu pour une démonstration locale d'une heure. Il ne constitue pas
une application prête pour la production.

## Prérequis et installation

- PHP 8.4 avec les extensions `pdo_mysql` et `mbstring` ;
- MySQL 8.4 LTS ;
- Composer.

Installer les dépendances, puis créer `config/database.php` à partir de
`config/database.php.example` et adapter la connexion MySQL :

```bash
composer install
```

Pour une nouvelle base, exécuter `schema.sql`. Pour une base créée aux lives
précédents, exécuter `migrations/live3.sql` : ce script ajoute seulement la table
`utilisateurs` et conserve les tâches existantes.

Lancer ensuite le serveur depuis la racine :

```bash
php -S localhost:8001 -t public
```

## Étape 1 — Inscription et hachage des mots de passe

Fichiers créés ou modifiés :

- `src/Utilisateur.php` : recherche et ajout d'un compte avec PDO ;
- `public/inscription.php` : formulaire et validation côté serveur ;
- `schema.sql` et `migrations/live3.sql` : table `utilisateurs` ;
- ce fichier de préparation du live.

Ouvrir `http://localhost:8001/inscription.php` et créer un compte. Tester aussi
une adresse email invalide, deux mots de passe différents et une adresse déjà
utilisée. Dans MySQL, constater que la colonne `mot_de_passe` contient une
empreinte et jamais le mot de passe en clair.

Les fonctions importantes sont `filter_var()`, `password_hash()` et les requêtes
préparées PDO. Le rôle est fixé à `utilisateur` par la requête SQL : il ne provient
jamais du formulaire.

```php
$empreinte = password_hash(
    $motDePasse,
    PASSWORD_DEFAULT
);
```

## Tests de l'étape 1

Les vérifications effectuées sont : syntaxe PHP, migration MySQL locale,
inscription valide (redirection HTTP 303), email invalide (HTTP 422), email déjà
utilisé (HTTP 422) et contrôle de l'empreinte avec `password_verify()`.

## Étape 2 — Connexion et sessions PHP

Fichiers créés ou modifiés :

- `config/session.php` : configuration centralisée et démarrage de session ;
- `public/connexion.php` : formulaire et vérification avec `password_verify()` ;
- `public/index.php` : accès réservé à un utilisateur connecté.

Les données mémorisées dans la session sont l'identifiant, l'adresse email et le
rôle de l'utilisateur. Ni le mot de passe, ni son empreinte n'y sont conservés.
Après une connexion réussie, `session_regenerate_id(true)` renouvelle
l'identifiant de session afin de limiter les risques de fixation de session.

Dans le navigateur, essayer d'abord `http://localhost:8001/index.php` sans être
connecté : la page redirige vers la connexion. Tester un mot de passe erroné, puis
se connecter et actualiser la page. Les outils de développement du navigateur
permettent alors d'observer le cookie de session.

```php
if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: connexion.php');
    exit;
}
```

## Étape 3 — Profils et contrôle des droits d'accès

Fichiers créés ou modifiés :

- `src/Utilisateur.php` : liste dédiée à l'administration, sans empreinte ;
- `public/administration.php` : page réservée aux administrateurs ;
- `public/index.php` : lien d'administration affiché seulement à un admin.

L'authentification vérifie l'identité d'une personne. L'autorisation vérifie ce
qu'elle peut faire. Le lien est masqué pour un utilisateur simple, mais ce n'est
pas une protection : `administration.php` contrôle toujours la session et le rôle
côté serveur. Un utilisateur simple qui saisit directement l'URL reçoit HTTP 403.

Pour transformer un compte déjà créé en administrateur lors de la démonstration,
exécuter dans MySQL :

```sql
UPDATE utilisateurs
SET role = 'admin'
WHERE email = 'admin@example.com';
```

Il faut ensuite se déconnecter et se reconnecter, car le rôle est enregistré dans
la session au moment de la connexion. Aucun compte administrateur ni mot de passe
prédéfini n'est fourni par le projet.

## Étape 4 — Déconnexion et sécurisation des sessions

Fichiers créés ou modifiés :

- `public/deconnexion.php` : déconnexion déclenchée uniquement par POST ;
- `public/index.php` : formulaire de déconnexion ;
- `config/session.php` : commentaires de finalisation sur les attributs du cookie.

La déconnexion vide d'abord les données PHP de la session, supprime ensuite le
cookie dans le navigateur, puis détruit les données conservées côté serveur. Ces
trois actions sont complémentaires. Une requête GET vers `deconnexion.php` reçoit
HTTP 405 ; le formulaire POST redirige vers la connexion.

La configuration de session utilise `session.use_strict_mode`,
`session.use_only_cookies`, `HttpOnly`, `SameSite=Lax` et une régénération de
l'identifiant après la connexion. L'attribut `Secure` est activé uniquement quand
la connexion directe utilise HTTPS, ce qui permet le serveur local HTTP. En
production, l'application doit impérativement être déployée en HTTPS.

```php
// Renouvelle l'identifiant pour limiter la fixation de session.
session_regenerate_id(true);
```

Dans le navigateur, observer les attributs du cookie, se déconnecter puis essayer
d'accéder à nouveau aux tâches. Conserver provisoirement l'ancien cookie dans les
outils de développement permet de montrer qu'il ne donne plus accès à la session.

## Résultats des tests

Les tests HTTP locaux réalisés couvrent : inscription valide, email invalide,
email déjà utilisé, connexion invalide, connexion valide, redirection anonyme
vers la connexion, accès aux tâches authentifié, administration refusée à un
utilisateur et administration autorisée à un admin après nouvelle connexion. La
déconnexion en GET est refusée (HTTP 405), la déconnexion POST redirige (HTTP 303)
et la réutilisation de l'ancien identifiant est redirigée vers la connexion.

Les tests ont été effectués avec PHP 8.4.27, PDO MySQL et mbstring ; Composer
valide les exigences de plateforme des dépendances existantes. Le CRUD des tâches
a aussi été vérifié après connexion : ajout, passage à terminée et suppression
renvoient chacun une redirection HTTP 303.

## Limites pédagogiques

La protection CSRF, la limitation des tentatives de connexion, la confirmation
par email et la réinitialisation de mot de passe ne font pas partie de cet atelier.
`SameSite=Lax`, étudié à l'étape 4, ne remplace pas une protection CSRF complète.
