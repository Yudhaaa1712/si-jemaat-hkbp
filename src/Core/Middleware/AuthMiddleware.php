<?php

declare(strict_types=1);

namespace App\Core\Middleware;

class AuthMiddleware
{
    public function handle(): void
    {
        // Ensure session is started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }
    }
}
