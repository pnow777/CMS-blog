<?php 

declare(strict_types=1);

namespace Core;

use Exceptions\ConfigurationException;
use Exceptions\StorageException;
use PDO;
use PDOException;

class Database
{
    private PDO $connection;

    public function __construct(array $config)
    {
        try {
            $this->validateConfiguration($config);
            $this->createConnection($config);
        } catch (PDOException $e) {
            throw new StorageException('Connection error');
        }
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }

    private function createConnection(array $config): void
    {
        $dsn = "mysql:dbname={$config['dbname']};host={$config['host']}";
        $this->connection = new PDO(
            $dsn,
            $config['user'],
            $config['password']
        );
    }

    private function validateConfiguration(array $config): void
    {
        if (
            empty($config['host'])
            || empty($config['dbname'])
            || empty($config['user'])
            //|| empty ($config['password'])
        ) {
            throw new ConfigurationException('Configuration error');
        }
    }
}