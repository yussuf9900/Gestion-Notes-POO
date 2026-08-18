<?php

namespace App\Repository;

use App\Core\Database;
use App\Entity\Inscription;

class InscriptionRepository
{
    public static function getAllInscriptionsAndEleves(int $idAnnee): array
    {
        $sql = "SELECT 
                    i.id AS inscription_id,
                    i.id AS id,
                    i.statut,
                    e.id AS eleve_id,
                    e.nomcomplet,
                    e.matricule,
                    e.date_naissance,
                    c.id AS classe_id,
                    c.nom AS classe,
                    et.id AS etablissement_id,
                    et.nom AS nometablissement,
                    r.id AS responsable_id,
                    r.prenom AS prenomresponsable,
                    r.nom AS nomresponsable,
                    r.numero,
                    r.adresse,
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
                LEFT JOIN roles ro ON ro.id = u.role_id
                WHERE i.id_annee = :idAnnee";

        $resultats = Database::executeQuery($sql, ["idAnnee" => $idAnnee], false);

        $inscriptions = [];
        if (is_array($resultats)) {
            foreach ($resultats as $resultat) {
                $inscriptions[] = Inscription::toEntity($resultat);
            }
        }

        return $inscriptions;
    }
}
