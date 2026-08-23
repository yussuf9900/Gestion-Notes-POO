<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Annescolaire;
use App\Core\Database;
use App\Core\SessionManager;

class AnneeRepository
{
    public static function getAnneeActive(): ?Annescolaire
    {
        $cached = SessionManager::getData('annee_active');
        if ($cached instanceof Annescolaire) {
            return $cached;
        }

        $sql = "SELECT * FROM anneescolaires WHERE estactif IS TRUE LIMIT 1";
        $res = Database::query($sql, true);
        $anneeActive = $res ? Annescolaire::toEntity($res) : null;

        if ($anneeActive !== null) {
            SessionManager::saveData('annee_active', $anneeActive);
        }

        return $anneeActive;
    }
}
