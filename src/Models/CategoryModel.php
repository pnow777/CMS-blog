<?php

declare(strict_types=1);

namespace Models;

use Core\Model;
use Exceptions\NotFoundException;
use Exceptions\StorageException;
use PDO;
use Throwable;

class CategoryModel extends Model
{
    public function add(array $data): void
    {
        if (
            empty(trim($data['name']))
            || empty(trim($data['slug']))
        ) {
            throw new StorageException('Complete the missing category fields');
        }
        
        try { 
            $name = $this->connection()->quote($data['name']);
            $slug = $this->connection()->quote($data['slug']);
            $query = "INSERT INTO categories(name, slug) VALUES ($name, $slug)";
            $this->connection()->exec($query);
        } catch (Throwable $e) {
            throw new StorageException('Failed to create category');
        }
    }

    public function list(int $number, int $size): array
    {
        try {
            $limit = $size;
            $offset = ($number - 1) * $size;   
            $query = "SELECT id, name, slug FROM categories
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
            $query = "SELECT id, name, slug FROM categories ORDER BY id ASC";
            $result = $this->connection()->query($query);
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Failed to fetch category list');
        }
    }

    public function get(int $id): array
    {
        try {
            $query = "SELECT id, name, slug FROM categories WHERE id = $id";
            $result = $this->connection()->query($query);
            $entry = $result->fetch(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Failed to load category');
        }

        if (!$entry) {
            throw new NotFoundException("No category with id: $id");
        }

        return $entry;
    }

    public function delete(int $id): void
    {
        $this->checkExisting($id);
        try {
            $query = "DELETE FROM categories WHERE id = $id LIMIT 1";
            $this->connection()->exec($query);
        } catch (Throwable $e) {
            throw new StorageException('Failed to delete category');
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
            $query = "UPDATE categories SET name = $name, slug = $slug WHERE id = $id";
            $this->connection()->exec($query);
        } catch (Throwable) {
            throw new StorageException('Failed to update category');
          }
    }

    public function getIdNamePairs(): array
    {
        try {
            $query = "SELECT id, name FROM categories";
            $result = $this->connection()->query($query);
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Failed to get category id');
        }
    }

    public function getEntries(int $id): array
    {
        try {
            $query = "
                SELECT e.id, e.title, e.created, e.file_name FROM entries e
                INNER JOIN categories c ON
                e.category_id = c.id
                WHERE c.id = $id
            ";
            $result = $this->connection()->query($query);
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Failed to download category entries');
        }
    }

    public function getEntriesBySlug(string $slug, int $number, int $size): array
    {
        try {
            $slug = $this->connection()->quote($slug);
            $limit = $size;
            $offset = ($number - 1) * $size;    
            $query = "
                SELECT e.id, e.title, e.created,
                e.file_name, e.slug
                FROM entries e
                INNER JOIN categories c ON
                e.category_id = c.id
                WHERE c.slug = $slug
                LIMIT $offset, $limit
            ";
            $result = $this->connection()->query($query);
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Failed to download category entries');
        }
    }

    public function countEntriesBySlug(string $slug): int
    {   
        try {
                $slug = $this->connection()->quote($slug);
                $query = "
                SELECT COUNT(*) as total
                FROM entries e
                INNER JOIN categories c ON
                e.category_id = c.id
                WHERE c.slug = $slug
            ";
            $result = $this->connection()->query($query);
            $count = $result->fetch(PDO::FETCH_ASSOC);
            
            if ($count === false) {
                throw new StorageException('Error when trying to retrieve the number of entries');
            }

            return (int) $count['total'];

        } catch (Throwable $e) {
            throw new StorageException('Failed to get entries count');
        }
    }   

    public function count(): int
    {   
        try {
            $query = "SELECT count(*) as total FROM categories";
            $result = $this->connection()->query($query);
            $count = $result->fetch(PDO::FETCH_ASSOC);
            
            if ($count === false) {
                throw new StorageException('Error when trying to get the number of categories');
            }

            return (int) $count['total'];

        } catch (Throwable $e) {
            throw new StorageException('Failed to get category count');
        }
    }    

    public function checkExisting(int $id): void
    {
        $checkQuery = "SELECT COUNT(*) FROM categories WHERE id = $id";
        $result = $this->connection()->query($checkQuery)->fetchColumn();

        if ((int) $result === 0) {
            throw new StorageException('Such a category does not exist');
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
                SELECT name, slug, id FROM categories
                WHERE name LIKE $q
                ORDER BY id DESC
                LIMIT 50
            ";

            $result = $this->connection()->query($query);
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Could not find the category');
        }
    }

    public function getMetaTags(string $slug): array
    {
        try {
            $slug = $this->connection()->quote($slug);
            $query = "
                SELECT name AS meta_title FROM categories WHERE slug = $slug
            ";
            $result = $this->connection()->query($query);
            return $result->fetch(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Failed to retrieve category metadata');
        }
    }    

    public function getBySlug(string $slug): array
    {
        try {
            $slug = $this->connection()->quote($slug);
            $query = "SELECT id, name, slug FROM categories WHERE slug = $slug";
            $result = $this->connection()->query($query);
            $entry = $result->fetch(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Failed to fetch category');
        }

        if (!$entry) {
            throw new NotFoundException("Category not found");
        }

        return $entry;
    }

}