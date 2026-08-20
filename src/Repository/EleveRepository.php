<?php

declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Entity\Eleve;

class EleveRepository
{
    
    public static function genererMatricule(): string
    {
        $prefix = 'JE-26';
        $sql = "SELECT matricule FROM eleves WHERE matricule LIKE 'JE-26%' ORDER BY matricule DESC LIMIT 1";
        $row = Database::executeQuery($sql, [], true);

        if ($row && !empty($row->matricule)) {
            $currentMatricule = $row->matricule; 
            $numPart = (int)str_replace('JE-26', '', $currentMatricule);
            $nextNum = $numPart + 1;
        } else {
            $nextNum = 1;
        }

        return sprintf('%s%03d', $prefix, $nextNum);
    }

    public static function create(Eleve $eleve, int $idResponsable): int
    {
        $sql = "INSERT INTO eleves (nomcomplet, prenom, nom, sexe, date_naissance, lieu_naissance, photo, matricule, id_responsable)
                VALUES (:nomcomplet, :prenom, :nom, :sexe, :dateNaissance, :lieuNaissance, :photo, :matricule, :idResponsable)";

        $pdo = Database::getInstance();
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'nomcomplet' => $eleve->getNomComplet(),
            'prenom' => $eleve->getPrenom(),
            'nom' => $eleve->getNom(),
            'sexe' => $eleve->getSexe(),
            'dateNaissance' => $eleve->getDateNaissance()->format('Y-m-d'),
            'lieuNaissance' => $eleve->getLieuNaissance(),
            'photo' => $eleve->getPhoto(),
            'matricule' => $eleve->getMatricule(),
            'idResponsable' => $idResponsable,
        ]);

        $id = (int)$pdo->lastInsertId();
        $eleve->setId($id);
        return $id;
    }

    public static function getById(int $id): ?Eleve
    {
        $sql = "SELECT e.id, e.id AS eleve_id, e.nomcomplet, e.prenom, e.nom, e.sexe, e.date_naissance, e.lieu_naissance, e.photo, e.matricule,
                       r.id AS responsable_id, r.prenom AS prenomresponsable, r.nom AS nomresponsable, r.numero, r.adresse, r.email, r.bourse
                FROM eleves e
                LEFT JOIN responsables r ON r.id = e.id_responsable
                WHERE e.id = :id
                LIMIT 1";

        $row = Database::executeQuery($sql, ['id' => $id], true);
        return $row ? Eleve::toEntity($row) : null;
    }
}
