<?php

declare(strict_types=1);

namespace Models;

use Core\Model;
use Exceptions\StorageException;
use Throwable;

class StatisticsModel extends Model
{
    public function getCount(string $table): int
    {
        if (!in_array($table, ['entries', 'categories', 'tags'])) {
            throw new StorageException('Invalid table');
        }

        try {
            $query = "SELECT COUNT(*) as count FROM $table";
            $result = $this->connection()->query($query);
            return (int) $result->fetchColumn();
        } catch (Throwable $e) {
            throw new StorageException('Failed to get the number');
        }
    }
}

