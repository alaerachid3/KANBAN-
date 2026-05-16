<?php
// Test de connexion PDO directe à kanban_db
$pdo = new PDO('sqlsrv:Server=localhost\SQLEXPRESS;Database=kanban_db;TrustServerCertificate=1');
echo "✅ Connexion PDO directe OK\n";
$stmt = $pdo->query('SELECT name FROM sys.tables');
$tables = $stmt->fetchAll();
echo "Tables existantes: " . count($tables) . "\n";
foreach ($tables as $t) echo "  - " . $t['name'] . "\n";
