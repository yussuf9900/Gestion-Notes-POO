<?php

declare(strict_types=1);

namespace App\Model\Repository;

use App\Core\Database;
use PDO;

abstract class BaseRepository
{
    protected static function getDb(): PDO
    {
        return Database::getInstance();
    }
}
