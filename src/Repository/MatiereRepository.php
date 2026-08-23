<?php

declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Entity\Matiere;

class MatiereRepository
{
    public static function getAll(): array
    {
        $sql = "SELECT id, id AS matiere_id, nom, nom AS nommatiere FROM matieres ORDER BY id ASC";
        $rows = Database::executeQuery($sql, [], false);
        if (!is_array($rows)) {
            return [];
        }
        return array_map(fn($row) => Matiere::toEntity($row), $rows);
    }

    public static function getById(int $id): ?Matiere
    {
        $sql = "SELECT id, id AS matiere_id, nom, nom AS nommatiere FROM matieres WHERE id = :id LIMIT 1";
        $row = Database::executeQuery($sql, ['id' => $id], true);
        return $row ? Matiere::toEntity($row) : null;
    }

    public static function getByClasseId(int $classeId): array
    {
        $sql = "SELECT m.id, m.id AS matiere_id, m.nom, m.nom AS nommatiere
                FROM matieres m
                INNER JOIN matiere_classes mc ON mc.id_matiere = m.id
                WHERE mc.id_classe = :classeId
                ORDER BY m.id ASC";

        $rows = Database::executeQuery($sql, ['classeId' => $classeId], false);
        if (!is_array($rows) || empty($rows)) {
            return self::getAll();
        }

        return array_map(fn($row) => Matiere::toEntity($row), $rows);
    }

    public static function countAll(): int
    {
        $sql = "SELECT COUNT(id) AS total FROM matieres";
        $row = Database::executeQuery($sql, [], true);
        return $row ? (int)$row->total : 0;
    }
}
