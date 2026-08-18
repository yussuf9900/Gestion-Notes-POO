<?php

declare(strict_types=1);

namespace App\Model\Repository;

use App\Model\Entity\StatutEleves;
use PDO;

class StatutEleveRepository extends BaseRepository
{
    public static function findAll(): array
    {
        $stmt = self::getDb()->query("SELECT * FROM statut_eleves ORDER BY id ASC");
        $results = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $results[] = self::hydrate($row);
        }

        return $results;
    }

    public static function findById(int $id): ?StatutEleves
    {
        $stmt = self::getDb()->prepare("SELECT * FROM statut_eleves WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::hydrate($row) : null;
    }

    public static function findByNom(string $nom): ?StatutEleves
    {
        $stmt = self::getDb()->prepare("SELECT * FROM statut_eleves WHERE nom = :nom");
        $stmt->execute(['nom' => $nom]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::hydrate($row) : null;
    }

    public static function create(StatutEleves $statut): ?int
    {
        $stmt = self::getDb()->prepare("INSERT INTO statut_eleves (nom) VALUES (:nom) RETURNING id");
        $stmt->execute(['nom' => $statut->getNom()]);
        $id = $stmt->fetchColumn();

        if ($id !== false) {
            $statut->setId((int)$id);
            return (int)$id;
        }

        return null;
    }

    public static function delete(int $id): bool
    {
        $stmt = self::getDb()->prepare("DELETE FROM statut_eleves WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public static function hydrate(array $row): StatutEleves
    {
        return new StatutEleves(
            id: isset($row['id']) ? (int)$row['id'] : null,
            nom: $row['nom'] ?? null
        );
    }
}
