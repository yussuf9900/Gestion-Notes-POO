<?php

namespace App\Repository;

use App\Entity\StatutInscription;

class StatutRepository
{
    public static function getAll(): array
    {
        return StatutInscription::values();
    }
}

