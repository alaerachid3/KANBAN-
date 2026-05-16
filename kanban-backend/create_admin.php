<?php
$dsn = 'sqlsrv:Server=localhost\SQLEXPRESS;Database=kanban_db;TrustServerCertificate=1;MultipleActiveResultSets=1';
try {
    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Hash password 'admin123' using bcrypt (cost 13 like Symfony default)
    $hash = password_hash('admin123', PASSWORD_BCRYPT);

    $sql = "INSERT INTO utilisateur (nom, email, mot_de_passe, roles) VALUES ('Super Admin', 'admin@kanban.local', :hash, '[\"ROLE_ADMIN\"]')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['hash' => $hash]);

    echo "Success: Admin account created (admin@kanban.local / admin123)\n";
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'unique') !== false || strpos($e->getMessage(), 'Violation of UNIQUE KEY') !== false) {
        echo "Admin account already exists. Updating role to ROLE_ADMIN.\n";
        $sql = "UPDATE utilisateur SET roles = '[\"ROLE_ADMIN\"]' WHERE email = 'admin@kanban.local'";
        $pdo->exec($sql);
        echo "Updated to ROLE_ADMIN.\n";
    } else {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
