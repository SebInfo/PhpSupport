ALTER TABLE taches
    ADD projet_id INT UNSIGNED NULL,
    ADD statut VARCHAR(20) NOT NULL DEFAULT 'a_faire',
    ADD FOREIGN KEY (projet_id) REFERENCES projets(id)
        ON DELETE CASCADE,
    ADD CHECK (statut IN ('a_faire', 'en_cours', 'terminee'));

UPDATE taches SET statut = 'terminee' WHERE terminee = 1;

ALTER TABLE taches DROP COLUMN terminee;
