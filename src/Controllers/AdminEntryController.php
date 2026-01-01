<?php

declare(strict_types=1);

namespace Controllers;

use Core\FileUploader;
use Core\Request;
use Models\CategoryModel;
use Models\EntryModel;
use Models\TagModel;

class AdminEntryController extends AbstractAdminController
{
    private EntryModel $entryModel;
    private CategoryModel $categoryModel;
    private TagModel $tagModel;
    
    public function __construct(Request $request, array $config)
    {
        parent::__construct($request, $config);
        $this->entryModel = new EntryModel($this->database);
        $this->categoryModel = new CategoryModel($this->database);
        $this->tagModel = new TagModel($this->database);
    }

    public function create(): void
    {
        if ($this->request->isPost()) {

            $uploader = new FileUploader();
            $fileName = $uploader->upload($this->request->getFileParam('image'));
            $params = [
                'title' => $this->request->postParam('title'),
                'content' => $this->request->postParam('content'),
                'date' => $this->request->postParam('date') . ' ' . date('H:i:s'),
                'fileName' => $fileName,
                'category' => $this->request->postParam('category'),
                'tags' => $this->request->postParam('tags', []),
                'metaTitle' => $this->request->postParam('metaTitle'),
                'metaDescription'=> $this->request->postParam('metaDescription'),
                'slug' => $this->request->postParam('slug')
            ];    
            

            $add = $this->entryModel->add($params);
        
            if (!empty($params['tags'])) {
                $this->entryModel->attachTags($add, $params['tags']);
            }
            
            $this->redirect(
                [
                    'controller' => 'adminEntry',
                    'action' => 'list',
                    'success' => 'create'
                ]
            );
        }

        $this->view->render('admin', 'entry/create',
        [
          'error' => $this->request->getParam('error'),
          'category' => $this->categoryModel->getIdNamePairs(),
          'tags' => $this->tagModel->getIdNamePairs(),
          'metaTitle' => 'Add entry'
        ]
      );
    }

    public function list(): void
    {
        $entries = $this->entryModel->count();
        $number = (int) $this->request->getParam('page', '1');
        $size = (int) $this->request->getParam('size', '10');

        if (!in_array($size, [5, 10, 15])) {
            $size = 10;
        }


        $list = $this->entryModel->list($number, $size);

        if (!$list) {
            $message = 'No entries to display';
        }
        
        $this->view->render('admin', 'entry/list',
            [
                'list' => $list,
                'success' => $this->request->getParam('success'),
                'message' => $message ?? null,
                'page' => [
                    'number' => $number,
                    'size' => $size,
                    'pages' => ceil($entries / $size)
                ],
                'metaTitle' => 'List of entries'
            ]
        );
    }

    public function delete(): void
    {
        if ($this->request->isPost()) {
            $id = (int) $this->request->postParam('id');
            $delete = $this->entryModel->delete($id);
            $this->redirect(
                [
                    'controller' => 'adminEntry',
                    'action' => 'list',
                    'success' => 'delete'
                ]
                );
        }

        $this->view->render('admin', 'entry/delete',
            [
               'entry' => $this->getEntry(),
               'metaTitle' => 'Delete entry'
            ]
        );
    }

    public function edit(): void
    {
        if ($this->request->isPost()) {
            $id = (int) $this->request->postParam('id');
            $uploader = new FileUploader();

            if (!empty($this->request->getFileParam('image')['name'])) {
              $fileName = $uploader->upload($this->request->getFileParam('image'));
            } else {
              $fileName = $this->request->postParam('oldImage');
            }
             
            $params = [
                'title' => $this->request->postParam('title'),
                'content' => $this->request->postParam('content'),
                'date' => $this->request->postParam('date') . ' ' . date('H:i:s'),
                'fileName' => $fileName,
                'category' => $this->request->postParam('category'),
                'tags' => $this->request->postParam('tags', []),
                'metaTitle' => $this->request->postParam('metaTitle'),
                'metaDescription'=> $this->request->postParam('metaDescription')
            ];
            
            $edit = $this->entryModel->update($id, $params);
            $this->redirect(
                [
                    'controller' => 'adminEntry',
                    'action' => 'list',
                    'success' => 'edit'
                ]
            );
        }

        $entryId = (int) $this->request->getParam('id');
        if (!$entryId) {
          $this->redirect(
            [
                'controller' => 'admin',
                'error' => 'missingid'
            ]
          );
        }

        $this->view->render('admin', 'entry/edit', 
        [
          'entry' => $this->getEntry(),
          'category' => $this->categoryModel->getIdNamePairs(),
          'selectedTags' => $this->entryModel->getSelectedTags($entryId),
          'tags' => $this->tagModel->getIdNamePairs(),
          'metaTitle' => 'Edit entry'
        ]
        );
    }

    public function show(): void
    {
        $this->view->render('admin', 'entry/show', 
        [
          'entry' => $this->getEntry(),
          'metaTitle' => 'Show entry'
        ]
        );
    }

    private function getEntry(): array
    {
        $entryId = (int) $this->request->getParam('id');
        if (!$entryId) {
          $this->redirect(
            [
                'controller' => 'admin',
                'error' => 'missingid'
            ]
          );
        }
        return $this->entryModel->get($entryId);
    }
}