<?php

namespace App\Repository;

use App\Entity\Annescolaire;
use App\Core\Database;
class AnneeRepository
{
    public static function getAnneeActive(): ?Annescolaire
    {
        $sql = "SELECT * FROM anneescolaires WHERE estactif = 1 LIMIT 1";
        $res = Database::query($sql, true);
        return $res ? Annescolaire::toEntity($res) : null;
    }
}
