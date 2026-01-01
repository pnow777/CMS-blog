<?php

declare(strict_types=1);

namespace Controllers;

use Core\Request;
use Exceptions\NotFoundException;
use Models\TagModel;

class AdminTagController extends AbstractAdminController
{
    private TagModel $tagModel;
    
    public function __construct(Request $request, array $config)
    {
        parent::__construct($request, $config);
        $this->tagModel = new TagModel($this->database);
    }

    public function list(): void
    {
        $tags = $this->tagModel->count();
        $number = (int) $this->request->getParam('page', '1');
        $size = (int) $this->request->getParam('size', '10');

        if (!in_array($size, [5, 10, 15])) {
            $size = 10;
        }

        $list = $this->tagModel->list($number, $size);

        if (!$list) {
            throw new NotFoundException('No tags found');
        }

        $this->view->render('admin', 'tag/list',
            [
              'success' => $this->request->getParam('success'),
              'list'=> $list,
              'page' => [
                    'number' => $number,
                    'size' => $size,
                    'pages' => ceil($tags / $size)
              ],
              'metaTitle' => 'Tag list'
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

            $add = $this->tagModel->add($params);
            $this->redirect(
                [
                    'controller' => 'adminTag',
                    'action' => 'list',
                    'success' => 'create'
                ]
            );
        }

        $this->view->render('admin', 'tag/create',
            [
                'metaTitle' => 'Add tag'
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
            
            $edit = $this->tagModel->update($id, $params);
            $this->redirect(
                [
                    'controller' => 'adminTag',
                    'action' => 'list',
                    'success' => 'edit'
                ]
            );
        }

        $this->view->render('admin', 'tag/edit', 
        [
          'tag' => $this->getTag(),
          'metaTitle' => 'Edit tag'
        ]
        );
    }

    public function show(): void
    {
        $tagId = (int) $this->request->getParam('id');
        if (!$tagId) {
            $this->redirect(
            [
                'controller' => 'admin',
                'error' => 'missingid'
            ]
            );
        }
        $this->view->render('admin', 'tag/show',
        [
            'tag' => $this->getTag(),
            'entries' => $this->tagModel->getEntries($tagId),
            'metaTitle' => 'Tag show'
        ]
        );
    }

    public function delete(): void
    {
        if ($this->request->isPost()) {
            $id = (int) $this->request->postParam('id');
            $delete = $this->tagModel->delete($id);
            $this->redirect(
                [
                    'controller' => 'adminTag',
                    'action' => 'list',
                    'success' => 'delete'
                ]
                );
        }

        $this->view->render('admin', 'tag/delete',
            [
               'tag' => $this->getTag(),
               'metaTitle' => 'Delete tag'
            ]
        );
    }

    private function getTag(): array
    {
        $tagId = (int) $this->request->getParam('id');
        if (!$tagId) {
            $this->redirect(
                [
                    'controller' => 'admin',
                    'error' => 'missingid'
                ]
            );
        }
        return $this->tagModel->get($tagId);
    }
}