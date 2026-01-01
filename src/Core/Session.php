<?php

declare(strict_types=1);

namespace Core;

class Session
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function removeSession($key): void
    {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    public function loginAdmin(): void
    {
        $_SESSION['admin_logged'] = true;
    }

    public function isAdmin(): bool
    {
        return isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true; 
    }
}