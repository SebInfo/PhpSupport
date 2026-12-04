<?php

namespace App\Controleurs;

use App\Modeles\Utilisateur;

/**
 * Affiche les comptes aux seuls administrateurs.
 */
class AdministrationControleur
{
    public function __construct(private Utilisateur $gestionUtilisateurs)
    {
    }

    /**
     * Contrôle le rôle avant de charger les données administratives et la vue.
     */
    public function afficher(): void
    {
        if (!isset($_SESSION['utilisateur_id'])) {
            header('Location: index.php?page=connexion');
            exit;
        }

        if (($_SESSION['role'] ?? '') !== 'admin') {
            http_response_code(403);
            exit('Accès interdit.');
        }

        // Le modèle ne sélectionne jamais les empreintes des mots de passe ici.
        $utilisateurs = $this->gestionUtilisateurs->tousPourAdministration();

        require __DIR__ . '/../../vues/administration.php';
    }
}
