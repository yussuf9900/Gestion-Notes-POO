<?php

declare(strict_types=1);

namespace App\Model\Repository;

use App\Model\Entity\Inscriptions;
use App\Model\Entity\Eleves;
use App\Model\Entity\Classes;
use App\Model\Entity\AnneesScolaires;
use App\Model\Entity\Etablissements;
use App\Model\Entity\StatutEleves;
use DateTime;
use PDO;

class InscriptionRepository extends BaseRepository
{
    public static function findAll(): array
    {
        $sql = "SELECT i.*, 
                       e.matricule AS eleve_matricule, e.nom AS eleve_nom, e.prenom AS eleve_prenom,
                       c.nom AS classe_nom, c.niveau AS classe_niveau,
                       a.libelle AS annee_libelle, a.est_active AS annee_active,
                       et.nom AS etablissement_nom,
                       s.nom AS statut_nom
                FROM inscriptions i
                INNER JOIN eleves e ON i.eleve_id = e.id
                LEFT JOIN classes c ON i.classe_id = c.id
                INNER JOIN annees_scolaires a ON i.annee_scolaire_id = a.id
                INNER JOIN etablissements et ON i.etablissement_id = et.id
                LEFT JOIN statut_eleves s ON i.statut_eleve_id = s.id
                ORDER BY i.id DESC";

        $stmt = self::getDb()->query($sql);
        $results = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $results[] = self::hydrate($row);
        }

