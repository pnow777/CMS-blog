<?php

declare(strict_types=1);

namespace Controllers;

use Core\Request;
use Models\CategoryModel;
use Models\EntryModel;
use Models\TagModel;

abstract class AbstractFrontController extends AbstractController
{
    private CategoryModel $categoryModel;
    private TagModel $tagModel;
    private EntryModel $entryModel;

    public function __construct(Request $request, array $config)
    {
        parent::__construct($request, $config);
        $this->categoryModel = new CategoryModel($this->database);
        $this->tagModel = new TagModel($this->database);
        $this->entryModel = new EntryModel($this->database);
        $this->setGlobalTaxonomies();
        $this->setGlobalData();
        $this->getBaseUrl();
    }

    private function getBaseUrl()
    {
        $baseUrl = $this->request->getBaseUrl();
        $this->view->setGlobal('baseUrl', $baseUrl);
    }

    private function setGlobalTaxonomies(): void
    {
        $categories = $this->categoryModel->listAll();
        $tags = $this->tagModel->listAll();

        $this->view->setGlobal('categories', $categories);
        $this->view->setGlobal('tags', $tags);        
    }
    
    private function setGlobalData(): void
    {
        $heading = $this->settingsModel->get('heading')['heading'] ?? '';
        $description = $this->settingsModel->get('description')['description'] ?? '';     

        $this->view->setGlobal('siteHeading', $heading);
        $this->view->setGlobal('siteDescription', $description);
    }
}