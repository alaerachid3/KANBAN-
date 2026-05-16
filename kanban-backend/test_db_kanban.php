<?php
$dsn = 'sqlsrv:Server=localhost\SQLEXPRESS;Database=kanban_db;TrustServerCertificate=1;MultipleActiveResultSets=1';
echo "Connecting to $dsn...\n";
try {
    $pdo = new PDO($dsn);
    echo "Connected successfully!\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
