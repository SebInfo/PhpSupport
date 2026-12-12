# Live 5 — Projets privés et tâches

## Objectif

Le Live 5 transforme la liste de tâches globale du Live 4 en projets privés.
Après connexion, un utilisateur gère uniquement ses projets et les tâches de
chacun d'eux. Le support reste volontairement simple : PHP, PDO, MySQL,
Composer et un routeur frontal, sans framework.

## Prérequis

- PHP 8.4.1 ou supérieur, avec `pdo_mysql` et `mbstring` ;
- MySQL 8.4 LTS ;
- Composer ;
- un fichier local `config/database.php`, construit à partir de
  `config/database.php.example` et non versionné.

Installer les dépendances puis démarrer le serveur de développement :

```bash
composer install
php -S localhost:8001 -t public
```

L'application est alors disponible sur <http://localhost:8001/>.

## Installation neuve au jalon final

Sur une base vide, exécuter `schema.sql` une seule fois. Il crée, dans cet
ordre, `utilisateurs`, `projets` puis `taches`, avec les clés étrangères et les
contraintes du jalon final.

Ne pas exécuter `schema.sql` sur une base Live 4 existante : il crée des tables
et ne constitue pas une migration.

## Mise à niveau depuis Live 4

1. Sauvegarder la base Live 4 et travailler d'abord sur une copie de test.
2. Appliquer une fois `migrations/live5-01-projets.sql`.
3. Déployer le code du jalon 3 ou 4, puis appliquer une fois
   `migrations/live5-02-taches.sql`.

La seconde migration ajoute `projet_id` et `statut`, convertit les anciennes
tâches terminées puis retire `terminee`. Les anciennes tâches ont
`projet_id NULL` : elles sont conservées dans MySQL, mais restent hors des
routes privées et ne sont jamais attribuées automatiquement.

Les migrations ne sont pas idempotentes et Git ne restaure pas MySQL. Utiliser
des sauvegardes ou des bases de démonstration distinctes pour revisiter les
commits : les commits 1 et 2 demandent l'ancien champ `terminee`, tandis que les
commits 3 et 4 demandent le schéma final.

## Routes

| Route | Méthodes | Rôle |
| --- | --- | --- |
| `index.php` ou `index.php?page=projets` | GET, POST | Liste et CRUD des projets privés |
| `index.php?page=taches&projet_id=…` | GET, POST | Tâches du seul projet autorisé |
| `index.php?page=connexion` | GET, POST | Connexion puis redirection vers les projets |
| `index.php?page=inscription` | GET, POST | Inscription historique |
| `index.php?page=administration` | GET | Administration réservée au rôle admin |
| `index.php?page=deconnexion` | POST | Déconnexion |

Une route inconnue répond 404. Une méthode interdite répond 405 avec son
en-tête `Allow`. Une personne non connectée est redirigée vers la connexion.

## Règles métier et protections

- le nom d'un projet contient 1 à 120 caractères UTF-8 après `mb_trim` ; sa
  description peut être vide et ne dépasse pas 500 caractères ;
- une tâche contient un titre de 1 à 120 caractères UTF-8 et commence à
  `a_faire` ; les statuts possibles sont `a_faire`, `en_cours` et `terminee` ;
- les requêtes de projets et tâches sont filtrées avec l'identifiant de session,
  jamais avec un utilisateur envoyé par le navigateur ;
- les mutations de projets et de tâches exigent un jeton CSRF de session ;
- la suppression d'un projet est confirmée dans l'interface puis exécutée par
  `DELETE FROM projets ...`. La FK MySQL supprime ses tâches en cascade ; le PHP
  ne les supprime pas une par une ;
- les vues n'exécutent pas de SQL et n'accèdent pas directement à la session.

Les formulaires historiques d'inscription, connexion et déconnexion n'ont pas
été modifiés pour recevoir CSRF : cette protection concerne les nouvelles
mutations des projets et tâches. Ce support pédagogique n'est pas une
application prête pour la production : il n'ajoute ni récupération de mot de
passe, ni confirmation d'email, ni limitation des tentatives.

## Parcours de démonstration

1. Créer deux comptes, A et B, puis se connecter avec A.
2. Créer « Projet A », le modifier, puis l'ouvrir.
3. Ajouter une tâche et choisir successivement « À faire », « En cours » et
   « Terminée » ; constater le libellé et la couleur.
4. Avec B, demander l'URL d'un projet ou d'une tâche de A : la réponse est 404.
5. Créer un projet avec tâche, annuler une première fois la confirmation de
   suppression, puis confirmer une seconde fois et vérifier la cascade MySQL.
6. Revenir à la liste de projets, puis tester l'administration avec un compte
   admin : ce rôle ne donne aucun accès aux projets privés d'autrui.

## Relire les jalons Git

Les quatre commits Live 5 sont prévus pour être consultés dans l'ordre. Pour
voir un jalon sans le modifier :

```bash
git switch --detach <SHA>
# Consulter avec la base de démonstration compatible, sans commiter ici.
git switch live5-projets
```

Ne jamais commiter sur la tête détachée. Cette branche est locale tant qu'aucune
publication n'est demandée. Après accord explicite et avec un remote nommé
`origin`, la commande est :

```bash
git push -u origin live5-projets
```

Dans le dépôt fourni, le remote existant se nomme `SupportStudiPHP` ; la commande
équivalente serait donc `git push -u SupportStudiPHP live5-projets` après accord.
