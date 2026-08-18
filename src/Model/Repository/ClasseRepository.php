<?php

declare(strict_types=1);

namespace App\Model\Repository;

use App\Model\Entity\Classes;
use App\Model\Entity\Etablissements;
use PDO;

class ClasseRepository extends BaseRepository
{
    public static function findAll(): array
    {
        $sql = "SELECT c.*, e.nom AS etablissement_nom 
                FROM classes c
                LEFT JOIN etablissements e ON c.etablissement_id = e.id
                ORDER BY c.id ASC";

        $stmt = self::getDb()->query($sql);
        $results = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $results[] = self::hydrate($row);
        }

        return $results;
    }

    public static function findById(int $id): ?Classes
    {
        $sql = "SELECT c.*, e.nom AS etablissement_nom 
                FROM classes c
                LEFT JOIN etablissements e ON c.etablissement_id = e.id
                WHERE c.id = :id";

        $stmt = self::getDb()->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::hydrate($row) : null;
    }

    public static function findByEtablissement(int $etablissementId): array
    {
        $sql = "SELECT c.*, e.nom AS etablissement_nom 
                FROM classes c
                LEFT JOIN etablissements e ON c.etablissement_id = e.id
                WHERE c.etablissement_id = :etablissement_id
                ORDER BY c.nom ASC";

        $stmt = self::getDb()->prepare($sql);
        $stmt->execute(['etablissement_id' => $etablissementId]);
        $results = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $results[] = self::hydrate($row);
        }

        return $results;
    }

    public static function create(Classes $classe): ?int
    {
        $stmt = self::getDb()->prepare("
            INSERT INTO classes (nom, niveau, etablissement_id) 
            VALUES (:nom, :niveau, :etablissement_id) 
            RETURNING id
        ");

        $stmt->execute([
            'nom'              => $classe->getNom(),
            'niveau'           => $classe->getNiveau(),
            'etablissement_id' => $classe->getEtablissement()?->getId()
        ]);

        $id = $stmt->fetchColumn();

        if ($id !== false) {
            $classe->setId((int)$id);
            return (int)$id;
        }

        return null;
    }

    public static function update(Classes $classe): bool
    {
        if ($classe->getId() === null) {
            return false;
        }

        $stmt = self::getDb()->prepare("
            UPDATE classes 
            SET nom = :nom, niveau = :niveau, etablissement_id = :etablissement_id 
            WHERE id = :id
        ");

        return $stmt->execute([
            'nom'              => $classe->getNom(),
            'niveau'           => $classe->getNiveau(),
            'etablissement_id' => $classe->getEtablissement()?->getId(),
            'id'               => $classe->getId()
        ]);
    }

    public static function delete(int $id): bool
    {
        $stmt = self::getDb()->prepare("DELETE FROM classes WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public static function hydrate(array $row): Classes
    {
        $etablissement = null;
        if (!empty($row['etablissement_id'])) {
            $etablissement = new Etablissements(
                id: (int)$row['etablissement_id'],
                nom: $row['etablissement_nom'] ?? null
            );
        }

        return new Classes(
            id: isset($row['id']) ? (int)$row['id'] : null,
            nom: $row['nom'] ?? null,
            niveau: $row['niveau'] ?? null,
            etablissement: $etablissement
        );
    }
}
