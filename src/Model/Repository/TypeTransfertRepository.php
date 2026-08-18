<?php

declare(strict_types=1);

namespace App\Model\Repository;

use App\Model\Entity\TypeTransferts;
use PDO;

class TypeTransfertRepository extends BaseRepository
{
    public static function findAll(): array
    {
        $stmt = self::getDb()->query("SELECT * FROM type_transferts ORDER BY id ASC");
        $results = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $results[] = self::hydrate($row);
        }

        return $results;
    }

    public static function findById(int $id): ?TypeTransferts
    {
        $stmt = self::getDb()->prepare("SELECT * FROM type_transferts WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::hydrate($row) : null;
    }

    public static function findByNom(string $nom): ?TypeTransferts
    {
        $stmt = self::getDb()->prepare("SELECT * FROM type_transferts WHERE nom = :nom");
        $stmt->execute(['nom' => $nom]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::hydrate($row) : null;
    }

    public static function create(TypeTransferts $type): ?int
    {
        $stmt = self::getDb()->prepare("INSERT INTO type_transferts (nom) VALUES (:nom) RETURNING id");
        $stmt->execute(['nom' => $type->getNom()]);
        $id = $stmt->fetchColumn();

        if ($id !== false) {
            $type->setId((int)$id);
            return (int)$id;
        }

        return null;
    }

    public static function delete(int $id): bool
    {
        $stmt = self::getDb()->prepare("DELETE FROM type_transferts WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public static function hydrate(array $row): TypeTransferts
    {
        return new TypeTransferts(
            id: isset($row['id']) ? (int)$row['id'] : null,
            nom: $row['nom'] ?? null
        );
    }
}
