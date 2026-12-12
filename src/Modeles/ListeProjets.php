<?php

namespace App\Modeles;

use PDO;

/**
 * Accède aux projets privés des utilisateurs.
 */
class ListeProjets
{
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * Retourne les projets appartenant à un utilisateur.
     *
     * @return array<int, array{id: int, nom: string, description: string}>
     */
    public function tous(int $uid): array
    {
        $requete = $this->pdo->prepare(
            'SELECT id, nom, description
             FROM projets
             WHERE utilisateur_id = :uid
             ORDER BY id'
        );
        $requete->execute(['uid' => $uid]);

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Cherche le projet seulement s'il appartient à l'utilisateur indiqué.
     *
     * @return array{id: int, nom: string, description: string}|false
     */
    public function trouver(int $id, int $uid): array|false
    {
        $requete = $this->pdo->prepare(
            'SELECT id, nom, description
             FROM projets
             WHERE id = :id AND utilisateur_id = :uid'
        );
        $requete->execute(['id' => $id, 'uid' => $uid]);

        return $requete->fetch(PDO::FETCH_ASSOC);
    }

    /** Ajoute un projet au compte issu de la session. */
    public function ajouter(int $uid, string $nom, string $description): void
    {
        $requete = $this->pdo->prepare(
            'INSERT INTO projets (utilisateur_id, nom, description)
             VALUES (:uid, :nom, :description)'
        );
        $requete->execute([
            'uid' => $uid,
            'nom' => $nom,
            'description' => $description,
        ]);
    }

    /** Modifie un projet en filtrant l'identifiant et son propriétaire. */
    public function modifier(int $id, int $uid, string $nom, string $description): void
    {
        $requete = $this->pdo->prepare(
            'UPDATE projets
             SET nom = :nom, description = :description
             WHERE id = :id AND utilisateur_id = :uid'
        );
        $requete->execute([
            'id' => $id,
            'uid' => $uid,
            'nom' => $nom,
            'description' => $description,
        ]);
    }

    /** Supprime le projet : MySQL supprimera ses tâches par cascade au jalon 3. */
    public function supprimer(int $id, int $uid): void
    {
        $requete = $this->pdo->prepare(
            'DELETE FROM projets WHERE id = :id AND utilisateur_id = :uid'
        );
        $requete->execute(['id' => $id, 'uid' => $uid]);
    }
}
