<?php

declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Entity\Responsable;

class ResponsableRepository
{
    public static function create(Responsable $responsable): int
    {
        $nomComplet = $responsable->getNomComplet();
        $parts = explode(' ', trim($nomComplet), 2);
        $prenom = $parts[0] ?? '';
        $nom = $parts[1] ?? ($parts[0] ?? '');

        $sql = "INSERT INTO responsables (prenom, nom, nomcomplet, numero, adresse, email)
                VALUES (:prenom, :nom, :nomcomplet, :numero, :adresse, :email)";

        $pdo = Database::getInstance();
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'prenom' => $prenom,
            'nom' => $nom,
            'nomcomplet' => $nomComplet,
            'numero' => $responsable->getTelephone(),
            'adresse' => $responsable->getAdresse(),
            'email' => $responsable->getEmail(),
        ]);

        $id = (int)$pdo->lastInsertId();
        $responsable->setId($id);
        return $id;
    }

    public static function getById(int $id): ?Responsable
    {
        $sql = "SELECT id, prenom, nom, nomcomplet, numero, adresse, email FROM responsables WHERE id = :id LIMIT 1";
        $row = Database::executeQuery($sql, ['id' => $id], true);
        return $row ? Responsable::toEntity($row) : null;
    }

    public static function findByTelephone(string $telephone): ?Responsable
    {
        $cleanTel = preg_replace('/[^0-9]/', '', $telephone);
        if (empty($cleanTel)) {
            return null;
        }

        $rawTel = trim($telephone);
        $last9 = '%' . substr($cleanTel, -9);

        $sql = "SELECT id, prenom, nom, nomcomplet, numero, adresse, email
                FROM responsables
                WHERE REGEXP_REPLACE(numero, '[^0-9]', '', 'g') = :cleanTel
                   OR numero = :rawTel
                   OR (LENGTH(:cleanTel) >= 9 AND REGEXP_REPLACE(numero, '[^0-9]', '', 'g') LIKE :last9)
                LIMIT 1";

        $row = Database::executeQuery($sql, [
            'cleanTel' => $cleanTel,
            'rawTel' => $rawTel,
            'last9' => $last9,
        ], true);

        return $row ? Responsable::toEntity($row) : null;
    }

    public static function updateContactInfo(int $id, ?string $adresse = null, ?string $email = null): void
    {
        $pdo = Database::getInstance();
        $updates = [];
        $params = ['id' => $id];

        if (!empty($adresse)) {
            $updates[] = "adresse = :adresse";
            $params['adresse'] = $adresse;
        }
        if (!empty($email)) {
            $updates[] = "email = :email";
            $params['email'] = $email;
        }

        if (!empty($updates)) {
            $sql = "UPDATE responsables SET " . implode(', ', $updates) . " WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        }
    }
}
