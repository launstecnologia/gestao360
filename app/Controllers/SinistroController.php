<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\SinistroModel;
use App\Services\AuthService;
use Throwable;

final class SinistroController extends Controller
{
    public function __construct(
        private readonly AuthService $authService = new AuthService(),
        private readonly SinistroModel $sinistroModel = new SinistroModel(),
    ) {
    }

    public function index(): void
    {
        if (!$this->authService->check()) {
            redirect('/');
        }

        $user = $this->authService->user() ?? [];
        $imobiliariaId = $this->imobiliariaId($user);

        try {
            $modulos = $this->sinistroModel->listModulos();
            $pagina = $this->sinistroModel->pagina();
            $orientacoes = $this->sinistroModel->orientacoesPorProduto();
            $slugs = array_column($modulos, 'slug');
            $produtoAtivo = in_array($_GET['produto'] ?? '', $slugs, true) ? (string) $_GET['produto'] : '';
            $moduloAtivo = null;
            foreach ($modulos as $modulo) {
                if ($modulo['slug'] === $produtoAtivo) {
                    $moduloAtivo = $modulo;
                    break;
                }
            }
            $registros = [];
            if ($moduloAtivo !== null && $imobiliariaId !== -1) {
                $registros = ($moduloAtivo['layout'] ?? '') === 'titulo'
                    ? $this->sinistroModel->listTitulos($imobiliariaId)
                    : $this->sinistroModel->listSinistros($imobiliariaId, $produtoAtivo);
            }
        } catch (Throwable $exception) {
            app_log('sinistros.index_failed', ['error' => $exception->getMessage()]);
            $modulos = $registros = [];
            $orientacoes = [];
            $pagina = ['intro' => ''];
            $produtoAtivo = '';
            $moduloAtivo = null;
        }

        $this->view('dashboard/sinistros', [
            'user' => $user,
            'isAdmin' => !empty($user['is_admin']),
            'modulos' => $modulos,
            'pagina' => $pagina,
            'moduloAtivo' => $moduloAtivo,
            'registros' => $registros,
            'orientacoes' => $orientacoes,
            'produtoAtivo' => $produtoAtivo,
        ]);
    }

    public function arquivo(): void
    {
        if (!$this->authService->check()) {
            redirect('/');
        }

        $produto = (string) ($_GET['produto'] ?? '');
        $publico = (string) ($_GET['publico'] ?? '');
        $item = $this->sinistroModel->findOrientacao($produto, $publico);
        if ($item === null || empty($item['arquivo_path'])) {
            http_response_code(404);
            echo 'Arquivo não encontrado.';
            return;
        }

        $path = $this->sinistroModel->absolutePath((string) $item['arquivo_path']);
        if (!is_file($path)) {
            http_response_code(404);
            echo 'Arquivo não encontrado.';
            return;
        }

        $name = preg_replace('/[^\p{L}\p{N}\.\-_ ]+/u', '_', (string) ($item['arquivo_nome'] ?: 'orientacoes.pdf')) ?: 'orientacoes.pdf';
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $name . '"');
        header('Content-Length: ' . (string) filesize($path));
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }

    /**
     * @param array<string, mixed> $user
     */
    private function imobiliariaId(array $user): ?int
    {
        if (!empty($user['is_admin'])) {
            $raw = trim((string) ($_GET['imobiliaria_id'] ?? ''));

            return $raw !== '' ? (int) $raw : null;
        }

        $id = (int) ($user['imobiliaria_id'] ?? 0);

        return $id > 0 ? $id : -1;
    }
}
