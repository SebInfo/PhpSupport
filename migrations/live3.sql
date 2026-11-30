CREATE TABLE utilisateurs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'utilisateur',
    CHECK (role IN ('utilisateur', 'admin'))
) CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
