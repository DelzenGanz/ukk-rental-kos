<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Admin
{
    private PDO $db;

    public function __construct(array $dbConfig)
    {
        $this->db = Database::getInstance($dbConfig)->getConnection();
    }

    public function findByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM admins WHERE username = :u LIMIT 1");
        $stmt->execute([':u' => $username]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
