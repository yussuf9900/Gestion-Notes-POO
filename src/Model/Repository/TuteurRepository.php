<?php

declare(strict_types=1);

namespace App\Model\Repository;

use App\Model\Entity\Tuteurs;
use PDO;

class TuteurRepository extends BaseRepository
{
    public static function findAll(): array
    {
        $stmt = self::getDb()->query("SELECT * FROM tuteurs ORDER BY id ASC");
        $results = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $results[] = self::hydrate($row);
        }

        return $results;
    }

    public static function findById(int $id): ?Tuteurs
    {
        $stmt = self::getDb()->prepare("SELECT * FROM tuteurs WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::hydrate($row) : null;
    }

    public static function findByTelephone(string $telephone): ?Tuteurs
    {
        $stmt = self::getDb()->prepare("SELECT * FROM tuteurs WHERE telephone = :telephone");
        $stmt->execute(['telephone' => $telephone]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::hydrate($row) : null;
    }

    public static function create(Tuteurs $tuteur): ?int
    {
        $stmt = self::getDb()->prepare("INSERT INTO tuteurs (nom_complet, telephone) VALUES (:nom_complet, :telephone) RETURNING id");
        $stmt->execute([
            'nom_complet' => $tuteur->getNomComplet(),
            'telephone'   => $tuteur->getTelephone()
        ]);
        $id = $stmt->fetchColumn();

        if ($id !== false) {
            $tuteur->setId((int)$id);
            return (int)$id;
        }

        return null;
    }

    public static function update(Tuteurs $tuteur): bool
    {
        if ($tuteur->getId() === null) {
            return false;
        }

        $stmt = self::getDb()->prepare("UPDATE tuteurs SET nom_complet = :nom_complet, telephone = :telephone WHERE id = :id");
        return $stmt->execute([
            'nom_complet' => $tuteur->getNomComplet(),
            'telephone'   => $tuteur->getTelephone(),
            'id'          => $tuteur->getId()
        ]);
    }

    public static function delete(int $id): bool
    {
        $stmt = self::getDb()->prepare("DELETE FROM tuteurs WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public static function hydrate(array $row): Tuteurs
    {
        return new Tuteurs(
            id: isset($row['id']) ? (int)$row['id'] : null,
            nom_complet: $row['nom_complet'] ?? null,
            telephone: $row['telephone'] ?? null
        );
    }
}
