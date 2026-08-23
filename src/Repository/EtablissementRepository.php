<?php

declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Entity\Etablissement;

class EtablissementRepository
{
    
    public static function getAll(): array
    {
        $sql = "SELECT id, nom FROM etablissements ORDER BY id ASC";
        $rows = Database::executeQuery($sql, [], false);

        $etablissements = [];
        if (is_array($rows)) {
            $etablissements = array_map(
                fn($row) => Etablissement::toEntity($row),
                $rows
            );
        }
        return $etablissements;
    }

    public static function getById(int $id): ?Etablissement
    {
        $sql = "SELECT id, nom FROM etablissements WHERE id = :id LIMIT 1";
        $row = Database::executeQuery($sql, ['id' => $id], true);
        return $row ? Etablissement::toEntity($row) : null;
    }
}
