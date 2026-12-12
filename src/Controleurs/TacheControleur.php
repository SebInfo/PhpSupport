<?php

namespace App\Controleurs;

use App\Modeles\ListeProjets;
use App\Modeles\ListeTaches;

/**
 * Traite les tâches du seul projet demandé et autorisé.
 */
class TacheControleur
{
    /** @var array<string, array{libelle: string, classe: string}> */
    private const STATUTS = [
        'a_faire' => ['libelle' => 'À faire', 'classe' => 'statut-a_faire'],
        'en_cours' => ['libelle' => 'En cours', 'classe' => 'statut-en_cours'],
        'terminee' => ['libelle' => 'Terminée', 'classe' => 'statut-terminee'],
    ];

    public function __construct(
        private ListeTaches $listeTaches,
        private ListeProjets $listeProjets
    ) {
    }

    /**
     * Vérifie explicitement le propriétaire avant de charger les tâches.
     */
    public function afficher(): void
    {
        $this->verifierConnexion();
        [$uid, $idProjet, $projet] = $this->contexteProjetDepuisGet();
        $taches = $this->listeTaches->pourProjet($idProjet, $uid);

        $this->afficherVue($projet, $taches, '', '', $this->messageDepuisUrl());
    }

    /**
     * Ajoute, supprime ou modifie une tâche dans le projet indiqué par l'URL.
     */
    public function traiter(): void
    {
        $this->verifierConnexion();

        if (!jetonCsrfValide($_POST['csrf'] ?? null)) {
            http_response_code(403);
            exit('Jeton CSRF invalide.');
        }

        [$uid, $idProjet, $projet] = $this->contexteProjetDepuisPost();
        $action = $_POST['action'] ?? null;

        if (!is_string($action)) {
            $this->repondreErreur422($projet, 'L’action demandée est invalide.');
        }

        if (!in_array($action, ['ajouter', 'modifier_statut', 'supprimer'], true)) {
            $this->repondreErreur422($projet, 'L’action demandée est invalide.');
        }

        if ($action === 'ajouter') {
            $titre = $this->validerTitre($projet);
            $this->listeTaches->ajouter($idProjet, $uid, $titre);
            $this->redirigerVersProjet($idProjet, 'ajoutee');
        }

        $idTache = $this->identifiant($_POST['id'] ?? null);
        $tache = $this->listeTaches->trouverDansProjet($idTache, $idProjet, $uid);

        if ($tache === false) {
            $this->repondreTacheIntrouvable();
        }

        if ($action === 'modifier_statut') {
            $statut = $_POST['statut'] ?? null;

            if (!is_string($statut) || !array_key_exists($statut, self::STATUTS)) {
                $this->repondreErreur422($projet, 'Le statut demandé est invalide.');
            }

            $this->listeTaches->modifierStatut($idTache, $idProjet, $uid, $statut);
            $this->redirigerVersProjet($idProjet, 'statut_modifie');
        }

        if ($action === 'supprimer') {
            $this->listeTaches->supprimer($idTache, $idProjet, $uid);
            $this->redirigerVersProjet($idProjet, 'supprimee');
        }

        $this->repondreErreur422($projet, 'L’action demandée est invalide.');
    }

    /**
     * @return array{0: int, 1: int, 2: array{id: int, nom: string, description: string}}
     */
    private function contexteProjetDepuisGet(): array
    {
        return $this->contexteProjet($this->identifiant($_GET['projet_id'] ?? null));
    }

    /**
     * Vérifie que l'identifiant caché et celui de l'URL désignent le même projet.
     *
     * @return array{0: int, 1: int, 2: array{id: int, nom: string, description: string}}
     */
    private function contexteProjetDepuisPost(): array
    {
        $idUrl = $this->identifiant($_GET['projet_id'] ?? null);
        $idFormulaire = $this->identifiant($_POST['projet_id'] ?? null);

        if ($idUrl !== $idFormulaire) {
            $this->repondreProjetIntrouvable();
        }

        return $this->contexteProjet($idUrl);
    }

    /**
     * @return array{0: int, 1: int, 2: array{id: int, nom: string, description: string}}
     */
    private function contexteProjet(int $idProjet): array
    {
        $uid = (int) $_SESSION['utilisateur_id'];
        $projet = $this->listeProjets->trouver($idProjet, $uid);

        if ($projet === false) {
            $this->repondreProjetIntrouvable();
        }

        return [$uid, $idProjet, $projet];
    }

    private function validerTitre(array $projet): string
    {
        $titreBrut = $_POST['titre'] ?? null;

        if (!is_string($titreBrut) || !mb_check_encoding($titreBrut, 'UTF-8')) {
            $this->repondreErreur422($projet, 'Les données du formulaire sont invalides.');
        }

        $titre = mb_trim($titreBrut, null, 'UTF-8');

        if ($titre === '' || mb_strlen($titre, 'UTF-8') > 120) {
            $this->repondreErreur422($projet, 'Le titre doit contenir entre 1 et 120 caractères.');
        }

        return $titre;
    }

    /** @param mixed $idRecu */
    private function identifiant(mixed $idRecu): int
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
     * @param array{id: int, nom: string, description: string} $projet
     * @param array<int, array{id: int, titre: string, statut: string}> $taches
     */
    private function afficherVue(
        array $projet,
        array $taches,
        string $titre,
        string $erreur,
        string $message
    ): void {
        $emailConnecte = (string) $_SESSION['email'];
        $estAdministrateur = ($_SESSION['role'] ?? '') === 'admin';
        $statuts = self::STATUTS;
        $csrf = jetonCsrf();

        require __DIR__ . '/../../vues/taches.php';
    }

    /** @param array{id: int, nom: string, description: string} $projet */
    private function repondreErreur422(array $projet, string $erreur): never
    {
        http_response_code(422);
        $uid = (int) $_SESSION['utilisateur_id'];
        $taches = $this->listeTaches->pourProjet((int) $projet['id'], $uid);
        $this->afficherVue($projet, $taches, '', $erreur, '');
        exit;
    }

    private function messageDepuisUrl(): string
    {
        return match ($_GET['message'] ?? '') {
            'ajoutee' => 'La tâche a été ajoutée.',
            'statut_modifie' => 'Le statut de la tâche a été modifié.',
            'supprimee' => 'La tâche a été supprimée.',
            default => '',
        };
    }

    private function redirigerVersProjet(int $idProjet, string $message): never
    {
        header(
            'Location: index.php?page=taches&projet_id=' . $idProjet . '&message=' . $message,
            true,
            303
        );
        exit;
    }

    private function repondreProjetIntrouvable(): never
    {
        http_response_code(404);
        exit('Projet introuvable.');
    }

    private function repondreTacheIntrouvable(): never
    {
        http_response_code(404);
        exit('Tâche introuvable.');
    }

    private function verifierConnexion(): void
    {
        if (!isset($_SESSION['utilisateur_id'])) {
            header('Location: index.php?page=connexion');
            exit;
        }
    }
}
