CREATE TABLE utilisateurs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'utilisateur',
    CHECK (role IN ('utilisateur', 'admin'))
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE taches (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(120) NOT NULL,
    terminee TINYINT(1) NOT NULL DEFAULT 0
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE projets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT UNSIGNED NOT NULL,
    nom VARCHAR(120) NOT NULL,
    description VARCHAR(500) NOT NULL DEFAULT '',
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
