# Live 5 — Cahier des charges : projets et tâches

## Besoin

Après sa connexion, chaque utilisateur consulte uniquement ses projets. Un
projet possède un nom obligatoire de 1 à 120 caractères UTF-8 et une
description facultative de 0 à 500 caractères. Il pourra ensuite contenir zéro
à plusieurs tâches.

Un projet est privé : l'administrateur ne reçoit aucune exception. Le futur
écran des tâches permettra d'ajouter, supprimer et faire évoluer les tâches
d'un projet entre les statuts `a_faire`, `en_cours` et `terminee`. Aucune
fonction de partage, d'archivage, d'échéance ou de statut de projet ne fait
partie du Live 5.

## Critères d'acceptation

- un utilisateur connecté peut créer, lister, modifier et supprimer ses seuls
  projets ;
- un projet absent ou appartenant à un autre compte répondra 404 ;
- les formulaires de projets et de tâches seront protégés par un jeton CSRF ;
- une suppression de projet demandera une confirmation explicite puis supprimera
  ses tâches par la contrainte MySQL `ON DELETE CASCADE` ;
- les tâches historiques resteront avec `projet_id` à `NULL` et ne seront jamais
  affichées ni réattribuées automatiquement ;
- les statuts des tâches seront visibles par un libellé et une couleur, sans
  dépendre seulement de cette couleur.

## Modèle relationnel visé

```text
utilisateurs (1) ----< projets (0..n) ----< taches (0..n)
                         utilisateur_id          projet_id nullable
```

À cette première étape, seule la table `projets` est ajoutée. La table
`taches` conserve temporairement sa colonne historique `terminee`. L'étape 3
ajoutera `projet_id`, le statut et la clé étrangère qui supprimera les tâches
d'un projet supprimé.

## Impact MVC

Le modèle `ListeProjets` portera les requêtes PDO préparées. Le
`ProjetControleur` vérifiera la session, les entrées et le propriétaire avant
de préparer les variables des vues. Les vues afficheront seulement ces
variables : elles ne liront ni la session ni la base de données. Le routeur
frontal conservera un `switch` explicite.

## Stratégie de migration

1. Sauvegarder la base et essayer chaque migration sur une base de test.
2. Appliquer `live5-01-projets.sql` une seule fois sur une base Live 4.
3. Au jalon 3, sauvegarder à nouveau et appliquer
   `live5-02-taches.sql` une seule fois, avec le code du jalon 3.

Ces migrations ne sont pas idempotentes. Git versionne les scripts et le code,
mais ne restaure pas les données MySQL. Pour changer de jalon dans l'historique,
il faut employer une base de démonstration compatible ou restaurer une
sauvegarde adaptée.
