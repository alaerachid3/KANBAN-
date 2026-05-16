<?php
$dsn = 'sqlsrv:Server=localhost\SQLEXPRESS;Database=kanban_db;TrustServerCertificate=1;MultipleActiveResultSets=1';
try {
    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = "ALTER TABLE tache ADD note_avancement NVARCHAR(MAX) NULL";
    $pdo->exec($sql);
    echo "Success: Colonne note_avancement ajoutée.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
