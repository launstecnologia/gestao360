<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\AdminUserModel;
use App\Models\SolucaoModel;
use App\Services\AuthService;
use App\Services\PortalUploadService;
use Throwable;

final class AdminSolucaoController extends Controller
{
    public function __construct(
        private readonly AuthService $authService = new AuthService(),
        private readonly AdminUserModel $adminUserModel = new AdminUserModel(),
        private readonly SolucaoModel $solucaoModel = new SolucaoModel(),
        private readonly PortalUploadService $uploadService = new PortalUploadService(),
    ) {
    }

    public function index(): void
    {
        $this->ensureAdmin();
        try {
            $itens = $this->solucaoModel->listAll();
        } catch (Throwable $exception) {
            app_log('admin.solucoes.index_failed', ['error' => $exception->getMessage()]);
            $itens = [];
        }

        $imobiliarias = [];
        try {
            foreach ($this->adminUserModel->listImobiliarias() as $imobiliaria) {
                $imobiliarias[(int) $imobiliaria['id']] = (string) $imobiliaria['name'];
            }
        } catch (Throwable) {
            $imobiliarias = [];
        }

        $this->view('admin/solucoes/index', [
            'authUser' => $this->authService->user(),
            'itens' => $itens,
            'imobiliarias' => $imobiliarias,
            'error' => $_SESSION['flash_error'] ?? null,
            'success' => $_SESSION['flash_success'] ?? null,
        ]);
        unset($_SESSION['flash_error'], $_SESSION['flash_success']);
    }

    public function form(): void
    {
        $this->ensureAdmin();
        $id = (int) ($_GET['id'] ?? 0);
        $record = $id > 0 ? $this->solucaoModel->find($id) : [
            'titulo' => '',
            'descricao' => '',
            'categoria' => 'Seguro',
            'icone' => 'fa-box-open',
            'link_url' => '',
            'publicado' => true,
            'ordem' => 0,
            'imobiliaria_id' => null,
        ];

        $this->view('admin/solucoes/form', [
            'authUser' => $this->authService->user(),
            'record' => $record,
            'imobiliarias' => $this->adminUserModel->listImobiliarias(),
            'error' => $_SESSION['flash_error'] ?? null,
        ]);
        unset($_SESSION['flash_error']);
    }

    public function store(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        $current = $id > 0 ? $this->solucaoModel->find($id) : null;
        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        if ($titulo === '') {
            $_SESSION['flash_error'] = 'Informe o título do produto.';
            redirect($id > 0 ? '/admin/solucoes/edit?id=' . $id : '/admin/solucoes/create');
        }

        $dir = $this->solucaoModel->storageDir();
        $uploaded = $this->uploadService->storePdf(
            isset($_FILES['arquivo']) && is_array($_FILES['arquivo']) ? $_FILES['arquivo'] : null,
            $dir
        );
        if ($uploaded['error'] !== null && $uploaded['error'] !== 'empty') {
            $_SESSION['flash_error'] = $uploaded['error'];
            redirect($id > 0 ? '/admin/solucoes/edit?id=' . $id : '/admin/solucoes/create');
        }

        $fotos = $this->uploadService->storeImages(
            isset($_FILES['fotos']) && is_array($_FILES['fotos']) ? $_FILES['fotos'] : null,
            $dir
        );
        if ($fotos['error'] !== null) {
            foreach ($fotos['items'] as $foto) {
                $this->uploadService->delete($dir, $foto['path']);
            }
            $_SESSION['flash_error'] = $fotos['error'];
            redirect($id > 0 ? '/admin/solucoes/edit?id=' . $id : '/admin/solucoes/create');
        }

        $imagens = is_array($current['imagens'] ?? null) ? $current['imagens'] : [];
        $remover = isset($_POST['remover_fotos']) && is_array($_POST['remover_fotos']) ? $_POST['remover_fotos'] : [];
        $removidas = [];
        if ($remover !== []) {
            $imagens = array_values(array_filter($imagens, static function (array $foto) use ($remover, &$removidas): bool {
                if (in_array($foto['path'], $remover, true)) {
                    $removidas[] = $foto['path'];
                    return false;
                }
                return true;
            }));
        }
        foreach ($fotos['items'] as $foto) {
            $imagens[] = $foto;
        }
        $imagens = array_slice($imagens, 0, 12);
        if (isset($_POST['remover_pdf'])) {
            $removidas[] = (string) ($current['arquivo_path'] ?? '');
        }

        $data = [
            'imobiliaria_id' => (int) ($_POST['imobiliaria_id'] ?? 0) ?: null,
            'titulo' => $titulo,
            'subtitulo' => trim((string) ($_POST['subtitulo'] ?? '')) ?: null,
            'descricao' => rich_store((string) ($_POST['descricao'] ?? '')),
            'categoria' => trim((string) ($_POST['categoria'] ?? '')) ?: 'Outro',
            'icone' => trim((string) ($_POST['icone'] ?? '')) ?: 'fa-box-open',
            'link_url' => trim((string) ($_POST['link_url'] ?? '')) ?: null,
            'texto_botao' => trim((string) ($_POST['texto_botao'] ?? '')) ?: null,
            'publicado' => isset($_POST['publicado']),
            'ordem' => (int) ($_POST['ordem'] ?? 0),
            'arquivo_nome' => $uploaded['original'] ?? (isset($_POST['remover_pdf']) ? null : ($current['arquivo_nome'] ?? null)),
            'arquivo_path' => $uploaded['stored'] ?? (isset($_POST['remover_pdf']) ? null : ($current['arquivo_path'] ?? null)),
            'imagens' => $imagens,
        ];

        try {
            if ($current === null) {
                $this->solucaoModel->create($data);
            } else {
                $this->solucaoModel->update($id, $data);
                if ($uploaded['stored'] && !empty($current['arquivo_path']) && $current['arquivo_path'] !== $uploaded['stored']) {
                    $this->uploadService->delete($dir, $current['arquivo_path']);
                }
                foreach ($removidas as $path) {
                    if ($path !== '' && $path !== ($data['arquivo_path'] ?? null)) {
                        $this->uploadService->delete($dir, $path);
                    }
                }
            }
            $_SESSION['flash_success'] = 'Produto salvo.';
        } catch (Throwable $exception) {
            app_log('admin.solucoes.store_failed', ['error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = 'Não foi possível salvar o produto.';
        }

        redirect('/admin/solucoes');
    }

    public function delete(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        $record = $id > 0 ? $this->solucaoModel->find($id) : null;
        if ($record !== null) {
            $this->solucaoModel->delete($id);
            $this->uploadService->delete($this->solucaoModel->storageDir(), $record['arquivo_path'] ?? null);
            foreach ($record['imagens'] ?? [] as $foto) {
                $this->uploadService->delete($this->solucaoModel->storageDir(), $foto['path'] ?? null);
            }
            $_SESSION['flash_success'] = 'Produto excluído.';
        }
        redirect('/admin/solucoes');
    }

    private function ensureAdmin(): void
    {
        $user = $this->authService->user();
        if (!$this->authService->check() || !($user['is_admin'] ?? false)) {
            http_response_code(403);
            echo 'Acesso negado.';
            exit;
        }
    }

    private function ensureCsrf(): void
    {
        if (!$this->csrfIsValid($_POST['_csrf'] ?? null)) {
            http_response_code(419);
            echo 'CSRF inválido';
            exit;
        }
    }
}
