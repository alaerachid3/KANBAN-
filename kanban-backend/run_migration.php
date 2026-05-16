<?php
$dsn = 'sqlsrv:Server=localhost\SQLEXPRESS;Database=kanban_db;TrustServerCertificate=1;MultipleActiveResultSets=1';
try {
    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $sqls = [
        "ALTER TABLE tache ADD label NVARCHAR(255) NULL",
        "ALTER TABLE tache ADD date_limite DATETIME2 NULL",
        "ALTER TABLE tache ADD sous_taches NVARCHAR(MAX) NULL",
        "CREATE TABLE activity_log (
            id INT IDENTITY(1,1) PRIMARY KEY,
            project_id INT NOT NULL,
            utilisateur_id INT NULL,
            action NVARCHAR(50) NOT NULL,
            details NVARCHAR(MAX) NOT NULL,
            date_creation DATETIME2 NOT NULL,
            CONSTRAINT FK_ACTIVITY_PROJECT FOREIGN KEY (project_id) REFERENCES project(id) ON DELETE CASCADE,
            CONSTRAINT FK_ACTIVITY_USER FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE SET NULL
        )"
    ];
    
    foreach ($sqls as $sql) {
        try {
            $pdo->exec($sql);
            echo "Success: $sql\n";
        } catch (PDOException $e) {
            echo "Error or already exists: " . $e->getMessage() . "\n";
        }
    }
} catch (Exception $e) {
    echo "Connection error: " . $e->getMessage() . "\n";
}
