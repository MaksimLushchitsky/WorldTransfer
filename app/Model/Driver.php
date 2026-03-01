<?php

declare(strict_types=1);

namespace App\Model;
/**
 * Model Driver
 *
 * @property int $id
 * @property string $username
 */
class Driver
{
    private $pdo;

    private string $username;

    public function __construct(Database $db)
    {
        $this->pdo = $db->getConnection();
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function setUsername($username): Driver
    {
        $this->username = $username;

        return $this;
    }
}