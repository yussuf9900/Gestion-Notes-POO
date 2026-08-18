<?php

declare(strict_types=1);

namespace App\Model\Repository;

use App\Model\Entity\Eleves;
use App\Model\Entity\Roles;
use App\Model\Entity\Tuteurs;
use DateTime;
use PDO;

class EleveRepository extends BaseRepository
{
    public static function findAll(): array
    {
        $sql = "SELECT e.*, r.libelle AS role_libelle, t.nom_complet AS tuteur_nom_complet, t.telephone AS tuteur_telephone 
                FROM eleves e
                LEFT JOIN roles r ON e.role_id = r.id
                LEFT JOIN tuteurs t ON e.tuteur_id = t.id
                ORDER BY e.id ASC";

        $stmt = self::getDb()->query($sql);
        $results = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $results[] = self::hydrate($row);
        }

        return $results;
    }

    public static function findById(int $id): ?Eleves
    {
        $sql = "SELECT e.*, r.libelle AS role_libelle, t.nom_complet AS tuteur_nom_complet, t.telephone AS tuteur_telephone 
                FROM eleves e
                LEFT JOIN roles r ON e.role_id = r.id
                LEFT JOIN tuteurs t ON e.tuteur_id = t.id
                WHERE e.id = :id";

        $stmt = self::getDb()->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::hydrate($row) : null;
    }

    public static function findByMatricule(string $matricule): ?Eleves
    {
        $sql = "SELECT e.*, r.libelle AS role_libelle, t.nom_complet AS tuteur_nom_complet, t.telephone AS tuteur_telephone 
                FROM eleves e
                LEFT JOIN roles r ON e.role_id = r.id
                LEFT JOIN tuteurs t ON e.tuteur_id = t.id
                WHERE e.matricule = :matricule";

        $stmt = self::getDb()->prepare($sql);
        $stmt->execute(['matricule' => $matricule]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::hydrate($row) : null;
    }

    public static function findByTuteur(int $tuteurId): array
    {
        $sql = "SELECT e.*, r.libelle AS role_libelle, t.nom_complet AS tuteur_nom_complet, t.telephone AS tuteur_telephone 
                FROM eleves e
                LEFT JOIN roles r ON e.role_id = r.id
                LEFT JOIN tuteurs t ON e.tuteur_id = t.id
                WHERE e.tuteur_id = :tuteur_id
                ORDER BY e.nom ASC, e.prenom ASC";

        $stmt = self::getDb()->prepare($sql);
        $stmt->execute(['tuteur_id' => $tuteurId]);
        $results = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $results[] = self::hydrate($row);
        }

        return $results;
    }

    public static function create(Eleves $eleve): ?int
    {
        $stmt = self::getDb()->prepare("
            INSERT INTO eleves (matricule, nom, prenom, date_naissance, role_id, tuteur_id) 
            VALUES (:matricule, :nom, :prenom, :date_naissance, :role_id, :tuteur_id) 
            RETURNING id
        ");

        $stmt->execute([
            'matricule'      => $eleve->getMatricule(),
            'nom'            => $eleve->getNom(),
            'prenom'         => $eleve->getPrenom(),
            'date_naissance' => $eleve->getDateNaissance()?->format('Y-m-d'),
            'role_id'        => $eleve->getRole()?->getId(),
            'tuteur_id'      => $eleve->getTuteur()?->getId()
        ]);

        $id = $stmt->fetchColumn();

        if ($id !== false) {
            $eleve->setId((int)$id);
            return (int)$id;
        }

        return null;
    }

    public static function update(Eleves $eleve): bool
    {
        if ($eleve->getId() === null) {
            return false;
        }

        $stmt = self::getDb()->prepare("
            UPDATE eleves 
            SET matricule = :matricule, nom = :nom, prenom = :prenom, 
                date_naissance = :date_naissance, role_id = :role_id, tuteur_id = :tuteur_id 
            WHERE id = :id
        ");

        return $stmt->execute([
            'matricule'      => $eleve->getMatricule(),
            'nom'            => $eleve->getNom(),
            'prenom'         => $eleve->getPrenom(),
            'date_naissance' => $eleve->getDateNaissance()?->format('Y-m-d'),
            'role_id'        => $eleve->getRole()?->getId(),
            'tuteur_id'      => $eleve->getTuteur()?->getId(),
            'id'             => $eleve->getId()
        ]);
    }

    public static function delete(int $id): bool
    {
        $stmt = self::getDb()->prepare("DELETE FROM eleves WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public static function hydrate(array $row): Eleves
    {
        $role = null;
        if (!empty($row['role_id'])) {
            $role = new Roles(
                id: (int)$row['role_id'],
                libelle: $row['role_libelle'] ?? null
            );
        }

        $tuteur = null;
        if (!empty($row['tuteur_id'])) {
            $tuteur = new Tuteurs(
                id: (int)$row['tuteur_id'],
                nom_complet: $row['tuteur_nom_complet'] ?? null,
                telephone: $row['tuteur_telephone'] ?? null
            );
        }

        return new Eleves(
            id: isset($row['id']) ? (int)$row['id'] : null,
            matricule: $row['matricule'] ?? null,
            nom: $row['nom'] ?? null,
            prenom: $row['prenom'] ?? null,
            date_naissance: !empty($row['date_naissance']) ? new DateTime((string)$row['date_naissance']) : null,
            role: $role,
            tuteur: $tuteur
        );
    }
}