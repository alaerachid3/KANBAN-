<?php
$dsn1 = 'sqlsrv:Server=.\SQLEXPRESS;Database=kanban_db;TrustServerCertificate=1;MultipleActiveResultSets=1';

echo "Testing .\\SQLEXPRESS...\n";
$s = microtime(true);
try {
    $pdo = new PDO($dsn1);
    echo ".\\SQLEXPRESS took " . (microtime(true) - $s) . " seconds\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
