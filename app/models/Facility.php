<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Facility
{
    private PDO $db;

    public function __construct(array $dbConfig)
    {
        $this->db = Database::getInstance($dbConfig)->getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM facilities ORDER BY name ASC");
        return $stmt->fetchAll();
    }
}
