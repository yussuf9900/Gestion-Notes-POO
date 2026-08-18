<?php

declare(strict_types=1);

namespace App\Model\Repository;

use App\Model\Entity\AnneesScolaires;
use DateTime;
use PDO;

class AnneeScolaireRepository extends BaseRepository
{
    public static function findAll(): array
    {
        $stmt = self::getDb()->query("SELECT * FROM annees_scolaires ORDER BY id DESC");
        $results = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $results[] = self::hydrate($row);
        }

        return $results;
    }

    public static function findById(int $id): ?AnneesScolaires
    {
        $stmt = self::getDb()->prepare("SELECT * FROM annees_scolaires WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::hydrate($row) : null;
    }

    public static function findActive(): ?AnneesScolaires
    {
        $stmt = self::getDb()->query("SELECT * FROM annees_scolaires WHERE est_active = TRUE LIMIT 1");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::hydrate($row) : null;
    }

    public static function setActive(int $id): bool
    {
        $db = self::getDb();
        $db->beginTransaction();

        try {
            $db->exec("UPDATE annees_scolaires SET est_active = FALSE");
            $stmt = $db->prepare("UPDATE annees_scolaires SET est_active = TRUE WHERE id = :id");
            $stmt->execute(['id' => $id]);
            $db->commit();
            return true;
        } catch (\Throwable $e) {
            $db->rollBack();
            return false;
        }
    }

    public static function create(AnneesScolaires $annee): ?int
    {
        $stmt = self::getDb()->prepare("INSERT INTO annees_scolaires (libelle, est_active) VALUES (:libelle, :est_active) RETURNING id");
        $stmt->execute([
            'libelle'    => $annee->getLibelle(),
            'est_active' => $annee->isEstActive() ? 'true' : 'false'
        ]);
        $id = $stmt->fetchColumn();

        if ($id !== false) {
            $annee->setId((int)$id);
            return (int)$id;
        }

        return null;
    }

    public static function update(AnneesScolaires $annee): bool
    {
        if ($annee->getId() === null) {
            return false;
        }

        $stmt = self::getDb()->prepare("UPDATE annees_scolaires SET libelle = :libelle, est_active = :est_active WHERE id = :id");
        return $stmt->execute([
            'libelle'    => $annee->getLibelle(),
            'est_active' => $annee->isEstActive() ? 'true' : 'false',
            'id'         => $annee->getId()
        ]);
    }

    public static function delete(int $id): bool
    {
        $stmt = self::getDb()->prepare("DELETE FROM annees_scolaires WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public static function hydrate(array $row): AnneesScolaires
    {
        return new AnneesScolaires(
            id: isset($row['id']) ? (int)$row['id'] : null,
            libelle: $row['libelle'] ?? null,
            est_active: isset($row['est_active']) ? (bool)$row['est_active'] : false,
            created_at: !empty($row['created_at']) ? new DateTime((string)$row['created_at']) : null
        );
    }
}
