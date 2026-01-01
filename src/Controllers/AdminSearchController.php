<?php

declare(strict_types=1);

namespace Controllers;

use Core\Request;
use Models\SearchModel;

class AdminSearchController extends AbstractAdminController
{
    private SearchModel $searchModel;

    public function __construct(Request $request, array $config)
    {  
        parent::__construct($request, $config);
        $this->searchModel = new SearchModel($this->database);
    }
    
    public function list(): void
    {
        $q = $this->request->getParam('q', '');
        $type = $this->request->getParam('type', 'all');

        if (!in_array($type, ['entry', 'category', 'tag'])) {
            $type = 'all';
        }
       
        $searchResult = $this->searchModel->search($q, $type);

        $this->view->render('admin', 'search/list',
        [
            'results' => $searchResult,
            'q' => $q,
            'type' => $type,
            'metaTitle' => 'Search results'
        ]
        );
    }
}