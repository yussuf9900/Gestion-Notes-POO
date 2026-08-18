<?php

namespace App\Core;

class Database
{
    private static ?\PDO $instance = null;

    private function __construct() {}

    public static function getInstance(): \PDO
    {
        if (self::$instance === null) {
            $host = getenv('DB_HOST') ?: 'localhost';
            $port = getenv('DB_PORT') ?: '5433';
            $dbname = getenv('DB_NAME') ?: 'gestion_note_v2';
            $user = getenv('DB_USER') ?: 'ichigo';
            $pass = getenv('DB_PASS') ?: '';

            // Tentative 1: via host/port
            try {
                $dsn = "pgsql:host={$host};port={$port};dbname={$dbname}";
                $pdo = new \PDO($dsn, $user, $pass ?: null, [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_OBJ,
                ]);
                self::$instance = $pdo;
            } catch (\PDOException $e) {
                // Tentative 2: via socket UNIX (courant sous Linux/PostgreSQL sans mot de passe)
                try {
                    $dsnSocket = "pgsql:host=/var/run/postgresql;port={$port};dbname={$dbname}";
                    $pdo = new \PDO($dsnSocket, $user, null, [
                        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_OBJ,
                    ]);
                    self::$instance = $pdo;
                } catch (\PDOException $e2) {
                    error_log("Connexion PostgreSQL échouée : " . $e->getMessage() . " | " . $e2->getMessage());
                    throw new \RuntimeException(
                        "Erreur de connexion à la base de données PostgreSQL [{$dbname}] sur le port [{$port}] : " . $e->getMessage(),
                        (int)$e->getCode(),
                        $e
                    );
                }
            }
        }

        return self::$instance;
    }

    public static function query(string $sql, bool $single = true): mixed
    {
        $pdo = self::getInstance();
        $query = $pdo->query($sql);
        return $single ? $query->fetch(\PDO::FETCH_OBJ) : $query->fetchAll(\PDO::FETCH_OBJ);
    }

    private static function prepare(string $sql, array $datas = []): \PDOStatement
    {
        $pdo = self::getInstance();
        $statement = $pdo->prepare($sql);
        $statement->execute($datas);
        return $statement;
    }

    public static function executeQuery(string $sql, array $datas = [], bool $single = true): mixed
    {
        $statement = self::prepare($sql, $datas);
        return $single ? $statement->fetch(\PDO::FETCH_OBJ) : $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public static function executeUpdate(string $sql, array $datas = []): int|string
    {
        $statement = self::prepare($sql, $datas);
        $pdo = self::getInstance();
        return (str_starts_with(strtoupper(trim($sql)), 'INSERT'))
            ? $pdo->lastInsertId()
            : $statement->rowCount();
    }

    public static function getAllData(string $tableName): array
    {
        $sql = "SELECT * FROM {$tableName}";
        return self::query($sql, false);
    }
}
