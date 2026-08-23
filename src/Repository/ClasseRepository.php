<?php

declare(strict_types=1);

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
            $classes = array_map(
                fn($row) => Classe::toEntity($row), 
                $rows
            );
        }
        return $classes;
    }

    public static function getActiveClasses(): array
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
                WHERE LOWER(c.nom) NOT LIKE '%non affect%'
                ORDER BY c.id ASC";

        $rows = Database::executeQuery($sql, [], false);

        $classes = [];
        if (is_array($rows)) {
            $classes = array_map(
                fn($row) => Classe::toEntity($row), 
                $rows
            );
        }
        return $classes;
    }

    public static function getById(int $id): ?Classe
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
                WHERE c.id = :id
                LIMIT 1";

        $row = Database::executeQuery($sql, ['id' => $id], true);
        return $row ? Classe::toEntity($row) : null;
    }

    public static function getByEtablissement(int $idEtablissement): array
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
                WHERE c.id_etablissement = :idEtablissement
                ORDER BY c.id ASC";

        $rows = Database::executeQuery($sql, ['idEtablissement' => $idEtablissement], false);

        $classes = [];
        if (is_array($rows)) {
            $classes = array_map(
                fn($row) => Classe::toEntity($row), 
                $rows
            );
        }
        return $classes;
    }

    public static function getByEtablissementActive(int $idEtablissement): array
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
                WHERE c.id_etablissement = :idEtablissement
                  AND LOWER(c.nom) NOT LIKE '%non affect%'
                ORDER BY c.id ASC";

        $rows = Database::executeQuery($sql, ['idEtablissement' => $idEtablissement], false);

        $classes = [];
        if (is_array($rows)) {
            $classes = array_map(
                fn($row) => Classe::toEntity($row), 
                $rows
            );
        }
        return $classes;
    }

    public static function getNiveauxDistincts(): array
    {
        $sql = "SELECT DISTINCT c.niveau
                FROM classes c
                WHERE c.niveau IS NOT NULL AND c.niveau != ''
                ORDER BY c.niveau ASC";

        $rows = Database::executeQuery($sql, [], false);
        $niveaux = [];
        if (is_array($rows)) {
            foreach ($rows as $r) {
                if (!empty($r->niveau)) {
                    $niveaux[] = (string)$r->niveau;
                }
            }
        }
        return $niveaux;
    }
}
