<?php

declare(strict_types=1);

namespace Controllers;

use Core\Request;
use Models\StatisticsModel;

class AdminStatisticsController extends AbstractAdminController
{
    private StatisticsModel $statisticsModel;
    
    public function __construct(Request $request, array $config)
    {  
        parent::__construct($request, $config);
        $this->statisticsModel = new StatisticsModel($this->database);
    }

    public function show(): void
    {
        $this->view->render('admin', 'statistics/show',
        [
            'countEntries' => $this->statisticsModel->getCount('entries'),
            'countCategories' => $this->statisticsModel->getCount('categories'),
            'countTags' => $this->statisticsModel->getCount('tags'),
            'metaTitle' => 'Statistics'
        ]
    );
    }
}