<?php

namespace App\Repository;

use App\Core\Database;

class StatutRepository
{
    public static function getAll(): array
    {
        $sql = "SELECT nom FROM statuts ORDER BY id ASC";
        $rows = Database::executeQuery($sql, [], false);

        $statuts = [];
        if (is_array($rows) && !empty($rows)) {
            foreach ($rows as $row) {
                if (!empty($row->nom)) {
                    $statuts[] = $row->nom;
                }
            }
        }

        if (empty($statuts)) {
            $sqlFallback = "SELECT DISTINCT statut FROM inscriptions WHERE statut IS NOT NULL ORDER BY statut ASC";
            $rowsFallback = Database::executeQuery($sqlFallback, [], false);
            if (is_array($rowsFallback)) {
                foreach ($rowsFallback as $row) {
                    if (!empty($row->statut)) {
                        $statuts[] = $row->statut;
                    }
                }
            }
        }

        return $statuts;
    }
}
