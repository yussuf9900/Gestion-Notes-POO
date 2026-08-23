<?php

declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Entity\Evaluation;

class EvaluationRepository
{
    public static function getElevesNotes(int $anneeId, int $classeId, int $matiereId, int $periodeId): array
    {
        $sql = "SELECT 
                    i.id AS inscription_id,
                    i.id AS id,
                    i.statut,
                    i.bourse,
                    e.id AS eleve_id,
                    e.nomcomplet,
                    e.prenom,
                    e.nom,
                    e.sexe,
                    e.matricule,
                    e.date_naissance,
                    e.lieu_naissance,
                    e.photo,
                    c.id AS classe_id,
                    c.nom AS classe,
                    c.niveau AS niveauclasse,
                    et.id AS etablissement_id,
                    et.nom AS nometablissement,
                    an.id AS annee_id,
                    an.annee,
                    an.estactif,
                    u.id AS utilisateur_id,
                    u.nomcomplet AS nomutilisateur,
                    u.login,
                    u.password,
                    ro.id AS role_id,
                    ro.nom AS nom_role,
                    m.id AS matiere_id,
                    m.nom AS nommatiere,
                    p.id AS periode_id,
                    p.nom AS nomperiode,
                    ev.id AS evaluation_id,
                    COALESCE(ev.devoir1, 0) AS devoir1,
                    COALESCE(ev.devoir2, 0) AS devoir2,
                    COALESCE(ev.composition, 0) AS composition
                FROM inscriptions i
                INNER JOIN eleves e ON e.id = i.id_eleve
                INNER JOIN classes c ON c.id = i.id_classe
                INNER JOIN etablissements et ON et.id = c.id_etablissement
                INNER JOIN anneescolaires an ON an.id = i.id_annee
                LEFT JOIN utilisateurs u ON u.id = i.id_utilisateur
                LEFT JOIN roles ro ON ro.id = u.role_id
                CROSS JOIN (SELECT id, nom FROM matieres WHERE id = :matiereId) m
                CROSS JOIN (SELECT id, nom FROM periodes WHERE id = :periodeId) p
                LEFT JOIN evaluations ev ON ev.id_inscription = i.id AND ev.id_matiere = :matiereId AND ev.id_periode = :periodeId
                WHERE i.id_annee = :anneeId AND i.id_classe = :classeId
                ORDER BY e.nomcomplet ASC";

        $rows = Database::executeQuery($sql, [
            'anneeId' => $anneeId,
            'classeId' => $classeId,
            'matiereId' => $matiereId,
            'periodeId' => $periodeId
        ], false);

        if (!is_array($rows)) {
            return [];
        }

        return array_map(fn($row) => Evaluation::toEntity($row), $rows);
    }

    public static function getMoyenneClasseMatiere(int $anneeId, int $classeId, int $matiereId, int $periodeId): float
    {
        $sql = "SELECT ROUND(COALESCE(AVG((COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0)) / 4.0), 0), 2) AS moyenne
                FROM inscriptions i
                INNER JOIN evaluations ev ON ev.id_inscription = i.id AND ev.id_matiere = :matiereId AND ev.id_periode = :periodeId
                WHERE i.id_annee = :anneeId AND i.id_classe = :classeId";

        $row = Database::executeQuery($sql, [
            'anneeId' => $anneeId,
            'classeId' => $classeId,
            'matiereId' => $matiereId,
            'periodeId' => $periodeId
        ], true);

        return $row ? (float)$row->moyenne : 0.0;
    }

    public static function getMoyenneGeneraleClasse(int $anneeId, int $classeId, int $periodeId): float
    {
        $sql = "SELECT ROUND(COALESCE(AVG(moyenne_eleve), 0), 2) AS moyenne
                FROM (
                    SELECT 
                        ev.id_inscription,
                        ROUND(COALESCE(AVG((COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0)) / 4.0), 0), 2) AS moyenne_eleve
                    FROM evaluations ev
                    INNER JOIN inscriptions i ON i.id = ev.id_inscription
                    WHERE i.id_annee = :anneeId AND i.id_classe = :classeId AND ev.id_periode = :periodeId
                    GROUP BY ev.id_inscription
                ) AS moyennes";

        $row = Database::executeQuery($sql, [
            'anneeId' => $anneeId,
            'classeId' => $classeId,
            'periodeId' => $periodeId
        ], true);

        return $row ? (float)$row->moyenne : 0.0;
    }

    public static function countEvaluations(): int
    {
        $sql = "SELECT COUNT(id) AS total FROM evaluations";
        $row = Database::executeQuery($sql, [], true);
        return $row ? (int)$row->total : 0;
    }

    public static function saveNotes(int $matiereId, int $periodeId, array $notesData): bool
    {
        $pdo = Database::getInstance();
        if (!$pdo) {
            return false;
        }

        try {
            $pdo->beginTransaction();

            $sql = "INSERT INTO evaluations (id_inscription, id_matiere, id_periode, devoir1, devoir2, composition)
                    VALUES (:idInscription, :idMatiere, :idPeriode, :devoir1, :devoir2, :composition)
                    ON CONFLICT (id_inscription, id_matiere, id_periode)
                    DO UPDATE SET 
                        devoir1 = EXCLUDED.devoir1,
                        devoir2 = EXCLUDED.devoir2,
                        composition = EXCLUDED.composition";

            $stmt = $pdo->prepare($sql);

            foreach ($notesData as $inscriptionId => $notes) {
                $d1 = isset($notes['devoir1']) && trim((string)$notes['devoir1']) !== '' ? (float)$notes['devoir1'] : 0.0;
                $d2 = isset($notes['devoir2']) && trim((string)$notes['devoir2']) !== '' ? (float)$notes['devoir2'] : 0.0;
                $comp = isset($notes['composition']) && trim((string)$notes['composition']) !== '' ? (float)$notes['composition'] : 0.0;

                $stmt->execute([
                    'idInscription' => (int)$inscriptionId,
                    'idMatiere' => $matiereId,
                    'idPeriode' => $periodeId,
                    'devoir1' => $d1,
                    'devoir2' => $d2,
                    'composition' => $comp
                ]);
            }

            $pdo->commit();
            return true;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return false;
        }
    }
}
