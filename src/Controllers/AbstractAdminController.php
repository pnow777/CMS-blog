<?php

declare(strict_types=1);

namespace Controllers;

use Core\Request;

abstract class AbstractAdminController extends AbstractController
{
    public function __construct(Request $request, array $config)
    {
        parent::__construct($request, $config);
        $this->checkAdmin();
    }

    private const PUBLIC_ACTIONS = ['login'];

    private function checkAdmin(): void
    {
        $currentAction = $this->request->getParam('action');

        if (in_array($currentAction, self::PUBLIC_ACTIONS, true)) {
            return;
        }
        
        if (!$this->isAdmin()) {
            $this->redirect(
                [
                    'controller' => 'admin',
                    'action' => 'login'
                ]
            );
        }
    }    
}