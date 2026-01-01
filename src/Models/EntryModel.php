<?php

declare(strict_types=1);

namespace Models;

use Core\Model;
use Exceptions\NotFoundException;
use Exceptions\StorageException;
use PDO;
use Throwable;

class EntryModel extends Model
{
    public function generateSlug(string $title): string
    {
        $title = strtr($title, [
            'ą'=>'a','ć'=>'c','ę'=>'e','ł'=>'l','ń'=>'n',
            'ó'=>'o','ś'=>'s','ż'=>'z','ź'=>'z',
            'Ą'=>'A','Ć'=>'C','Ę'=>'E','Ł'=>'L','Ń'=>'N',
            'Ó'=>'O','Ś'=>'S','Ż'=>'Z','Ź'=>'Z',
        ]);

        $title = mb_strtolower($title, 'UTF-8');
        $title = preg_replace('/[^a-z0-9]+/u', '-', $title);
        $title = trim($title, '-');

        return $title;
    }

    public function add(array $data): int 
    {
        try {
            if (
                empty(trim($data['title']))
                || empty(trim($data['content']))
                || empty($data['date'])
                || empty($data['fileName'])
                || empty($data['category'])
            ) {
                throw new StorageException('Complete the required fields');
            }

            $data['slug'] = (empty($data['slug'])) ?
            $this->generateSlug($data['title']) :
            $this->generateSlug($data['slug']);

            if ($this->slugExisting($data['slug'])) {
                throw new StorageException('Set a unique slug');
            }

            $title = $this->connection()->quote($data['title']);
            $content = $this->connection()->quote($data['content']);
            $created = $this->connection()->quote($data['date']);
            $image = $this->connection()->quote($data['fileName']);
            $category = $this->connection()->quote($data['category']);
            $metaTitle = $this->connection()->quote($data['metaTitle']);
            $metaDescription = $this->connection()->quote($data['metaDescription']);
            $slug = $this->connection()->quote($data['slug']);

            $query = "
                INSERT INTO entries(title, content, created,
                file_name, category_id, meta_title, meta_description, slug)
                VALUES($title, $content, $created, $image,
                $category, $metaTitle, $metaDescription, $slug)
            ";

            $this->connection()->exec($query);
            return (int) $this->connection()->lastInsertId();
        } catch (StorageException $e) {
            throw $e;
        } catch (Throwable $e) {
            throw new StorageException('Failed to add entry');
        }
    } 
    
    public function list(int $number, int $size): array
    {
        try {
            $limit = $size;
            $offset = ($number - 1) * $size;    
            $query = "
                SELECT e.id, e.title, e.created,
                e.file_name, e.slug,
                c.name AS category_name
                FROM entries e
                LEFT JOIN categories c ON c.id = e.category_id
                ORDER BY created desc
                LIMIT $offset, $limit
            ";

            $result = $this->connection()->query($query);
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable) {
            throw new StorageException('Failed to download the list of entries');
        }
    }    

