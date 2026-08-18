<?php

declare(strict_types=1);

namespace App\Model\Repository;

use App\Model\Entity\Utilisateurs;
use App\Model\Entity\Roles;
use App\Model\Entity\Etablissements;
use PDO;

class UtilisateurRepository extends BaseRepository
{
    public static function findAll(): array
    {
        $sql = "SELECT u.*, r.libelle AS role_libelle, e.nom AS etablissement_nom 
                FROM utilisateurs u
                LEFT JOIN roles r ON u.role_id = r.id
                LEFT JOIN etablissements e ON u.etablissement_id = e.id
                ORDER BY u.id ASC";

        $stmt = self::getDb()->query($sql);
        $results = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $results[] = self::hydrate($row);
        }

        return $results;
    }

    public static function findById(int $id): ?Utilisateurs
    {
        $sql = "SELECT u.*, r.libelle AS role_libelle, e.nom AS etablissement_nom 
                FROM utilisateurs u
                LEFT JOIN roles r ON u.role_id = r.id
                LEFT JOIN etablissements e ON u.etablissement_id = e.id
                WHERE u.id = :id";

        $stmt = self::getDb()->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::hydrate($row) : null;
    }

    public static function findByEmail(string $email): ?Utilisateurs
    {
        $sql = "SELECT u.*, r.libelle AS role_libelle, e.nom AS etablissement_nom 
                FROM utilisateurs u
                LEFT JOIN roles r ON u.role_id = r.id
                LEFT JOIN etablissements e ON u.etablissement_id = e.id
                WHERE u.email = :email";

        $stmt = self::getDb()->prepare($sql);
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::hydrate($row) : null;
    }

    public static function create(Utilisateurs $user): ?int
    {
        $stmt = self::getDb()->prepare("
            INSERT INTO utilisateurs (prenom, nom, email, mot_de_passe, role_id, etablissement_id) 
            VALUES (:prenom, :nom, :email, :mot_de_passe, :role_id, :etablissement_id) 
            RETURNING id
        ");

        $stmt->execute([
            'prenom'           => $user->getPrenom(),
            'nom'              => $user->getNom(),
            'email'            => $user->getEmail(),
            'mot_de_passe'     => $user->getMotDePasse(),
            'role_id'          => $user->getRole()?->getId(),
            'etablissement_id' => $user->getEtablissement()?->getId()
        ]);

        $id = $stmt->fetchColumn();

        if ($id !== false) {
            $user->setId((int)$id);
            return (int)$id;
        }

        return null;
    }

    public static function update(Utilisateurs $user): bool
    {
        if ($user->getId() === null) {
            return false;
        }

        $stmt = self::getDb()->prepare("
            UPDATE utilisateurs 
            SET prenom = :prenom, nom = :nom, email = :email, mot_de_passe = :mot_de_passe, 
                role_id = :role_id, etablissement_id = :etablissement_id 
            WHERE id = :id
        ");

        return $stmt->execute([
            'prenom'           => $user->getPrenom(),
            'nom'              => $user->getNom(),
            'email'            => $user->getEmail(),
            'mot_de_passe'     => $user->getMotDePasse(),
            'role_id'          => $user->getRole()?->getId(),
            'etablissement_id' => $user->getEtablissement()?->getId(),
            'id'               => $user->getId()
        ]);
    }

    public static function delete(int $id): bool
    {
        $stmt = self::getDb()->prepare("DELETE FROM utilisateurs WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public static function hydrate(array $row): Utilisateurs
    {
        $role = null;
        if (!empty($row['role_id'])) {
            $role = new Roles(
                id: (int)$row['role_id'],
                libelle: $row['role_libelle'] ?? null
            );
        }

        $etablissement = null;
        if (!empty($row['etablissement_id'])) {
            $etablissement = new Etablissements(
                id: (int)$row['etablissement_id'],
                nom: $row['etablissement_nom'] ?? null
            );
        }

        return new Utilisateurs(
            id: isset($row['id']) ? (int)$row['id'] : null,
            prenom: $row['prenom'] ?? null,
            nom: $row['nom'] ?? null,
            email: $row['email'] ?? null,
            mot_de_passe: $row['mot_de_passe'] ?? null,
            role: $role,
            etablissement: $etablissement
        );
    }
}
