<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Services\AuthService;

final class MidiaController extends Controller
{
    public function __construct(
        private readonly AuthService $authService = new AuthService(),
    ) {
    }

    public function show(): void
    {
        if (!$this->authService->check()) {
            http_response_code(401);
            echo 'Acesso negado.';
            return;
        }

        $file = basename((string) ($_GET['file'] ?? ''));
        if (!preg_match('/^[a-f0-9]{32}\.(jpg|jpeg|png|webp|gif)$/', $file)) {
            http_response_code(404);
            echo 'Foto não encontrada.';
            return;
        }

        $path = dirname(__DIR__, 2) . '/storage/midia/' . $file;
        if (!is_file($path)) {
            http_response_code(404);
            echo 'Foto não encontrada.';
            return;
        }

        $mime = match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            default => 'image/jpeg',
        };
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . (string) filesize($path));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, max-age=3600');
        readfile($path);
        exit;
    }
}
