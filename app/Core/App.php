<?php

declare(strict_types=1);

namespace App\Core;

final class App
{
    public static function bootstrap(): void
    {
        ini_set('display_errors', env('APP_DEBUG', false) ? '1' : '0');
        error_reporting(E_ALL);

        if (session_status() === PHP_SESSION_NONE) {
            session_name((string) env('SESSION_NAME', 'imob_portal_session'));
            session_set_cookie_params([
                'lifetime' => (int) env('SESSION_LIFETIME', 7200),
                'path' => '/',
                'domain' => '',
                'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }

        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
    }
}
