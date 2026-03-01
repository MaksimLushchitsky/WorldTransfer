<?php

namespace Repository;

use App\Model\Database;
use PDO;

class DriverRepository
{
    private $pdo;

    public function __construct(Database $db)
    {
        $this->pdo = $db->getConnection();
    }

    public function getRandomDriver()
    {
        $query = "SELECT id FROM drivers";
        $stmt = $this->pdo->query($query);
        $drivers = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($drivers) > 0) {
            return $drivers[array_rand($drivers)]['id'];
        }
        return null;
    }
}