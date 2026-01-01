<?php

declare(strict_types=1);

namespace Models;

use Core\Model;
use Exceptions\StorageException;
use PDO;
use Throwable;

class UserModel extends Model
{
    public function get(): array
    {
        try {
            $query = "SELECT login, password FROM users WHERE login = 'admin'";
            $result = $this->connection()->query($query);
            return $result->fetch(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Failed to download data');
        }
    }    
}