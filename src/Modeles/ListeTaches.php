<?php

namespace App\Modeles;

use PDO;

/**
 * Accède uniquement aux tâches des projets autorisés.
 */
class ListeTaches
{
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * Retourne les tâches du projet appartenant à l'utilisateur indiqué.
     *
     * @return array<int, array{id: int, titre: string, statut: string}>
     */
    public function pourProjet(int $id, int $uid): array
    {
        $requete = $this->pdo->prepare(
            'SELECT t.id, t.titre, t.statut
             FROM taches AS t
             JOIN projets AS p ON p.id = t.projet_id
             WHERE p.id = :id AND p.utilisateur_id = :uid
             ORDER BY t.id'
        );
        $requete->execute(['id' => $id, 'uid' => $uid]);

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @return array{id: int}|false
     */
    public function trouverDansProjet(int $idTache, int $idProjet, int $uid): array|false
    {
        $requete = $this->pdo->prepare(
            'SELECT t.id
             FROM taches AS t
             JOIN projets AS p ON p.id = t.projet_id
             WHERE t.id = :id_tache
               AND t.projet_id = :id_projet
               AND p.utilisateur_id = :uid'
        );
        $requete->execute([
            'id_tache' => $idTache,
            'id_projet' => $idProjet,
            'uid' => $uid,
        ]);

        return $requete->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Ajoute une tâche au seul projet du propriétaire indiqué.
     */
    public function ajouter(int $idProjet, int $uid, string $titre): void
    {
        $requete = $this->pdo->prepare(
            "INSERT INTO taches (titre, projet_id, statut)
             SELECT :titre, p.id, 'a_faire'
             FROM projets AS p
             WHERE p.id = :id_projet AND p.utilisateur_id = :uid"
        );
        $requete->execute([
            'titre' => $titre,
            'id_projet' => $idProjet,
            'uid' => $uid,
        ]);
    }

    /**
     * Met à jour le statut sans pouvoir sortir du projet autorisé.
     */
    public function modifierStatut(int $idTache, int $idProjet, int $uid, string $statut): void
    {
        $requete = $this->pdo->prepare(
            'UPDATE taches AS t
             JOIN projets AS p ON p.id = t.projet_id
             SET t.statut = :statut
             WHERE t.id = :id_tache
               AND t.projet_id = :id_projet
               AND p.utilisateur_id = :uid'
        );
        $requete->execute([
            'statut' => $statut,
            'id_tache' => $idTache,
            'id_projet' => $idProjet,
            'uid' => $uid,
        ]);
    }

    /**
     * Supprime une tâche du seul projet et propriétaire indiqués.
     */
    public function supprimer(int $idTache, int $idProjet, int $uid): void
    {
        $requete = $this->pdo->prepare(
            'DELETE t
             FROM taches AS t
             JOIN projets AS p ON p.id = t.projet_id
             WHERE t.id = :id_tache
               AND t.projet_id = :id_projet
               AND p.utilisateur_id = :uid'
        );
        $requete->execute([
            'id_tache' => $idTache,
            'id_projet' => $idProjet,
            'uid' => $uid,
        ]);
    }
}
