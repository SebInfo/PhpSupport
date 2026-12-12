# Live 5 — Recette

La recette doit être exécutée avec une base de test, jamais avec des données de
cours réelles. Le 12 décembre 2026, MySQL local sur `127.0.0.1:8889` refusait
la connexion ; les cas HTTP et SQL ci-dessous sont donc marqués **non exécuté**
et ne constituent pas des résultats validés.

| Cas | Préconditions | Action | Résultat attendu | Résultat réellement observé |
| --- | --- | --- | --- | --- |
| Création, renommage et liste privée | Comptes A et B, base finale | A crée puis renomme un projet | A seul voit le nouveau nom | Non exécuté : MySQL indisponible |
| Description vide et 500 caractères | A connecté | Créer deux projets valides | Les deux créations sont acceptées | Non exécuté : MySQL indisponible |
| Nom vide, 121 caractères, description 501 caractères | A connecté | Envoyer chaque formulaire | 422, aucune écriture | Non exécuté : MySQL indisponible |
| Paramètres non scalaires | A connecté | Envoyer `nom[]`, `description[]` ou `titre[]` | 422, aucune réinjection brute | Non exécuté : MySQL indisponible |
| Ajout de tâche | Projet A ouvert | Ajouter un titre valide | Tâche `a_faire` persistée | Non exécuté : MySQL indisponible |
| Trois statuts et persistance | Tâche A | Choisir chaque statut dans les deux sens | Libellé, couleur et valeur sélectionnée concordent | Non exécuté : MySQL indisponible |
| Titre vide ou trop long, statut inconnu | Projet A ouvert | Envoyer les valeurs invalides | 422, aucune écriture | Non exécuté : MySQL indisponible |
| Suppression de tâche | Projet A avec tâche | Supprimer une tâche | Seule cette tâche disparaît | Non exécuté : MySQL indisponible |
| Annulation suppression projet | Projet A avec tâche | Annuler la confirmation navigateur | Aucun POST, aucune suppression | Non exécuté : navigateur/DB indisponibles |
| Cascade d'un projet vide et non vide | Deux projets de A, une ancienne tâche NULL | Supprimer chacun | Tâches du projet supprimées seulement ; autre projet et NULL intacts | Non exécuté : MySQL indisponible |
| Isolation inter-comptes | Projet/tâche de A, compte B | B demande, modifie ou supprime les identifiants de A | 404, aucune cascade | Non exécuté : MySQL indisponible |
| Tâche d'un autre projet | Deux projets de A | Utiliser l'id d'une tâche de P1 dans P2 | 404, aucune écriture | Non exécuté : MySQL indisponible |
| CSRF absent ou invalide | A connecté | POST sans jeton puis avec jeton faux | 403, aucune écriture | Helper testé en CLI : rejet d'un jeton faux et d'un tableau ; parcours HTTP non exécuté |
| XSS | A connecté | Créer texte HTML/JS dans nom, description et titre | Texte échappé à l'affichage | Non exécuté : MySQL/HTTP indisponibles |
| Routes et méthodes | Serveur PHP démarré | URL inconnue, GET sur déconnexion, POST sur administration | 404 ; 405 avec `Allow` | Non exécuté : serveur HTTP non lancé, DB indisponible |
| Non connecté et historique | Navigateur sans session | Demander projets/tâches ; inscription, connexion, admin, déconnexion | Redirection ; parcours historiques conservés | Non exécuté : MySQL/HTTP indisponibles |

## Contrôles exécutés hors intégration

- `php -l` a été exécuté sur les fichiers PHP concernés à chaque jalon, sans
  erreur de syntaxe ;
- `composer check-platform-reqs` a réussi avec PHP 8.4.27, `ext-pdo` et
  `ext-iconv` ;
- les helpers CSRF ont été exécutés en CLI : jeton hexadécimal de 64 caractères,
  jeton faux et tableau refusés ;
- `git diff --check` a été exécuté avant les commits.

Après démarrage de MySQL, reprendre la table de haut en bas avec deux comptes
temporaires et supprimer les données de recette à la fin.
