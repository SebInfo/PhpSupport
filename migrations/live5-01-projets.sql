CREATE TABLE projets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT UNSIGNED NOT NULL,
    nom VARCHAR(120) NOT NULL,
    description VARCHAR(500) NOT NULL DEFAULT '',
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
