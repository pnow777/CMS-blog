<?php 

declare(strict_types=1);

namespace Core;

class View
{
    private array $globals = [];

    public function render(string $controller, string $page, array $params = []): void
    {
        $params = array_merge($this->globals, $params);

        $file = __DIR__ . "/../../templates/pages/$controller/$page.php";
        $errorFile = __DIR__ . "/../../templates/pages/shared/notfound.php";

        if (!file_exists($file)) {
            $file = $errorFile;
        }

        switch ($controller) {
            case 'admin':
                $layout = (__DIR__ . '/../../templates/admin_layout.php');
                break;
            default:
                $layout = (__DIR__ . '/../../templates/layout.php');
                break; 
        }
        
        require_once $layout;
    }

    public function setGlobal(string $name, mixed $value): void
    {
        $this->globals[$name] = $value;
    }
}