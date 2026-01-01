<?php

declare(strict_types=1);

namespace Controllers;

use Core\Redirect;
use Core\Request;
use Exceptions\NotFoundException;
use Models\CategoryModel;

class CategoryController extends AbstractFrontController
{    
    private CategoryModel $categoryModel;
    
    public function __construct(Request $request, array $config)
    {
        parent::__construct($request, $config);
        $this->categoryModel = new CategoryModel($this->database);
    }

    public function list(): void
    {
        $categories = $this->categoryModel->count();
        $number = (int) $this->request->getParam('page', '1');
        $size = (int) $this->request->getParam('size', '10');

        if (!in_array($size, [5, 10, 15])) {
            $size = 10;
        }  
        
        $list = $this->categoryModel->list($number, $size);

        if (!$list) {
            throw new NotFoundException('No categories found');
        }        

        $this->view->render('category', 'list',
            [
              'success' => $this->request->getParam('success'),
              'list'=> $list,
              'page' => [
                    'number' => $number,
                    'size' => $size,
                    'pages' => ceil($categories / $size)
              ],
              'metaTags' => [
                    'meta_title' => 'Article categories'
               ]
            ]
        );
    }

    public function show(): void
    {
        $slug = $this->getSlug();

        $count = $this->categoryModel->countEntriesBySlug($slug);
        $number = (int) $this->request->getParam('page', '1');
        $size = (int) $this->request->getParam('size', '10');

        if (!in_array($size, [5, 10, 15])) {
            $size = 10;
        }  

        $getEntriesBySlug = $this->categoryModel->getEntriesBySlug($slug, $number, $size);
        
        $this->view->render('category', 'show',
        [
            'category' => $this->getCategory(),
            'page' => [
                'number' => $number,
                'size' => $size,
                'pages' => ceil((int) $count / $size)
            ],
            'entries' => $getEntriesBySlug,
            'metaTags' => $this->categoryModel->getMetaTags($slug)
        ]
        );
    }

    private function getCategory(): array
    {
        $slug = $this->getSlug();
        return $this->categoryModel->getBySlug($slug);
    }

    private function getSlug(): string
    {
        $slug = $this->request->getParam('slug');

        if (!$slug) {
            Redirect::redirectNoParams('/');
        }

        return $slug;
    }
}