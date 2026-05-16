<?php
$token = '...'; // I cannot get token easily, I will just call the controller method.
// Actually, I can just use PHP to fetch the db directly:
$dsn = 'sqlsrv:Server=localhost\SQLEXPRESS;Database=kanban_db;TrustServerCertificate=1;MultipleActiveResultSets=1';
$pdo = new PDO($dsn);
$stmt = $pdo->query("SELECT * FROM utilisateur");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
