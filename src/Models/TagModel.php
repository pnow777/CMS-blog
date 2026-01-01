<?php

declare(strict_types=1);

namespace Models;

use Core\Model;
use Exceptions\NotFoundException;
use Exceptions\StorageException;
use PDO;
use Throwable;

class TagModel extends Model
{
    public function add(array $data): void
    {
        if (
            empty(trim($data['name']))
            || empty(trim($data['slug']))
        ) {
            throw new StorageException('Complete the missing tag fields');
        }
        
        try { 
            $name = $this->connection()->quote($data['name']);
            $slug = $this->connection()->quote($data['slug']);
            $query = "INSERT INTO tags(name, slug) VALUES ($name, $slug)";
            $this->connection()->exec($query);
        } catch (Throwable $e) {
            throw new StorageException('Failed to create tag');
        }
    }

    public function list(int $number, int $size): array
    {
        try {
            $limit = $size;
            $offset = ($number - 1) * $size;    
            $query = "
                SELECT id, name, slug FROM tags
                ORDER BY id ASC
                LIMIT $offset, $limit
            ";
            $result = $this->connection()->query($query);
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Failed to fetch category list');
        }
    }

    public function listAll(): array
    {
        try {
            $query = "SELECT id, name, slug FROM tags ORDER BY id ASC";
            $result = $this->connection()->query($query);
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Failed to fetch category list');
        }
    }

    public function get(int $id): array
    {
        try {
            $query = "SELECT id, name, slug FROM tags WHERE id = $id";
            $result = $this->connection()->query($query);
            $entry = $result->fetch(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Failed to fetch tag');
        }

        if (!$entry) {
            throw new NotFoundException("Tag with id: $id not found");
        }

        return $entry;
    }

    public function delete(int $id): void
    {
        $this->checkExisting($id);
        try {
            $query = "DELETE FROM tags WHERE id = $id LIMIT 1";
            $this->connection()->exec($query);
        } catch (Throwable $e) {
            throw new StorageException('Could not remove tag');
        }
    }
    
    public function update(int $id, array $data): void
    {
        $this->checkExisting($id);
        try {
            if (
                empty(trim($data['name']))
                || empty(trim($data['slug']))
            ) {
                throw new StorageException('Complete the missing fields');
            }
            $name = $this->connection()->quote($data['name']);
            $slug = $this->connection()->quote($data['slug']);
            $query = "UPDATE tags SET name = $name, slug = $slug WHERE id = $id";
            $this->connection()->exec($query);
        } catch (Throwable $e) {
            throw new StorageException('Failed to update tag');
          }
    }

    public function getIdNamePairs(): array
    {
        try {
            $query = "SELECT id, name FROM tags";
            $result = $this->connection()->query($query);
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Failed to get tag id');
        }
    }

    public function getEntries(int $id): array
    {
        try {
            $query = "
                SELECT e.id, e.title, e.created FROM entries e
                INNER JOIN entry_tags t ON
                e.id = t.entry_id
                WHERE t.tag_id = $id
            ";
            $result = $this->connection()->query($query);
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Failed to fetch tag entries');
        }
    }

    public function getEntriesBySlug(string $slug, int $number, int $size): array
    {
        try {
            $limit = $size;
            $offset = ($number - 1) * $size;    
            $slug = $this->connection()->quote($slug);
            $query = "
                SELECT e.id, e.title, e.created, e.slug FROM entries e
                INNER JOIN entry_tags et ON
                e.id = et.entry_id
                INNER JOIN tags t ON t.id = et.tag_id
                WHERE t.slug = $slug
                LIMIT $offset, $limit
            ";
            $result = $this->connection()->query($query);
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Failed to fetch tag entries');
        }
    }

    public function countEntriesBySlug(string $slug): int
    {
        try {
            $slug = $this->connection()->quote($slug);
            $query = "
                SELECT COUNT(*) as total FROM entries e
                INNER JOIN entry_tags et ON
                e.id = et.entry_id
                INNER JOIN tags t ON t.id = et.tag_id
                WHERE t.slug = $slug
            ";
            $result = $this->connection()->query($query);
            $count = $result->fetch(PDO::FETCH_ASSOC);
            
            if ($count === false) {
                throw new StorageException('Error when trying to get the number of entries');
            }

            return (int) $count['total'];

        } catch (Throwable $e) {
            throw new StorageException('Failed to get entries count');
        }
    }

    public function count(): int
    {   
        try {
            $query = "SELECT count(*) as total FROM tags";
            $result = $this->connection()->query($query);
            $count = $result->fetch(PDO::FETCH_ASSOC);
            
            if ($count === false) {
                throw new StorageException('Error when trying to get the number of tags');
            }

            return (int) $count['total'];

        } catch (Throwable $e) {
            throw new StorageException('Failed to get tag count');
        }
    }

    
    public function checkExisting(int $id): void
    {
        $checkQuery = "SELECT COUNT(*) FROM tags WHERE id = $id";
        $result = $this->connection()->query($checkQuery)->fetchColumn();

        if ((int) $result === 0) {
            throw new StorageException('Such a tag does not exist!');
        }
    }

    public function search(string $q): array
    {
        if (empty(trim($q))) {
            throw new StorageException('Enter a keyword');
        }

        try {
            $q = $this->connection()->quote('%'.$q.'%');
            $query = "
                SELECT name, slug, id FROM tags
                WHERE name LIKE $q
                ORDER BY id DESC
                LIMIT 50
            ";

            $result = $this->connection()->query($query);
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Could not find tags');
        }
    }

    public function getMetaTags(string $slug): array
    {        
        try {
            $slug = $this->connection()->quote($slug);
            $query = "
                SELECT name AS meta_title FROM tags WHERE slug = $slug
            ";
            $result = $this->connection()->query($query);
            return $result->fetch(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Failed to retrieve tag metadata');
        }
    } 
    
    public function getBySlug(string $slug): array
    {
        try {
            $slug = $this->connection()->quote($slug);
            $query = "SELECT id, name, slug FROM tags WHERE slug = $slug";
            $result = $this->connection()->query($query);
            $entry = $result->fetch(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Failed to fetch tag');
        }

        if (!$entry) {
            throw new NotFoundException("Tag not found");
        }

        return $entry;
    }
}