        return $results;
    }

    public static function findById(int $id): ?Inscriptions
    {
        $sql = "SELECT i.*, 
                       e.matricule AS eleve_matricule, e.nom AS eleve_nom, e.prenom AS eleve_prenom,
                       c.nom AS classe_nom, c.niveau AS classe_niveau,
                       a.libelle AS annee_libelle, a.est_active AS annee_active,
                       et.nom AS etablissement_nom,
                       s.nom AS statut_nom
                FROM inscriptions i
                INNER JOIN eleves e ON i.eleve_id = e.id
                LEFT JOIN classes c ON i.classe_id = c.id
                INNER JOIN annees_scolaires a ON i.annee_scolaire_id = a.id
                INNER JOIN etablissements et ON i.etablissement_id = et.id
                LEFT JOIN statut_eleves s ON i.statut_eleve_id = s.id
                WHERE i.id = :id";

        $stmt = self::getDb()->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::hydrate($row) : null;
    }

    public static function findByEleve(int $eleveId): array
    {
        $sql = "SELECT i.*, 
                       e.matricule AS eleve_matricule, e.nom AS eleve_nom, e.prenom AS eleve_prenom,
                       c.nom AS classe_nom, c.niveau AS classe_niveau,
                       a.libelle AS annee_libelle, a.est_active AS annee_active,
                       et.nom AS etablissement_nom,
                       s.nom AS statut_nom
                FROM inscriptions i
                INNER JOIN eleves e ON i.eleve_id = e.id
                LEFT JOIN classes c ON i.classe_id = c.id
                INNER JOIN annees_scolaires a ON i.annee_scolaire_id = a.id
                INNER JOIN etablissements et ON i.etablissement_id = et.id
                LEFT JOIN statut_eleves s ON i.statut_eleve_id = s.id
                WHERE i.eleve_id = :eleve_id
                ORDER BY i.id DESC";

        $stmt = self::getDb()->prepare($sql);
        $stmt->execute(['eleve_id' => $eleveId]);
        $results = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $results[] = self::hydrate($row);
        }

        return $results;
    }

    public static function findByClasseAndAnnee(int $classeId, int $anneeId): array
    {
        $sql = "SELECT i.*, 
                       e.matricule AS eleve_matricule, e.nom AS eleve_nom, e.prenom AS eleve_prenom,
                       c.nom AS classe_nom, c.niveau AS classe_niveau,
                       a.libelle AS annee_libelle, a.est_active AS annee_active,
                       et.nom AS etablissement_nom,
                       s.nom AS statut_nom
                FROM inscriptions i
                INNER JOIN eleves e ON i.eleve_id = e.id
                LEFT JOIN classes c ON i.classe_id = c.id
                INNER JOIN annees_scolaires a ON i.annee_scolaire_id = a.id
                INNER JOIN etablissements et ON i.etablissement_id = et.id
                LEFT JOIN statut_eleves s ON i.statut_eleve_id = s.id
                WHERE i.classe_id = :classe_id AND i.annee_scolaire_id = :annee_id
                ORDER BY e.nom ASC, e.prenom ASC";

        $stmt = self::getDb()->prepare($sql);
        $stmt->execute([
            'classe_id' => $classeId,
            'annee_id'  => $anneeId
        ]);
        $results = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $results[] = self::hydrate($row);
        }

        return $results;
    }

    public static function create(Inscriptions $inscription): ?int
    {
        $stmt = self::getDb()->prepare("
            INSERT INTO inscriptions (eleve_id, classe_id, annee_scolaire_id, etablissement_id, date_inscription, statut_eleve_id) 
            VALUES (:eleve_id, :classe_id, :annee_scolaire_id, :etablissement_id, :date_inscription, :statut_eleve_id) 
            RETURNING id
        ");

        $stmt->execute([
            'eleve_id'          => $inscription->getEleve()?->getId(),
            'classe_id'         => $inscription->getClasse()?->getId(),
            'annee_scolaire_id' => $inscription->getAnneeScolaire()?->getId(),
            'etablissement_id'  => $inscription->getEtablissement()?->getId(),
            'date_inscription'  => $inscription->getDateInscription()?->format('Y-m-d') ?? date('Y-m-d'),
            'statut_eleve_id'   => $inscription->getStatutEleve()?->getId()
        ]);

        $id = $stmt->fetchColumn();

        if ($id !== false) {
            $inscription->setId((int)$id);
            return (int)$id;
        }

        return null;
    }

    public static function update(Inscriptions $inscription): bool
    {
        if ($inscription->getId() === null) {
            return false;
        }

        $stmt = self::getDb()->prepare("
            UPDATE inscriptions 
            SET eleve_id = :eleve_id, classe_id = :classe_id, 
                annee_scolaire_id = :annee_scolaire_id, etablissement_id = :etablissement_id, 
                date_inscription = :date_inscription, statut_eleve_id = :statut_eleve_id 
            WHERE id = :id
        ");

        return $stmt->execute([
            'eleve_id'          => $inscription->getEleve()?->getId(),
            'classe_id'         => $inscription->getClasse()?->getId(),
            'annee_scolaire_id' => $inscription->getAnneeScolaire()?->getId(),
            'etablissement_id'  => $inscription->getEtablissement()?->getId(),
            'date_inscription'  => $inscription->getDateInscription()?->format('Y-m-d'),
            'statut_eleve_id'   => $inscription->getStatutEleve()?->getId(),
            'id'                => $inscription->getId()
        ]);
    }

    public static function delete(int $id): bool
    {
        $stmt = self::getDb()->prepare("DELETE FROM inscriptions WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public static function hydrate(array $row): Inscriptions
    {
        $eleve = null;
        if (!empty($row['eleve_id'])) {
            $eleve = new Eleves(
                id: (int)$row['eleve_id'],
                matricule: $row['eleve_matricule'] ?? null,
                nom: $row['eleve_nom'] ?? null,
                prenom: $row['eleve_prenom'] ?? null
            );
        }

        $classe = null;
        if (!empty($row['classe_id'])) {
            $classe = new Classes(
                id: (int)$row['classe_id'],
                nom: $row['classe_nom'] ?? null,
                niveau: $row['classe_niveau'] ?? null
            );
        }

        $anneeScolaire = null;
        if (!empty($row['annee_scolaire_id'])) {
            $anneeScolaire = new AnneesScolaires(
                id: (int)$row['annee_scolaire_id'],
                libelle: $row['annee_libelle'] ?? null,
                est_active: isset($row['annee_active']) ? (bool)$row['annee_active'] : false
            );
        }

        $etablissement = null;
        if (!empty($row['etablissement_id'])) {
            $etablissement = new Etablissements(
                id: (int)$row['etablissement_id'],
                nom: $row['etablissement_nom'] ?? null
            );
        }

        $statut = null;
        if (!empty($row['statut_eleve_id'])) {
            $statut = new StatutEleves(
                id: (int)$row['statut_eleve_id'],
                nom: $row['statut_nom'] ?? null
            );
        }

        return new Inscriptions(
            id: isset($row['id']) ? (int)$row['id'] : null,
            eleve: $eleve,
            classe: $classe,
            annee_scolaire: $anneeScolaire,
            etablissement: $etablissement,
            date_inscription: !empty($row['date_inscription']) ? new DateTime((string)$row['date_inscription']) : null,
            statut_eleve: $statut
        );
    }
}
