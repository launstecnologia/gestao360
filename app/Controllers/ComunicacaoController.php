<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ComunicacaoModel;
use App\Services\AuthService;
use Throwable;

final class ComunicacaoController extends Controller
{
    public function __construct(
        private readonly AuthService $authService = new AuthService(),
        private readonly ComunicacaoModel $comunicacaoModel = new ComunicacaoModel(),
    ) {
    }

    public function index(): void
    {
        if (!$this->authService->check()) {
            redirect('/');
        }

        $user = $this->authService->user() ?? [];

        $busca = trim((string) ($_GET['q'] ?? ''));

        try {
            $itens = $this->comunicacaoModel->listPublished($busca);
        } catch (Throwable $exception) {
            app_log('comunicacoes.index_failed', ['error' => $exception->getMessage()]);
            $itens = [];
        }

        $this->view('dashboard/comunicacoes', [
            'user' => $user,
            'isAdmin' => !empty($user['is_admin']),
            'itens' => $itens,
            'busca' => $busca,
        ]);
    }

    public function download(): void
    {
        if (!$this->authService->check()) {
            redirect('/');
        }

        $id = (int) ($_GET['id'] ?? 0);
        $item = $id > 0 ? $this->comunicacaoModel->find($id) : null;
        $isAdmin = !empty(($this->authService->user() ?? [])['is_admin']);

        if (
            $item === null
            || ($item['tipo'] ?? '') !== 'pdf'
            || (!$item['publicado'] && !$isAdmin)
            || empty($item['arquivo_path'])
        ) {
            http_response_code(404);
            echo 'Arquivo não encontrado.';
            return;
        }

        $path = $this->comunicacaoModel->absolutePath((string) $item['arquivo_path']);
        if (!is_file($path)) {
            http_response_code(404);
            echo 'Arquivo não encontrado.';
            return;
        }

        $downloadName = (string) ($item['arquivo_nome'] ?: $item['titulo'] . '.pdf');
        $downloadName = preg_replace('/[^\p{L}\p{N}\.\-_ ]+/u', '_', $downloadName) ?: 'comunicado.pdf';

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $downloadName . '"');
        header('Content-Length: ' . (string) filesize($path));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, max-age=0, must-revalidate');
        readfile($path);
        exit;
    }
}
