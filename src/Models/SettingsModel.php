<?php

declare(strict_types=1);

namespace Models;

use Core\Model;
use Exceptions\StorageException;
use PDO;
use Throwable;

class SettingsModel extends Model
{
    public function add(string $table, string $name):void
    {
        $this->tableExisting($table);

        $this->checkExisting();

        if (empty(trim($name))) {
            throw new StorageException('Complete the required fields');
        }

        try {
            $name = $this->connection()->quote($name);       
            $query = "UPDATE settings SET $table = $name";
            $this->connection()->exec($query);

        } catch (Throwable $e) {
            throw new StorageException('Failed to update');
        }
    }

    public function get(string $table): array
    {
        $this->checkExisting();
        $this->tableExisting($table);

        try {
            $query = "SELECT $table FROM settings";
            $result = $this->connection()->query($query);
            return $result->fetch(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Failed to download data');
        }
    }

    private function checkExisting(): void
    {
        try {
            $query = "SELECT COUNT(*) FROM settings";
            $count = $this->connection()->query($query)->fetchColumn();

            if ((int) $count === 0) {
                $this->connection()->exec(
                    "INSERT INTO settings(site, logo, heading, description) VALUES('', '', '', '')"
                );
            }

        } catch (Throwable $e) {
            throw new StorageException('Failed to get record count');
        }
    }

    private function tableExisting(string $table): void
    {
        if (!in_array($table, ['site', 'logo', 'heading', 'description'])) {
            throw new StorageException('Invalid table');
        }
    }
}