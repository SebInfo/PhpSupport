<?php

namespace App\Modeles;

use PDO;

/**
 * Accède aux tâches enregistrées dans la base de données.
 */
class ListeTaches
{
    public function __construct(private PDO $pdo)
    {
    }

    public function toutes(): array
    {
        $requete = $this->pdo->query(
            'SELECT id, titre, terminee FROM taches ORDER BY id'
        );

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ajouter(string $titre): void
    {
        $requete = $this->pdo->prepare(
            'INSERT INTO taches (titre, terminee) VALUES (:titre, 0)'
        );

        // execute() associe directement la valeur à :titre.
        // Forme plus détaillée, équivalente :
        // $requete->bindValue(':titre', $titre, PDO::PARAM_STR);
        // $requete->execute();
        $requete->execute(['titre' => $titre]);
    }

    public function terminer(int $id): void
    {
        $requete = $this->pdo->prepare(
            'UPDATE taches SET terminee = 1 WHERE id = :id'
        );

        // Ici, bindValue() permettrait de préciser que l'identifiant est un entier :
        // $requete->bindValue(':id', $id, PDO::PARAM_INT);
        // $requete->execute();
        $requete->execute(['id' => $id]);
    }

    public function supprimer(int $id): void
    {
        $requete = $this->pdo->prepare(
            'DELETE FROM taches WHERE id = :id'
        );

        // Même possibilité pour la suppression :
        // $requete->bindValue(':id', $id, PDO::PARAM_INT);
        // $requete->execute();
        $requete->execute(['id' => $id]);
    }
}
