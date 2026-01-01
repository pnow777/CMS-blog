<?php

declare(strict_types=1);

namespace Core;

class Route
{
    private const ADMIN_CONTROLLER = 'admin';
    private const HOME_CONTROLLER = 'home';
    private Request $request;
    private array $config;

    public function __construct(array $config)
    {
        $this->request = new Request($_GET, $_POST, $_SERVER, $_FILES);
        $this->config = $config;   
    }

    public function dispatch(): void
    {
        $this->parseFriendlyUrl();
        $controllerName = $this->request->getParam('controller');
        $session = new Session();

        if (!$controllerName) {
            if ($session->isAdmin() && !$this->request->getBaseUrl()) {
                $this->redirect(
                    [
                        'controller' => 'admin',
                        'action' => 'dashboard'
                    ]    
                ); 
            } else { 
                $controllerName = self::HOME_CONTROLLER;
            }
    }
    
        $controllerClass = '\\Controllers\\' . ucfirst($controllerName) . 'Controller';

        if (!class_exists($controllerClass)) {
            if ($session->isAdmin()) {
                $controllerClass = '\\Controllers\\' . ucfirst(self::ADMIN_CONTROLLER) . 'Controller';
            } else {
                $controllerClass = '\\Controllers\\' . ucfirst(self::HOME_CONTROLLER) . 'Controller';
            }
        }
 
        $controller = new $controllerClass($this->request, $this->config);
        $controller->run();
    }

    private function redirect(array $params): void
    {
       Redirect::redirect($params);
    }

    private function parseFriendlyUrl(): void 
    {
        $path = $this->request->getPath();
        
        if (!$path) {
            return;
        }

        if ($this->request->getParam('controller') === 'search') {
            return;
        }

        $parts = explode('/', trim($path, '/'));

        if (count($parts) !== 2) {
            $this->notFound();
            return;
        }

        [$first, $second] = $parts;
        $action = ($second === 'list') ? 'list' : 'show';
        
        switch($first) {
            case 'tag':
            case 'category':
            case 'post':
                $this->request->setGetParam('controller', $first);
                $this->request->setGetParam('action', $action); 
                if ($action === 'show') {
                    $this->request->setGetParam('slug', $second);
                }
                return;
        }

        $this->notFound();
    }

    private function notFound(): void
    {
        $this->request->setGetParam('controller', 'home');
        $this->request->setGetParam('action', 'notFound');
    }
}
    
    
    