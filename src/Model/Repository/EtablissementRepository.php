<?php

declare(strict_types=1);

namespace App\Model\Repository;

use App\Model\Entity\Etablissements;
use PDO;

class EtablissementRepository extends BaseRepository
{
    public static function findAll(): array
    {
        $stmt = self::getDb()->query("SELECT * FROM etablissements ORDER BY id ASC");
        $results = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $results[] = self::hydrate($row);
        }

        return $results;
    }

    public static function findById(int $id): ?Etablissements
    {
        $stmt = self::getDb()->prepare("SELECT * FROM etablissements WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::hydrate($row) : null;
    }

    public static function findByNom(string $nom): ?Etablissements
    {
        $stmt = self::getDb()->prepare("SELECT * FROM etablissements WHERE nom = :nom");
        $stmt->execute(['nom' => $nom]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::hydrate($row) : null;
    }

    public static function create(Etablissements $etablissement): ?int
    {
        $stmt = self::getDb()->prepare("INSERT INTO etablissements (nom) VALUES (:nom) RETURNING id");
        $stmt->execute(['nom' => $etablissement->getNom()]);
        $id = $stmt->fetchColumn();

        if ($id !== false) {
            $etablissement->setId((int)$id);
            return (int)$id;
        }

        return null;
    }

    public static function update(Etablissements $etablissement): bool
    {
        if ($etablissement->getId() === null) {
            return false;
        }

        $stmt = self::getDb()->prepare("UPDATE etablissements SET nom = :nom WHERE id = :id");
        return $stmt->execute([
            'nom' => $etablissement->getNom(),
            'id'  => $etablissement->getId()
        ]);
    }

    public static function delete(int $id): bool
    {
        $stmt = self::getDb()->prepare("DELETE FROM etablissements WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public static function hydrate(array $row): Etablissements
    {
        return new Etablissements(
            id: isset($row['id']) ? (int)$row['id'] : null,
            nom: $row['nom'] ?? null
        );
    }
}
