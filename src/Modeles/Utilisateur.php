<?php

namespace App\Modeles;

use PDO;

/**
 * Gère l'enregistrement et la recherche des comptes utilisateurs.
 */
class Utilisateur
{
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * Recherche un utilisateur à partir de son adresse email.
     *
     * @param string $email Adresse email recherchée.
     * @return array|null Les données de l'utilisateur ou null si aucun compte n'existe.
     */
    public function rechercherParEmail(string $email): ?array
    {
        $requete = $this->pdo->prepare(
            'SELECT id, email, mot_de_passe, role
             FROM utilisateurs
             WHERE email = :email'
        );
        $requete->execute(['email' => $email]);

        $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

        if ($utilisateur === false) {
            return null;
        }

        return $utilisateur;
    }

    /**
     * Enregistre un nouveau compte avec le rôle utilisateur.
     *
     * @param string $email Adresse email du compte.
     * @param string $empreinte Empreinte du mot de passe.
     */
    public function ajouter(string $email, string $empreinte): void
    {
        $requete = $this->pdo->prepare(
            "INSERT INTO utilisateurs (email, mot_de_passe, role)
             VALUES (:email, :mot_de_passe, 'utilisateur')"
        );
        $requete->execute([
            'email' => $email,
            'mot_de_passe' => $empreinte,
        ]);
    }

    /**
     * Retourne les informations utiles pour l'administration des comptes.
     *
     * L'empreinte du mot de passe est volontairement absente du résultat.
     *
     * @return array<int, array{id: int, email: string, role: string}>
     */
    public function tousPourAdministration(): array
    {
        $requete = $this->pdo->query(
            'SELECT id, email, role FROM utilisateurs ORDER BY email'
        );

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }
}
