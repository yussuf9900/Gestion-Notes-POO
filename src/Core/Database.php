<?php

namespace App\Core;

class Database
{
    private static ?\PDO $instance = null;

    private function __construct() {}

    public static function getInstance(): \PDO | null
    {
        if (self::$instance === null) {
            $host = 'localhost';
            $port = '5433';
            $dbname =  'gestion_note_v2';
            $user =  'ichigo';
            $pass = 'password';

            try {
                $dsn = "pgsql:host={$host};port={$port};dbname={$dbname}";
                $pdo = new \PDO($dsn, $user, $pass ?: null, [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_OBJ,
                ]);
                self::$instance = $pdo;
            } catch (\PDOException $e) {
                return null;
                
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
