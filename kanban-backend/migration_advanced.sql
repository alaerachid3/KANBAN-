-- Migration pour les fonctionnalités avancées
-- Ajout des champs dans la table tache
ALTER TABLE tache ADD label NVARCHAR(255) NULL;
ALTER TABLE tache ADD date_limite DATETIME2 NULL;
ALTER TABLE tache ADD sous_taches NVARCHAR(MAX) NULL;

-- Création de la table activity_log
CREATE TABLE activity_log (
    id INT IDENTITY(1,1) PRIMARY KEY,
    project_id INT NOT NULL,
    utilisateur_id INT NULL,
    action NVARCHAR(50) NOT NULL,
    details NVARCHAR(MAX) NOT NULL,
    date_creation DATETIME2 NOT NULL,
    CONSTRAINT FK_ACTIVITY_PROJECT FOREIGN KEY (project_id) REFERENCES project(id) ON DELETE CASCADE,
    CONSTRAINT FK_ACTIVITY_USER FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE SET NULL
);
