<?php

declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Dto\InscriptionFilter;
use App\Entity\Inscription;

class InscriptionRepository
{
    private static function buildWhereConditions(InscriptionFilter $filter): array
    {
        $sql = " WHERE i.id_annee = :idAnnee";
        $params = ["idAnnee" => $filter->idAnnee];

        if ($filter->search !== null) {
            $sql .= " AND (LOWER(e.nomcomplet) LIKE :search OR LOWER(e.matricule) LIKE :search OR LOWER(r.nom) LIKE :search OR LOWER(r.prenom) LIKE :search OR LOWER(r.numero) LIKE :search)";
            $params["search"] = "%" . mb_strtolower(trim($filter->search), 'UTF-8') . "%";
        }

        if ($filter->classe !== null) {
            $sql .= " AND c.nom = :classe";
            $params["classe"] = trim($filter->classe);
        }

        if ($filter->statut !== null) {
            $sql .= " AND i.statut = :statut";
            $params["statut"] = trim($filter->statut);
        }

        return [$sql, $params];
    }

    public static function countFiltered(InscriptionFilter $filter): int
    {
        $sql = "SELECT COUNT(i.id) AS total
                FROM inscriptions i
                INNER JOIN eleves e ON e.id = i.id_eleve
                INNER JOIN responsables r ON r.id = e.id_responsable
                INNER JOIN classes c ON c.id = i.id_classe";

        [$whereSql, $params] = self::buildWhereConditions($filter);
        $sql .= $whereSql;

        $res = Database::executeQuery($sql, $params, true);
        return $res ? (int) $res->total : 0;
    }

    public static function getFiltered(InscriptionFilter $filter): array
    {
        $sql = "SELECT 
                    i.id AS inscription_id,
                    i.id AS id,
                    i.statut,
                    e.id AS eleve_id,
                    e.nomcomplet,
                    e.prenom AS prenomeleve,
                    e.nom AS nomeleve,
                    e.sexe,
                    e.lieu_naissance,
                    e.photo,
                    e.matricule,
                    e.date_naissance,
                    c.id AS classe_id,
                    c.nom AS classe,
                    c.niveau AS niveauclasse,
                    et.id AS etablissement_id,
                    et.nom AS nometablissement,
                    r.id AS responsable_id,
                    r.prenom AS prenomresponsable,
                    r.nom AS nomresponsable,
                    r.numero,
                    r.adresse,
                    r.email,
                    i.bourse,
                    an.id AS annee_id,
                    an.annee,
                    an.estactif,
                    u.id AS utilisateur_id,
                    u.nomcomplet AS nomutilisateur,
                    u.login,
                    u.password,
                    ro.id AS role_id,
                    ro.nom AS nom_role
                FROM inscriptions i
                INNER JOIN eleves e ON e.id = i.id_eleve
                INNER JOIN responsables r ON r.id = e.id_responsable
                INNER JOIN classes c ON c.id = i.id_classe
                INNER JOIN etablissements et ON et.id = c.id_etablissement
                INNER JOIN anneescolaires an ON an.id = i.id_annee
                LEFT JOIN utilisateurs u ON u.id = i.id_utilisateur
                LEFT JOIN roles ro ON ro.id = u.role_id";

        [$whereSql, $params] = self::buildWhereConditions($filter);
        $sql .= $whereSql;
        $sql .= " ORDER BY i.id DESC LIMIT " . (int) $filter->perPage . " OFFSET " . (int) $filter->getOffset();

        $resultats = Database::executeQuery($sql, $params, false);

        $inscriptions = [];

        if (is_array($resultats)) {
            $inscriptions = array_map(
                fn($resultat) => Inscription::toEntity($resultat),
                $resultats
            );
        }

        return $inscriptions;
    }

    public static function create(int $idEleve, int $idAnnee, int $idClasse, ?int $idUtilisateur = null, string $statut = 'EN ATTENTE', string $bourse = 'Aucune'): int
    {
        $sql = "INSERT INTO inscriptions (id_eleve, id_annee, id_classe, id_utilisateur, statut, bourse)
                VALUES (:idEleve, :idAnnee, :idClasse, :idUtilisateur, :statut, :bourse)";

        $pdo = Database::getInstance();
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'idEleve' => $idEleve,
            'idAnnee' => $idAnnee,
            'idClasse' => $idClasse,
            'idUtilisateur' => $idUtilisateur ?: 1,
            'statut' => $statut,
            'bourse' => $bourse ?: 'Aucune',
        ]);

        return (int)$pdo->lastInsertId();
    }
}
