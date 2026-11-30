<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Services\AuthService;
use App\Services\PortalUploadService;

final class AdminMidiaController extends Controller
{
    public function __construct(
        private readonly AuthService $authService = new AuthService(),
        private readonly PortalUploadService $uploadService = new PortalUploadService(),
    ) {
    }

    public function store(): void
    {
        $this->ensureAdmin();
        if (!$this->csrfIsValid($_POST['_csrf'] ?? null)) {
            $this->json(419, ['error' => 'Sessão expirada. Atualize a página e tente de novo.']);
        }

        $dir = dirname(__DIR__, 2) . '/storage/midia';
        $uploaded = $this->uploadService->storeImage(
            isset($_FILES['file']) && is_array($_FILES['file']) ? $_FILES['file'] : null,
            $dir
        );
        if ($uploaded['error'] !== null) {
            $message = $uploaded['error'] === 'empty' ? 'Escolha uma foto.' : $uploaded['error'];
            $this->json(422, ['error' => $message]);
        }

        $this->json(200, [
            'location' => '/dashboard/midia?file=' . rawurlencode((string) $uploaded['stored']),
        ]);
    }

    /**
     * @param array<string, string> $payload
     */
    private function json(int $status, array $payload): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    private function ensureAdmin(): void
    {
        $user = $this->authService->user();
        if (!$this->authService->check() || !($user['is_admin'] ?? false)) {
            $this->json(403, ['error' => 'Acesso negado.']);
        }
    }
}
