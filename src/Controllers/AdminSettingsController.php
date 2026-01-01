<?php

declare(strict_types=1);

namespace Controllers;

use Core\FileUploader;
use Core\Request;
use Models\SettingsModel;

class AdminSettingsController extends AbstractAdminController
{
    protected SettingsModel $settingsModel;

    public function __construct(Request $request, array $config)
    {
        parent::__construct($request, $config);
        $this->settingsModel = new SettingsModel($this->database);
    }
    
    public function show(): void
    {
        if ($this->request->isPost()) {         
            $type = $this->request->postParam('action_type');
            switch ($type)
            {
                case "site":
                    $siteName = (string) $this->request->postParam('site');
                    $this->settingsModel->add('site', $siteName); 
                break;
                case "logo":
                    $uploader = new FileUploader();
                    $fileName = $uploader->upload($this->request->getFileParam('logo'));
                    $this->settingsModel->add('logo', $fileName);
                break;
                case "heading":
                    $heading = (string) $this->request->postParam('heading');
                    $this->settingsModel->add('heading', $heading); 
                break;
                case "description":
                    $description = (string) $this->request->postParam('description');
                    $this->settingsModel->add('description', $description); 
                break;                                    
            }
                 $this->redirect(
                    [
                        'controller' => 'adminSettings',
                        'action' => 'show',
                        'success' => 'update'
                    ]
                );
        }

        $this->view->render('admin', 'settings/show',
            [
                'name' => $this->settingsModel->get('site'),
                'image' => $this->settingsModel->get('logo'),
                'title' => $this->settingsModel->get('heading'),
                'text' => $this->settingsModel->get('description'),
                'success' => $this->request->getParam('success'),
                'metaTitle' => 'Settings'
            ]
        );
    }
}