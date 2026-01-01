<?php

declare(strict_types=1);

namespace Controllers;

use Core\Database;
use Core\Redirect;
use Core\Request;
use Core\Session;
use Core\View;
use Exceptions\ConfigurationException;
use Exceptions\NotFoundException;
use Exceptions\StorageException;
use Models\SettingsModel;

abstract class AbstractController
{
    protected const ADMIN_DEFAULT_ACTION = 'dashboard';
    protected const PUBLIC_DEFAULT_ACTION = 'index';

    protected View $view;
    protected Request $request;
    protected Session $session;
    protected SettingsModel $settingsModel;
    protected Database $database;
    protected ?array $config = null;

    public function __construct(Request $request, ?array $config = null)
    {

        $this->request = $request; 

        if (empty($config['db'])) {
            throw new ConfigurationException('Configuration error');
        }

       if ($config) {
            $this->config = $config;
        }

        $this->initializeCore();
        $this->setGlobalSettings();
        $this->setGlobalUser();
    }

    public function run(): void
    {
        try {
            $action = $this->action();

            if (!method_exists($this, $action)) {
                if ($this->isAdmin()) {
                    $this->redirect(
                        [
                            'controller' => 'admin',
                            'action' => 'dashboard'
                        ]    
                    );
                }
            }

            $this->$action();

        } catch (NotFoundException $e) {
            if ($this->isAdmin() &&
                str_contains($this->request->getParam('controller'), 'admin')
            ) {
                $this->handleException($e->getMessage());
            } else {
                http_response_code(404);
                $this->view->render('home', '404', ['message' => $e->getMessage()]);
                exit;
            }
        } catch (StorageException $e) {  
            $this->handleException($e->getMessage());
        }
    }

    protected function redirect(array $params): void
    {
        Redirect::redirect($params);
    }

    protected function isAdmin(): bool
    {
        return $this->session->isAdmin();
    }

    private function initializeCore(): void
    {
        $this->view = new View;
        $this->session = new Session();
        $this->database = new Database($this->config['db']);
        $this->settingsModel = new SettingsModel($this->database);
    }

    private function setGlobalUser(): void
    {
        $this->view->setGlobal('isAdmin', $this->isAdmin());
    }

    private function setGlobalSettings(): void
    {
        $siteName = $this->settingsModel->get('site')['site'] ?? '';
        $siteLogo = $this->settingsModel->get('logo')['logo'] ?? '';

        $this->view->setGlobal('siteName', $siteName);
        $this->view->setGlobal('siteLogo', $siteLogo);
    }

    private function action(): string
    {
        $controllerName = strtolower($this->request->getParam('controller', ''));
        $defaultAction = str_starts_with($controllerName, 'admin')
        ? self::ADMIN_DEFAULT_ACTION
        : self::PUBLIC_DEFAULT_ACTION;
        
        return $this->request->getParam('action', $defaultAction);
    }

    private function handleException(string $message): void
    {
        if ($this->request->getParam('controller') === 'search') {
            $this->view->render('home', 'error', ['message' => $message]);
            exit;
        }

        $template = $this->isAdmin() ? 'admin' : 'home';
        $this->view->render($template, 'error', ['message' => $message]);
    }
}