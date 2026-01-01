<?php

declare(strict_types=1);

namespace Controllers;

use Core\Request;
use Models\UserModel;

class AdminController extends AbstractAdminController
{    
    private UserModel $userModel;
    
    public function __construct(Request $request, array $config)
    {
        parent::__construct($request, $config);
        $this->userModel = new UserModel($this->database);
    }

    public function login(): void
    {
        $adminParams = [
            'login' => $this->request->postParam('login'),
            'password' => $this->request->postParam('password'),
            'getLogin' => $this->userModel->get()['login'],
            'getPassword' => $this->userModel->get()['password']
        ];
       
        if ($this->request->isPost()) {
            if ($adminParams['login'] === $adminParams['getLogin']
                && password_verify($adminParams['password'],
                $adminParams['getPassword'])) {
                $this->session->loginAdmin();
            } else {
                $this->redirect(
                    [
                        'controller' => 'admin',
                        'action' => 'login',
                        'error' => 'message'
                    ]
                ); 
            }
        }

        if ($this->request->getParam('error') === 'message') {
            $information = true;
        }

        $params = [
            'information' => $information ?? false
        ];

        if ($this->isAdmin()) {
            $this->redirect(
                [
                    'controller' => 'admin',
                    'action' => 'dashboard'
                ]    
            );
        }

        $this->view->render('admin', 'login', $params);
    }

    public function logout(): void
    {
        $this->session->removeSession('admin_logged');
        $this->redirect(
            [
                'controller' => 'admin',
                'action' => 'login'
            ]
        );
    }

    public function dashboard(): void
    {
        $this->view->render('admin', 'dashboard',
        [
          'error' => $this->request->getParam('error')
        ]
      );
    }
}