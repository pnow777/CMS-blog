<?php

declare(strict_types=1);

namespace Controllers;

use Core\Request;
use Models\EntryModel;

class HomeController extends AbstractFrontController
{    
    private EntryModel $entryModel;
    
    public function __construct(Request $request, array $config)
    {
        parent::__construct($request, $config);
        $this->entryModel = new EntryModel($this->database);
    }

    public function index(): void
    {
        $number = (int) $this->request->getParam('page', '1');
        $size = (int) $this->request->getParam('size', '5');
        $list = $this->entryModel->list($number, $size);

        $this->view->render('home', 'index',
            [
                'list' => $list,
                'metaTags' => [
                    'meta_title' => 'Home'
                ]
            ]
        );
    }

    public function dashboard()
    {
        $this->notFound();
    }

    public function notFound(): void
    {
        http_response_code(404);
        $this->view->render('home', 'error', [
            'message' => 'Page not found'
        ]);
    }    
}