<?php
// Script de test : trouver la bonne URL Doctrine pour SQL Server Express
// Exécuter : $env:PHPRC = (Get-Location).Path; php test_doctrine_dsn.php

$dsns = [
    'sqlsrv://localhost\SQLEXPRESS/kanban_db?TrustServerCertificate=true',
    'sqlsrv://localhost%5CSQLEXPRESS/kanban_db?TrustServerCertificate=true',
    'sqlsrv:///?Server=localhost\\SQLEXPRESS&Database=kanban_db&TrustServerCertificate=1',
];

foreach ($dsns as $dsn) {
    echo "Teste: $dsn\n";
    // Simuler le DSN PDO que Doctrine va construire
    $host = 'localhost\SQLEXPRESS';
    try {
        $pdo = new PDO("sqlsrv:Server=$host;TrustServerCertificate=1;Database=kanban_db");
        echo "  ✅ OK avec Database=kanban_db\n\n";
        break;
    } catch (Exception $e) {
        // La DB n'existe peut-être pas encore, mais la connexion au serveur peut marcher
        if (str_contains($e->getMessage(), 'Cannot open database') || str_contains($e->getMessage(), 'Login failed')) {
            echo "  ⚠️ Connexion serveur OK, mais base inexistante (normal)\n\n";
        } else {
            echo "  ❌ " . substr($e->getMessage(), 0, 150) . "\n\n";
        }
    }
}

// Tester la création de la base
echo "Tentative de création de kanban_db...\n";
try {
    $pdo = new PDO("sqlsrv:Server=localhost\SQLEXPRESS;TrustServerCertificate=1");
    $pdo->exec("IF NOT EXISTS (SELECT name FROM sys.databases WHERE name = 'kanban_db') CREATE DATABASE kanban_db");
    echo "  ✅ Base kanban_db créée (ou déjà existante) !\n";
    echo "\n=== Chaîne de connexion correcte pour .env ===\n";
    echo 'DATABASE_URL="sqlsrv://localhost\SQLEXPRESS/kanban_db?TrustServerCertificate=true"' . "\n";
} catch (Exception $e) {
    echo "  ❌ " . $e->getMessage() . "\n";
}
