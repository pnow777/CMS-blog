<?php

declare(strict_types=1);

namespace Models;

use Core\Database;
use Core\Model;

class SearchModel extends Model
{
    private EntryModel $entryModel;
    private CategoryModel $categoryModel;
    private TagModel $tagModel;

    public function __construct(Database $database)
    {
        parent::__construct($database);
        $this->entryModel = new EntryModel($database);
        $this->categoryModel = new CategoryModel($database);
        $this->tagModel = new TagModel($database);
    }

    public function search(string $query, string $type = 'all'): array
    {
        switch ($type)
        {
            case "entry":
                return [
                    'entries' => $this->entryModel->search($query)
                ];
            break;    
            case "category":
                return [
                    'categories' => $this->categoryModel->search($query)
                ];  
            break;    
            case "tag":
                return [
                    'tags' => $this->tagModel->search($query)
                ]; 
            break;
            default:
                return [
                    'entries' => $this->entryModel->search($query),
                    'categories' => $this->categoryModel->search($query),
                    'tags' => $this->tagModel->search($query)
                ];
        }
    }
}