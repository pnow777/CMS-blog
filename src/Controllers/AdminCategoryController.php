<?php

declare(strict_types=1);

namespace Controllers;

use Core\Request;
use Exceptions\NotFoundException;
use Models\CategoryModel;

class AdminCategoryController extends AbstractAdminController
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


        $this->view->render('admin', 'category/list',
            [
              'success' => $this->request->getParam('success'),
              'list'=> $list,
              'page' => [
                    'number' => $number,
                    'size' => $size,
                    'pages' => ceil($categories / $size)
              ],
              'metaTitle' => 'Category list'
            ]
        );
    }


    public function create(): void
    {
        if ($this->request->isPost()) {
           $params = [
                'name' => $this->request->postParam('name'),
                'slug' => $this->request->postParam('slug')
            ];  

            $add = $this->categoryModel->add($params);
            $this->redirect(
                [
                    'controller' => 'adminCategory',
                    'action' => 'list',
                    'success' => 'create'
                ]
            );
        }

        $this->view->render('admin', 'category/create',
            [
                'metaTitle' => 'Add category'
            ]
        );
    }

    public function edit(): void
    {
        if ($this->request->isPost()) {
            $id = (int) $this->request->postParam('id');
             
            $params = [
                'name' => $this->request->postParam('name'),
                'slug' => $this->request->postParam('slug'),
            ];
            
            $edit = $this->categoryModel->update($id, $params);
            $this->redirect(
                [
                    'controller' => 'adminCategory',
                    'action' => 'list',
                    'success' => 'edit'
                ]
            );
        }

        $this->view->render('admin', 'category/edit', 
        [
          'category' => $this->getCategory(),
          'metaTitle' => 'Edit category'
        ]
        );
    }

    public function show(): void
    {
        $categoryId = (int) $this->request->getParam('id');
        if (!$categoryId) {
            $this->redirect(
            [
                'controller' => 'admin',
                'error' => 'missingid'
            ]
            );
        }
        $this->view->render('admin', 'category/show',
        [
            'category' => $this->getCategory(),
            'entries' => $this->categoryModel->getEntries($categoryId),
            'metaTitle' => 'Category show'
        ]
        );
    }

    public function delete(): void
    {
        if ($this->request->isPost()) {
            $id = (int) $this->request->postParam('id');
            $delete = $this->categoryModel->delete($id);
            $this->redirect(
                [
                    'controller' => 'adminCategory',
                    'action' => 'list',
                    'success' => 'delete'
                ]
                );
        }

        $this->view->render('admin', 'category/delete',
            [
               'category' => $this->getCategory(),
               'metaTitle' => 'Delete category'
            ]
        );
    }

    private function getCategory(): array
    {
        $categoryId = (int) $this->request->getParam('id');
        if (!$categoryId) {
            $this->redirect(
                [
                    'controller' => 'admin',
                    'error' => 'missingid'
                ]
            );
        }
        return $this->categoryModel->get($categoryId);
    }
}