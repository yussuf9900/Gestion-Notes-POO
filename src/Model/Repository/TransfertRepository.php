<?php

declare(strict_types=1);

namespace App\Model\Repository;

use App\Model\Entity\Transferts;
use App\Model\Entity\TypeTransferts;
use App\Model\Entity\Inscriptions;
use App\Model\Entity\Eleves;
use DateTime;
use PDO;

class TransfertRepository extends BaseRepository
{
    public static function findAll(): array
    {
        $sql = "SELECT t.*, 
                       tt.nom AS type_transfert_nom,
                       i.eleve_id,
                       e.matricule AS eleve_matricule, e.nom AS eleve_nom, e.prenom AS eleve_prenom
                FROM transferts t
                LEFT JOIN type_transferts tt ON t.type_transfert_id = tt.id
                LEFT JOIN inscriptions i ON t.inscription_id = i.id
                LEFT JOIN eleves e ON i.eleve_id = e.id
                ORDER BY t.id DESC";

        $stmt = self::getDb()->query($sql);
        $results = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $results[] = self::hydrate($row);
        }

        return $results;
    }

    public static function findById(int $id): ?Transferts
    {
        $sql = "SELECT t.*, 
                       tt.nom AS type_transfert_nom,
                       i.eleve_id,
                       e.matricule AS eleve_matricule, e.nom AS eleve_nom, e.prenom AS eleve_prenom
                FROM transferts t
                LEFT JOIN type_transferts tt ON t.type_transfert_id = tt.id
                LEFT JOIN inscriptions i ON t.inscription_id = i.id
                LEFT JOIN eleves e ON i.eleve_id = e.id
                WHERE t.id = :id";

        $stmt = self::getDb()->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::hydrate($row) : null;
    }

    public static function findByInscription(int $inscriptionId): array
    {
        $sql = "SELECT t.*, 
                       tt.nom AS type_transfert_nom,
                       i.eleve_id,
                       e.matricule AS eleve_matricule, e.nom AS eleve_nom, e.prenom AS eleve_prenom
                FROM transferts t
                LEFT JOIN type_transferts tt ON t.type_transfert_id = tt.id
                LEFT JOIN inscriptions i ON t.inscription_id = i.id
                LEFT JOIN eleves e ON i.eleve_id = e.id
                WHERE t.inscription_id = :inscription_id
                ORDER BY t.id DESC";

        $stmt = self::getDb()->prepare($sql);
        $stmt->execute(['inscription_id' => $inscriptionId]);
        $results = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $results[] = self::hydrate($row);
        }

        return $results;
    }

    public static function create(Transferts $transfert): ?int
    {
        $stmt = self::getDb()->prepare("
            INSERT INTO transferts (type_transfert_id, inscription_id, etablissement_origine, etablissement_destination, motif, date_transfert) 
            VALUES (:type_transfert_id, :inscription_id, :etablissement_origine, :etablissement_destination, :motif, :date_transfert) 
            RETURNING id
        ");

        $stmt->execute([
            'type_transfert_id'           => $transfert->getTypeTransfert()?->getId(),
            'inscription_id'              => $transfert->getInscription()?->getId(),
            'etablissement_origine'      => $transfert->getEtablissementOrigine(),
            'etablissement_destination'  => $transfert->getEtablissementDestination(),
            'motif'                       => $transfert->getMotif(),
            'date_transfert'              => $transfert->getDateTransfert()?->format('Y-m-d') ?? date('Y-m-d')
        ]);

        $id = $stmt->fetchColumn();

        if ($id !== false) {
            $transfert->setId((int)$id);
            return (int)$id;
        }

        return null;
    }

    public static function update(Transferts $transfert): bool
    {
        if ($transfert->getId() === null) {
            return false;
        }

        $stmt = self::getDb()->prepare("
            UPDATE transferts 
            SET type_transfert_id = :type_transfert_id, inscription_id = :inscription_id, 
                etablissement_origine = :etablissement_origine, 
                etablissement_destination = :etablissement_destination, 
                motif = :motif, date_transfert = :date_transfert 
            WHERE id = :id
        ");

        return $stmt->execute([
            'type_transfert_id'          => $transfert->getTypeTransfert()?->getId(),
            'inscription_id'             => $transfert->getInscription()?->getId(),
            'etablissement_origine'     => $transfert->getEtablissementOrigine(),
            'etablissement_destination' => $transfert->getEtablissementDestination(),
            'motif'                      => $transfert->getMotif(),
            'date_transfert'             => $transfert->getDateTransfert()?->format('Y-m-d'),
            'id'                         => $transfert->getId()
        ]);
    }

    public static function delete(int $id): bool
    {
        $stmt = self::getDb()->prepare("DELETE FROM transferts WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public static function hydrate(array $row): Transferts
    {
        $typeTransfert = null;
        if (!empty($row['type_transfert_id'])) {
            $typeTransfert = new TypeTransferts(
                id: (int)$row['type_transfert_id'],
                nom: $row['type_transfert_nom'] ?? null
            );
        }

        $inscription = null;
        if (!empty($row['inscription_id'])) {
            $eleve = null;
            if (!empty($row['eleve_id'])) {
                $eleve = new Eleves(
                    id: (int)$row['eleve_id'],
                    matricule: $row['eleve_matricule'] ?? null,
                    nom: $row['eleve_nom'] ?? null,
                    prenom: $row['eleve_prenom'] ?? null
                );
            }

            $inscription = new Inscriptions(
                id: (int)$row['inscription_id'],
                eleve: $eleve
            );
        }

        return new Transferts(
            id: isset($row['id']) ? (int)$row['id'] : null,
            type_transfert: $typeTransfert,
            inscription: $inscription,
            etablissement_origine: $row['etablissement_origine'] ?? null,
            etablissement_destination: $row['etablissement_destination'] ?? null,
            motif: $row['motif'] ?? null,
            date_transfert: !empty($row['date_transfert']) ? new DateTime((string)$row['date_transfert']) : null
        );
    }
}
