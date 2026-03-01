<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Model User
 *
 * @property int $id
 * @property string $role
 * @property string $username
 * @property string $email
 * @property string $password
 */
class User
{
    private Database $db;
    private string $role;
    private string $username;
    private string $email;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function setRole($role): User
    {
        $this->role = $role;

        return $this;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function setUsername($username): User
    {
        $this->username = $username;

        return $this;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail($email): User
    {
        $this->email = $email;

        return $this;
    }
}