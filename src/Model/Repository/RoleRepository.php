<?php

declare(strict_types=1);

namespace App\Model\Repository;

use App\Model\Entity\Roles;
use PDO;

class RoleRepository extends BaseRepository
{
    public static function findAll(): array
    {
        $stmt = self::getDb()->query("SELECT * FROM roles ORDER BY id ASC");
        $results = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $results[] = self::hydrate($row);
        }

        return $results;
    }

    public static function findById(int $id): ?Roles
    {
        $stmt = self::getDb()->prepare("SELECT * FROM roles WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::hydrate($row) : null;
    }

    public static function findByLibelle(string $libelle): ?Roles
    {
        $stmt = self::getDb()->prepare("SELECT * FROM roles WHERE libelle = :libelle");
        $stmt->execute(['libelle' => $libelle]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::hydrate($row) : null;
    }

    public static function create(Roles $role): ?int
    {
        $stmt = self::getDb()->prepare("INSERT INTO roles (libelle) VALUES (:libelle) RETURNING id");
        $stmt->execute(['libelle' => $role->getLibelle()]);
        $id = $stmt->fetchColumn();

        if ($id !== false) {
            $role->setId((int)$id);
            return (int)$id;
        }

        return null;
    }

    public static function update(Roles $role): bool
    {
        if ($role->getId() === null) {
            return false;
        }

        $stmt = self::getDb()->prepare("UPDATE roles SET libelle = :libelle WHERE id = :id");
        return $stmt->execute([
            'libelle' => $role->getLibelle(),
            'id'      => $role->getId()
        ]);
    }

    public static function delete(int $id): bool
    {
        $stmt = self::getDb()->prepare("DELETE FROM roles WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public static function hydrate(array $row): Roles
    {
        return new Roles(
            id: isset($row['id']) ? (int)$row['id'] : null,
            libelle: $row['libelle'] ?? null
        );
    }
}
