<?php

namespace App\Controleurs;

use App\Modeles\ListeTaches;

/**
 * Traite les demandes liées à la liste de tâches.
 */
class TacheControleur
{
    public function __construct(private ListeTaches $listeTaches)
    {
    }

    /**
     * Vérifie l'accès puis affiche la liste des tâches.
     */
    public function afficher(
        string $titre = '',
        string $erreur = '',
        string $message = ''
    ): void {
        $this->verifierConnexion();

        if (isset($_GET['message']) && $_GET['message'] === 'ajoutee') {
            $message = 'La tâche a été ajoutée.';
        }

        if (isset($_GET['message']) && $_GET['message'] === 'terminee') {
            $message = 'La tâche a été terminée.';
        }

        if (isset($_GET['message']) && $_GET['message'] === 'supprimee') {
            $message = 'La tâche a été supprimée.';
        }

        // Ces données sont préparées avant la vue, qui ne lit pas la session.
        $taches = $this->listeTaches->toutes();
        $emailConnecte = (string) $_SESSION['email'];
        $estAdministrateur = ($_SESSION['role'] ?? '') === 'admin';

        require __DIR__ . '/../../vues/taches.php';
    }

    /**
     * Valide puis exécute une action envoyée par le formulaire de tâches.
     */
    public function traiter(): void
    {
        $this->verifierConnexion();

        $action = $_POST['action'] ?? '';
        $titre = '';
        $erreur = '';
        $message = '';

        if ($action === 'ajouter') {
            $brut = $_POST['titre'] ?? '';
            $titre = is_string($brut) && mb_check_encoding($brut, 'UTF-8')
                ? mb_trim($brut, null, 'UTF-8')
                : '';

            if ($titre === '' || mb_strlen($titre, 'UTF-8') > 120) {
                http_response_code(422);
                $erreur = 'Le titre doit contenir entre 1 et 120 caractères.';
            } else {
                $this->listeTaches->ajouter($titre);
                header('Location: index.php?page=taches&message=ajoutee', true, 303);
                exit;
            }
        } elseif (
            !isset($_POST['id'])
            || !is_string($_POST['id'])
            || !ctype_digit($_POST['id'])
            || (int) $_POST['id'] < 1
        ) {
            $message = 'L’identifiant de la tâche est invalide.';
        } elseif ($action === 'terminer') {
            $this->listeTaches->terminer((int) $_POST['id']);
            header('Location: index.php?page=taches&message=terminee', true, 303);
            exit;
        } elseif ($action === 'supprimer') {
            $this->listeTaches->supprimer((int) $_POST['id']);
            header('Location: index.php?page=taches&message=supprimee', true, 303);
            exit;
        } else {
            $message = 'L’action demandée est invalide.';
        }

        $this->afficher($titre, $erreur, $message);
    }

    /**
     * Interrompt la demande avant toute action si aucun utilisateur n'est connecté.
     */
    private function verifierConnexion(): void
    {
        if (!isset($_SESSION['utilisateur_id'])) {
            header('Location: index.php?page=connexion');
            exit;
        }
    }
}
