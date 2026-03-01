<?php

declare(strict_types=1);

namespace App\Model;

use Exception;
use PDO;
use PDOException;

/**
 * Model Database
 *
 * @property string $host
 * @property string $dbname
 * @property string $username
 * @property string $password
 */

class Database
{
    private string $host = 'localhost';
    private string $dbname = 'world_transfer';
    private string $username = 'root';
    private string $password = 'your_password';
    private PDO $pdo;

    public function __construct()
    {
        try {
            $this->pdo = new PDO("mysql:host=$this->host;dbname=$this->dbname", $this->username, $this->password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    public function executeQuery($query, $params = [])
    {
        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            throw new Exception("Database query failed: " . $e->getMessage());
        }
    }
}