<?php

namespace App\Controleurs;

use App\Modeles\ListeProjets;

/**
 * Traite les demandes liées aux projets privés.
 */
class ProjetControleur
{
    public function __construct(private ListeProjets $listeProjets)
    {
    }

    /**
     * Prépare la liste des projets et, si besoin, le formulaire de modification.
     */
    public function afficher(): void
    {
        $this->verifierConnexion();

        $uid = (int) $_SESSION['utilisateur_id'];
        $projetEdition = null;

        if (array_key_exists('id', $_GET)) {
            $id = $this->identifiantProjet($_GET['id']);
            $projetEdition = $this->listeProjets->trouver($id, $uid);

            if ($projetEdition === false) {
                $this->repondreProjetIntrouvable();
            }
        }

        $this->afficherVue($uid, $projetEdition, '', '', '', $this->messageDepuisUrl());
    }

    /**
     * Valide puis crée, modifie ou supprime un projet du compte connecté.
     */
    public function traiter(): void
    {
        $this->verifierConnexion();

        if (!jetonCsrfValide($_POST['csrf'] ?? null)) {
            http_response_code(403);
            exit('Jeton CSRF invalide.');
        }

        $action = $_POST['action'] ?? null;

        if (!is_string($action)) {
            $this->repondreErreur422('L’action demandée est invalide.');
        }

        $uid = (int) $_SESSION['utilisateur_id'];

        if ($action === 'ajouter') {
            [$nom, $description] = $this->validerProjet();
            $this->listeProjets->ajouter($uid, $nom, $description);
            header('Location: index.php?page=projets&message=ajoute', true, 303);
            exit;
        }

        if ($action === 'modifier') {
            $id = $this->identifiantProjet($_POST['id'] ?? null);
            $projet = $this->listeProjets->trouver($id, $uid);

            if ($projet === false) {
                $this->repondreProjetIntrouvable();
            }

            [$nom, $description] = $this->validerProjet();
            $this->listeProjets->modifier($id, $uid, $nom, $description);
            header('Location: index.php?page=projets&message=modifie', true, 303);
            exit;
        }

        if ($action === 'supprimer') {
            $id = $this->identifiantProjet($_POST['id'] ?? null);
            $projet = $this->listeProjets->trouver($id, $uid);

            if ($projet === false) {
                $this->repondreProjetIntrouvable();
            }

            $this->listeProjets->supprimer($id, $uid);
            header('Location: index.php?page=projets&message=supprime', true, 303);
            exit;
        }

        $this->repondreErreur422('L’action demandée est invalide.');
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function validerProjet(): array
    {
        $nomBrut = $_POST['nom'] ?? null;
        $descriptionBrute = $_POST['description'] ?? null;

        if (!is_string($nomBrut) || !is_string($descriptionBrute)) {
            $this->repondreErreur422('Les données du formulaire sont invalides.');
        }

        if (
            !mb_check_encoding($nomBrut, 'UTF-8')
            || !mb_check_encoding($descriptionBrute, 'UTF-8')
        ) {
            $this->repondreErreur422('Les données doivent être encodées en UTF-8.');
        }

        $nom = mb_trim($nomBrut, null, 'UTF-8');

        if ($nom === '' || mb_strlen($nom, 'UTF-8') > 120) {
            $this->repondreErreur422('Le nom doit contenir entre 1 et 120 caractères.');
        }

        if (mb_strlen($descriptionBrute, 'UTF-8') > 500) {
            $this->repondreErreur422('La description ne doit pas dépasser 500 caractères.');
        }

        return [$nom, $descriptionBrute];
    }

    /**
     * @param mixed $idRecu
     */
    private function identifiantProjet(mixed $idRecu): int
    {
        if (!is_string($idRecu)) {
            $this->repondreProjetIntrouvable();
        }

        $id = filter_var(
            $idRecu,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => 4294967295]]
        );

        if ($id === false) {
            $this->repondreProjetIntrouvable();
        }

        return $id;
    }

    /**
     * @param array{id: int, nom: string, description: string}|null $projetEdition
     */
    private function afficherVue(
        int $uid,
        ?array $projetEdition,
        string $nom,
        string $description,
        string $erreur,
        string $message
    ): void {
        $projets = $this->listeProjets->tous($uid);
        $emailConnecte = (string) $_SESSION['email'];
        $estAdministrateur = ($_SESSION['role'] ?? '') === 'admin';
        $csrf = jetonCsrf();

        require __DIR__ . '/../../vues/projets.php';
    }

    private function messageDepuisUrl(): string
    {
        $message = $_GET['message'] ?? '';

        return match ($message) {
            'ajoute' => 'Le projet a été ajouté.',
            'modifie' => 'Le projet a été modifié.',
            'supprime' => 'Le projet a été supprimé.',
            default => '',
        };
    }

    private function repondreErreur422(string $erreur): never
    {
        http_response_code(422);
        $this->afficherVue((int) $_SESSION['utilisateur_id'], null, '', '', $erreur, '');
        exit;
    }

    private function repondreProjetIntrouvable(): never
    {
        http_response_code(404);
        exit('Projet introuvable.');
    }

    private function verifierConnexion(): void
    {
        if (!isset($_SESSION['utilisateur_id'])) {
            header('Location: index.php?page=connexion');
            exit;
        }
    }
}
