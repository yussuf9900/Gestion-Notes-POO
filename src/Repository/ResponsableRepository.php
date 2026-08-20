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

        $sql = "INSERT INTO responsables (prenom, nom, numero, adresse, email, bourse)
                VALUES (:prenom, :nom, :numero, :adresse, :email, :bourse)";

        $pdo = Database::getInstance();
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'prenom' => $prenom,
            'nom' => $nom,
            'numero' => $responsable->getTelephone(),
            'adresse' => $responsable->getAdresse(),
            'email' => $responsable->getEmail(),
            'bourse' => $responsable->getBourse() ?: 'Aucune',
        ]);

        $id = (int)$pdo->lastInsertId();
        $responsable->setId($id);
        return $id;
    }

    public static function getById(int $id): ?Responsable
    {
        $sql = "SELECT id, prenom, nom, numero, adresse, email, bourse FROM responsables WHERE id = :id LIMIT 1";
        $row = Database::executeQuery($sql, ['id' => $id], true);
        return $row ? Responsable::toEntity($row) : null;
    }
}
