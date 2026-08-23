<?php

declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Entity\Matiere;

class MatiereClasseRepository
{
    public static function getMatieresByClasseId(int $classeId): array
    {
        return MatiereRepository::getByClasseId($classeId);
    }

    public static function addMatiereToClasse(int $classeId, int $matiereId): void
    {
        $sql = "INSERT INTO matiere_classes (id_classe, id_matiere)
                VALUES (:classeId, :matiereId)
                ON CONFLICT (id_classe, id_matiere) DO NOTHING";
        Database::executeUpdate($sql, ['classeId' => $classeId, 'matiereId' => $matiereId]);
    }
}
