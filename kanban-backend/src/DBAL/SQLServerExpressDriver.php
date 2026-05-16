<?php

namespace App\DBAL;

use Doctrine\DBAL\Driver\AbstractSQLServerDriver;
use Doctrine\DBAL\Driver\PDO\Connection as PDOConnection;

/**
 * Driver Doctrine pour SQL Server Express avec authentification Windows.
 *
 * POURQUOI ce fichier ?
 * Doctrine construit son DSN standard en utilisant le format host,port
 * ce qui peut causer des erreurs de connexion avec SQL Server Express.
 * Ce driver force le format "Server=localhost\SQLEXPRESS" via PDO directement,
 * ce qui fonctionne avec l'authentification Windows (Trusted_Connection).
 *
 * Utilisé dans doctrine.yaml via : driver_class: App\DBAL\SQLServerExpressDriver
 */
class SQLServerExpressDriver extends AbstractSQLServerDriver
{
    /**
     * Crée une connexion PDO vers SQL Server Express.
     * Utilise le format DSN qui fonctionne avec l'authentification Windows.
     *
     * @param array $params Paramètres Doctrine : host, instancename, dbname
     * @return PDOConnection
     */
    public function connect(array $params): PDOConnection
    {
        $host         = $params['host'] ?? 'localhost';
        $instanceName = $params['instancename'] ?? 'SQLEXPRESS';
        $database     = $params['dbname'] ?? '';

        // Format DSN validé sur cet environnement (par test_db.php)
        // sqlsrv:Server=localhost\SQLEXPRESS;Database=kanban_db;TrustServerCertificate=1
        $dsn = "sqlsrv:Server={$host}\\{$instanceName};Database={$database};TrustServerCertificate=1;MultipleActiveResultSets=1";

        try {
            $pdo = new \PDO($dsn, null, null, [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            ]);
            return new PDOConnection($pdo);
        } catch (\PDOException $e) {
            throw new \RuntimeException(
                "Impossible de se connecter à SQL Server Express ($host\\$instanceName/$database). " .
                "Erreur : " . $e->getMessage(),
                0,
                $e
            );
        }
    }

    /**
     * Retourne le nom du driver (pour les logs Doctrine).
     */
    public function getName(): string
    {
        return 'pdo_sqlsrv_express';
    }
}
