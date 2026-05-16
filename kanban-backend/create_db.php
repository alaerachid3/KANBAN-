<?php
$dsn = 'sqlsrv:Server=localhost\SQLEXPRESS;TrustServerCertificate=1';
try {
    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("SELECT name FROM sys.databases WHERE name = 'kanban_db'");
    if ($stmt->fetch()) {
        echo "Database kanban_db already exists.\n";
    } else {
        echo "Creating database kanban_db...\n";
        $pdo->exec("CREATE DATABASE kanban_db");
        echo "Database kanban_db created successfully!\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