    public function get(int $id): array
    {
        try {
            $query = "SELECT e.*,
            c.name AS category_name
            FROM entries e
            LEFT JOIN categories c ON c.id = e.category_id
            WHERE e.id = $id";

            $result = $this->connection()->query($query);
            $entry = $result->fetch(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Failed to download entry'); 
        }

        if (!$entry) {
            throw new NotFoundException("No entry with id: $id found");
        }

        return $entry;
    }


    public function getBySlug(string $slug): array
    {
        try {
            $slug = $this->connection()->quote($slug);
            $query = "SELECT e.*,
            c.name AS category_name
            FROM entries e
            LEFT JOIN categories c ON c.id = e.category_id
            WHERE e.slug = $slug";

            $result = $this->connection()->query($query);
            $entry = $result->fetch(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Failed to download entry'); 
        }

        if (!$entry) {
            throw new NotFoundException("No entry found");
        }

        return $entry;
    }

    public function delete(int $id): void
    {
        $this->checkExisting($id);
        try {
            $query = "DELETE FROM entries WHERE id = $id LIMIT 1";
            $this->connection()->exec($query);
        } catch (Throwable $e) {
            throw new StorageException('Failed to delete entry');
        }
    }    

    public function update(int $id, array $data): void
    {
        $this->checkExisting($id);
        try {
            if (
                empty(trim($data['title']))
                || empty(trim($data['content']))
                || empty($data['date'])
                || empty($data['fileName'])
                || empty($data['category'])
            ) {
                throw new StorageException('Complete the missing fields');
            }
            $title = $this->connection()->quote($data['title']);
            $content = $this->connection()->quote($data['content']);
            $created = $this->connection()->quote($data['date']);
            $fileName = $this->connection()->quote($data['fileName']);
            $category = $this->connection()->quote($data['category']);
            $metaTitle = $this->connection()->quote($data['metaTitle']);
            $metaDescription = $this->connection()->quote($data['metaDescription']);         
            
            $query = "
                UPDATE entries SET title = $title,
                content = $content, created = $created, file_name = $fileName,
                category_id = $category, meta_title = $metaTitle,
                meta_description = $metaDescription
                WHERE id = $id
            ";
            $this->connection()->exec($query);

            $queryTags = "DELETE FROM entry_tags WHERE entry_id = $id";
                    
            $this->connection()->exec($queryTags);
            
            if(!empty($data['tags'])) {
                $this->attachTags($id, $data['tags']);
            }

        } catch (Throwable) {
            throw new StorageException('Failed to update entry');
          }
    }
    
    public function count(): int
    {   
        try {
            $query = "SELECT count(*) as total FROM entries";
            $result = $this->connection()->query($query);
            $count = $result->fetch(PDO::FETCH_ASSOC);
            
            if ($count === false) {
                throw new StorageException('Error when trying to retrieve the number of entries');
            }

            return (int) $count['total'];
        } catch (Throwable $e) {
            throw new StorageException('Failed to get the number of entries');
        }
    }

    public function checkExisting(int $id): void
    {
        $checkQuery = "SELECT COUNT(*) FROM entries WHERE id = $id";
        $result = $this->connection()->query($checkQuery)->fetchColumn();

        if ((int) $result === 0) {
            throw new StorageException('Such an entry does not exist!');
        }
    }

    public function attachTags(int $entryId, array $tags): void
    {
        try {
            foreach ($tags as $tag) {
                $tagId = (int) $tag;
                $query = "INSERT INTO entry_tags(entry_id, tag_id) VALUES($entryId, $tagId)";
                $this->connection()->exec($query);
            }
        } catch (Throwable $e) {
            throw new StorageException('Could not assign tags to the entry');
        }
    }

    public function getSelectedTags(int $id): array
    {
        try {
            $query = "SELECT tag_id FROM entry_tags WHERE entry_id = $id";
            $result = $this->connection()->query($query);
            return $result->fetchAll(PDO::FETCH_COLUMN);
        } catch (Throwable $e) {
            throw new StorageException('Failed to retrieve assigned tags');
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
                SELECT title, slug, id FROM entries
                WHERE title LIKE $q
                ORDER BY created DESC
                LIMIT 50
            ";

            $result = $this->connection()->query($query);
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Could not find entries');
        }
    }

    public function getMetaTags(string $slug): array
    {
        try {
            $slug = $this->connection()->quote($slug);
            $query = "
                SELECT meta_title, meta_description FROM entries WHERE slug = $slug
            ";
            $result = $this->connection()->query($query);
            $meta = $result->fetch(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            throw new StorageException('Failed to retrieve post metadata');
        }

        if (empty($meta['meta_title'])) {
             $query = "
                SELECT title AS meta_title, meta_description FROM entries WHERE slug = $slug
            ";
            $result = $this->connection()->query($query);
            $meta = $result->fetch(PDO::FETCH_ASSOC);
        }
        
        return $meta;
    }

    private function slugExisting(string $slug): bool
    {
        try {
            $slug = $this->connection()->quote($slug);
            $query = "SELECT COUNT(*) FROM entries WHERE slug = $slug";
            $result = $this->connection()->query($query);
            return $result->fetchColumn() > 0;
        } catch (Throwable $e) {
            throw new StorageException('Failed to retrieve duplication information');
        }
    }
}