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
