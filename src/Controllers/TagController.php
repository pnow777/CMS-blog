<?php

declare(strict_types=1);

namespace Controllers;

use Core\Redirect;
use Core\Request;
use Exceptions\NotFoundException;
use Models\TagModel;

class TagController extends AbstractFrontController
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


        $this->view->render('tag', 'list',
            [
              'success' => $this->request->getParam('success'),
              'list'=> $list,
              'page' => [
                    'number' => $number,
                    'size' => $size,
                    'pages' => ceil($tags / $size)
              ],
              'metaTags' => [
                    'meta_title' => 'Article tags'
               ]   
            ]
        );
    }

    public function show(): void
    {
        $slug = $this->getSlug();
        
        $count = $this->tagModel->countEntriesBySlug($slug);
        $number = (int) $this->request->getParam('page', '1');
        $size = (int) $this->request->getParam('size', '10');

        if (!in_array($size, [5, 10, 15])) {
            $size = 10;
        }  

        $getEntriesBySlug = $this->tagModel->getEntriesBySlug($slug, $number, $size);
                
        $this->view->render('tag', 'show',
        [
            'tag' => $this->getTag(),
            'page' => [
                'number' => $number,
                'size' => $size,
                'pages' => ceil((int) $count / $size)
            ],
            'entries' => $getEntriesBySlug,
            'metaTags' => $this->tagModel->getMetaTags($slug)
        ]
        );
    }

    private function getTag(): array
    {
        $slug = $this->getSlug();
        return $this->tagModel->getBySlug($slug);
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