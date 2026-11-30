<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\SolucaoModel;
use App\Services\AuthService;
use Throwable;

final class SolucaoController extends Controller
{
    public function __construct(
        private readonly AuthService $authService = new AuthService(),
        private readonly SolucaoModel $solucaoModel = new SolucaoModel(),
    ) {
    }

    public function index(): void
    {
        if (!$this->authService->check()) {
            redirect('/');
        }

        $user = $this->authService->user() ?? [];
        $imobiliariaId = !empty($user['is_admin'])
            ? null
            : ((int) ($user['imobiliaria_id'] ?? 0) ?: null);
        $categoria = trim((string) ($_GET['categoria'] ?? ''));

        try {
            $categorias = $this->solucaoModel->listCategorias($imobiliariaId);
            if ($categoria !== '' && !in_array($categoria, $categorias, true)) {
                $categoria = '';
            }
            $itens = $this->solucaoModel->listPublished($imobiliariaId, $categoria !== '' ? $categoria : null);
        } catch (Throwable $exception) {
            app_log('solucoes.index_failed', ['error' => $exception->getMessage()]);
            $itens = [];
            $categorias = [];
        }

        $this->view('dashboard/solucoes', [
            'user' => $user,
            'isAdmin' => !empty($user['is_admin']),
            'itens' => $itens,
            'categorias' => $categorias,
            'categoriaAtual' => $categoria,
        ]);
    }

    public function arquivo(): void
    {
        if (!$this->authService->check()) {
            redirect('/');
        }

        $id = (int) ($_GET['id'] ?? 0);
        $item = $id > 0 ? $this->solucaoModel->find($id) : null;
        $user = $this->authService->user() ?? [];
        $isAdmin = !empty($user['is_admin']);
        $imobiliariaId = (int) ($user['imobiliaria_id'] ?? 0);
        $destinoOk = $isAdmin
            || $item === null
            || $item['imobiliaria_id'] === null
            || (int) $item['imobiliaria_id'] === $imobiliariaId;
        if ($item === null || empty($item['arquivo_path']) || (!$item['publicado'] && !$isAdmin) || !$destinoOk) {
            http_response_code(404);
            echo 'Arquivo não encontrado.';
            return;
        }

        $path = $this->solucaoModel->absolutePath((string) $item['arquivo_path']);
        if (!is_file($path)) {
            http_response_code(404);
            echo 'Arquivo não encontrado.';
            return;
        }

        $name = preg_replace('/[^\p{L}\p{N}\.\-_ ]+/u', '_', (string) ($item['arquivo_nome'] ?: $item['titulo'] . '.pdf')) ?: 'solucao.pdf';
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $name . '"');
        header('Content-Length: ' . (string) filesize($path));
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }

    public function imagem(): void
    {
        if (!$this->authService->check()) {
            redirect('/');
        }

        $id = (int) ($_GET['id'] ?? 0);
        $file = (string) ($_GET['file'] ?? '');
        $item = $id > 0 ? $this->solucaoModel->find($id) : null;
        $user = $this->authService->user() ?? [];
        $isAdmin = !empty($user['is_admin']);
        $imobiliariaId = (int) ($user['imobiliaria_id'] ?? 0);
        $destinoOk = $isAdmin
            || $item === null
            || $item['imobiliaria_id'] === null
            || (int) $item['imobiliaria_id'] === $imobiliariaId;
        $paths = array_column($item['imagens'] ?? [], 'path');
        if ($item === null || $file === '' || !in_array($file, $paths, true) || (!$item['publicado'] && !$isAdmin) || !$destinoOk) {
            http_response_code(404);
            echo 'Foto não encontrada.';
            return;
        }

        $path = $this->solucaoModel->absolutePath($file);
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
