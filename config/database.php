<?php

declare(strict_types=1);

/**
 * Classe Database — Pattern Singleton PDO (Workshop 1 : Sessions & Sécurité PHP)
 * Point unique d'accès à la base de données MySQL/MariaDB.
 */
final class Database
{
    private static ?PDO $pdo = null;

    private function __construct()
    {
    }

    public static function getConnexion(): PDO
    {
        if (self::$pdo === null) {
            $host = getenv('DB_HOST') ?: 'localhost';
            $port = getenv('DB_PORT') ?: '3306';
            $dbname = getenv('DB_NAME') ?: 'rendezvouya_db';
            $user = getenv('DB_USER') ?: 'root';
            $pass = getenv('DB_PASS') !== false ? (string) getenv('DB_PASS') : '';

            $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";

            try {
                self::$pdo = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                error_log('Erreur de connexion PDO : ' . $e->getMessage());
                http_response_code(500);
                exit('Erreur de connexion à la base de données. Vérifiez que MySQL est démarré et que database.sql est importé.');
            }
        }

        return self::$pdo;
    }
}
