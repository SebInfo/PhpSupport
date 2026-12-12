<?php

/**
 * Échappe un texte avant de l'insérer dans le HTML.
 */
function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Retourne le jeton CSRF de la session, en le créant lors de la première demande.
 */
function jetonCsrf(): string
{
    if (!isset($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

/**
 * Vérifie le jeton envoyé avant une action qui modifie des données.
 *
 * @param mixed $jetonRecu Valeur transmise par le formulaire.
 */
function jetonCsrfValide(mixed $jetonRecu): bool
{
    return is_string($jetonRecu) && hash_equals(jetonCsrf(), $jetonRecu);
}
