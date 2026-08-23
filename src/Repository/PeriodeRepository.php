<?php

declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Entity\Periode;

class PeriodeRepository
{
    public static function getAll(): array
    {
        $sql = "SELECT id, id AS periode_id, nom, nom AS nomperiode FROM periodes ORDER BY id ASC";
        $rows = Database::executeQuery($sql, [], false);
        if (!is_array($rows)) {
            return [];
        }
        return array_map(fn($row) => Periode::toEntity($row), $rows);
    }

    public static function getById(int $id): ?Periode
    {
        $sql = "SELECT id, id AS periode_id, nom, nom AS nomperiode FROM periodes WHERE id = :id LIMIT 1";
        $row = Database::executeQuery($sql, ['id' => $id], true);
        return $row ? Periode::toEntity($row) : null;
    }
}
