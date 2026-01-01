<?php

declare(strict_types=1);

namespace Controllers;

use Core\Redirect;
use Core\Request;
use Models\EntryModel;

class PostController extends AbstractFrontController
{
    private EntryModel $entryModel;

    public function __construct(Request $request, array $config)
    {
        parent::__construct($request, $config);
        $this->entryModel = new EntryModel($this->database);
    }
    
    public function show(): void
    {
        $slug = $this->getSlug(); 
        $this->view->render('post', 'show',
        [
            'entry' => $this->getEntry(),
            'metaTags' => $this->entryModel->getMetaTags($slug)
        ]);
    } 
    
    private function getEntry(): array
    {
        $slug = $this->getSlug(); 
        return $this->entryModel->getBySlug($slug);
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