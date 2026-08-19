<?php

namespace App\Repository;

use App\Core\Database;
use App\Entity\Classe;

class ClasseRepository
{
    public static function getAll(): array
    {
        $sql = "SELECT 
                    c.id AS classe_id,
                    c.id AS id,
                    c.nom AS classe,
                    c.nom AS nomclasse,
                    c.niveau AS niveauclasse,
                    c.niveau,
                    et.id AS etablissement_id,
                    et.nom AS nometablissement
                FROM classes c
                LEFT JOIN etablissements et ON et.id = c.id_etablissement
                ORDER BY c.id ASC";

        $rows = Database::executeQuery($sql, [], false);

        $classes = [];
        if (is_array($rows)) {
            foreach ($rows as $row) {
                $classes[] = Classe::toEntity($row);
            }
        }
        return $classes;
    }
}
