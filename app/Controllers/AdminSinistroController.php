<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\AdminUserModel;
use App\Models\SinistroModel;
use App\Services\AuthService;
use App\Services\PortalUploadService;
use Throwable;

final class AdminSinistroController extends Controller
{
    public function __construct(
        private readonly AuthService $authService = new AuthService(),
        private readonly AdminUserModel $adminUserModel = new AdminUserModel(),
        private readonly SinistroModel $sinistroModel = new SinistroModel(),
        private readonly PortalUploadService $uploadService = new PortalUploadService(),
    ) {
    }

    public function index(): void
    {
        $this->ensureAdmin();

        try {
            $modulos = $this->sinistroModel->listModulos();
            $slugs = array_column($modulos, 'slug');
            $produto = in_array($_GET['produto'] ?? '', $slugs, true) ? (string) $_GET['produto'] : (string) ($slugs[0] ?? 'incendio');
            $modulo = $this->sinistroModel->findModulo($produto);
            $layout = (string) ($modulo['layout'] ?? 'sinistro');
            $sinistros = $layout === 'titulo' ? [] : $this->sinistroModel->listSinistros(null, $produto);
            $titulos = $layout === 'titulo' ? $this->sinistroModel->listTitulos(null) : [];
            $orientacoes = $this->sinistroModel->orientacoesPorProduto();
            $imobiliarias = $this->adminUserModel->listImobiliarias();
            $pagina = $this->sinistroModel->pagina();
        } catch (Throwable $exception) {
            app_log('admin.sinistros.index_failed', ['error' => $exception->getMessage()]);
            $sinistros = $titulos = $imobiliarias = $modulos = [];
            $orientacoes = [];
            $produto = 'incendio';
            $modulo = null;
            $pagina = ['intro' => ''];
        }

        $this->view('admin/sinistros/index', [
            'authUser' => $this->authService->user(),
            'produto' => $produto,
            'modulo' => $modulo,
            'modulos' => $modulos,
            'pagina' => $pagina,
            'sinistros' => $sinistros,
            'titulos' => $titulos,
            'orientacoes' => $orientacoes,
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
        $tipo = (string) ($_GET['tipo'] ?? 'sinistro');
        $record = $tipo === 'titulo'
            ? ($id > 0 ? $this->sinistroModel->findTitulo($id) : [])
            : ($id > 0 ? $this->sinistroModel->findSinistro($id) : []);

        $this->view('admin/sinistros/form', [
            'authUser' => $this->authService->user(),
            'tipo' => $tipo === 'titulo' ? 'titulo' : 'sinistro',
            'record' => $record ?: [
                'produto' => (string) ($_GET['produto'] ?? 'incendio'),
                'status' => $tipo === 'titulo' ? 'cancelado' : 'aberto',
                'imobiliaria_id' => 1,
            ],
            'imobiliarias' => $this->adminUserModel->listImobiliarias(),
            'modulos' => $this->sinistroModel->listModulos(),
            'error' => $_SESSION['flash_error'] ?? null,
        ]);
        unset($_SESSION['flash_error']);
    }

    public function store(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();
        $tipo = (string) ($_POST['tipo'] ?? 'sinistro');
        $id = (int) ($_POST['id'] ?? 0) ?: null;

        try {
            if ($tipo === 'titulo') {
                $this->sinistroModel->saveTitulo($id, [
                    'imobiliaria_id' => (int) ($_POST['imobiliaria_id'] ?? 0),
                    'status' => (string) ($_POST['status'] ?? 'cancelado'),
                    'contrato_ksi' => trim((string) ($_POST['contrato_ksi'] ?? '')),
                    'valor' => $this->money($_POST['valor'] ?? 0) ?? 0,
                    'beneficiario' => trim((string) ($_POST['beneficiario'] ?? '')),
                    'data_cancelamento' => (string) ($_POST['data_cancelamento'] ?? ''),
                    'data_resgate' => (string) ($_POST['data_resgate'] ?? ''),
                    'observacoes' => trim((string) ($_POST['observacoes'] ?? '')) ?: null,
                ]);
                $_SESSION['flash_success'] = 'Título salvo.';
                redirect('/admin/sinistros?produto=capitalizacao');
            }

            $this->sinistroModel->saveSinistro($id, [
                'imobiliaria_id' => (int) ($_POST['imobiliaria_id'] ?? 0),
                'produto' => (string) ($_POST['produto'] ?? 'incendio'),
                'status' => (string) ($_POST['status'] ?? 'aberto'),
                'contrato_ksi' => trim((string) ($_POST['contrato_ksi'] ?? '')),
                'inquilino' => trim((string) ($_POST['inquilino'] ?? '')),
                'endereco' => trim((string) ($_POST['endereco'] ?? '')),
                'cobertura' => trim((string) ($_POST['cobertura'] ?? '')),
                'valor_reclamado' => $this->money($_POST['valor_reclamado'] ?? null),
                'valor_indenizado' => $this->money($_POST['valor_indenizado'] ?? null),
                'beneficiario' => trim((string) ($_POST['beneficiario'] ?? '')),
                'data_reclamacao' => (string) ($_POST['data_reclamacao'] ?? ''),
                'data_abertura' => (string) ($_POST['data_abertura'] ?? ''),
                'data_indenizacao' => (string) ($_POST['data_indenizacao'] ?? ''),
                'observacoes' => trim((string) ($_POST['observacoes'] ?? '')) ?: null,
            ]);
            $_SESSION['flash_success'] = 'Sinistro salvo.';
        } catch (Throwable $exception) {
            app_log('admin.sinistros.store_failed', ['error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = 'Não foi possível salvar.';
        }

        redirect('/admin/sinistros?produto=' . urlencode((string) ($_POST['produto'] ?? 'incendio')));
    }

    public function delete(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();
        $tipo = (string) ($_POST['tipo'] ?? 'sinistro');
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $tipo === 'titulo' ? $this->sinistroModel->deleteTitulo($id) : $this->sinistroModel->deleteSinistro($id);
            $_SESSION['flash_success'] = 'Registro excluído.';
        }
        redirect('/admin/sinistros?produto=' . urlencode((string) ($_POST['produto'] ?? 'incendio')));
    }

    public function orientacao(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();
        $produto = (string) ($_POST['produto'] ?? '');
        $publico = (string) ($_POST['publico'] ?? '');
        $modulo = $this->sinistroModel->findModulo($produto);
        $publicos = array_column($modulo['publicos'] ?? [], 'slug');
        $atual = $this->sinistroModel->findOrientacao($produto, $publico);
        if (!in_array($publico, $publicos, true) && $atual === null) {
            $_SESSION['flash_error'] = 'Público inválido.';
            redirect('/admin/sinistros?produto=' . urlencode($produto));
        }

        $current = $atual ?? $this->sinistroModel->findOrientacao($produto, $publico);
        $uploaded = $this->uploadService->storePdf(
            isset($_FILES['arquivo']) && is_array($_FILES['arquivo']) ? $_FILES['arquivo'] : null,
            $this->sinistroModel->storageDir()
        );
        if ($uploaded['error'] !== null && $uploaded['error'] !== 'empty') {
            $_SESSION['flash_error'] = $uploaded['error'];
            redirect('/admin/sinistros?produto=' . urlencode($produto));
        }
        $corpo = rich_store((string) ($_POST['corpo'] ?? ''));
        if ($corpo === null && $uploaded['error'] === 'empty' && empty($current['arquivo_path']) && empty($current['corpo'])) {
            $_SESSION['flash_error'] = 'Informe o texto da orientação ou envie um PDF.';
            redirect('/admin/sinistros?produto=' . urlencode($produto));
        }

        $this->sinistroModel->upsertOrientacao([
            'produto' => $produto,
            'publico' => $publico,
            'titulo' => trim((string) ($_POST['titulo'] ?? 'Orientações')) ?: 'Orientações',
            'corpo' => $corpo,
            'arquivo_nome' => $uploaded['original'] ?? ($current['arquivo_nome'] ?? null),
            'arquivo_path' => $uploaded['stored'] ?? ($current['arquivo_path'] ?? null),
        ]);
        if ($uploaded['stored'] && !empty($current['arquivo_path']) && $current['arquivo_path'] !== $uploaded['stored']) {
            $this->uploadService->delete($this->sinistroModel->storageDir(), $current['arquivo_path']);
        }
        $_SESSION['flash_success'] = 'Orientação salva.';
        redirect('/admin/sinistros?produto=' . urlencode($produto));
    }

    public function novaOrientacao(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();
        $produto = (string) ($_POST['produto'] ?? '');
        if ($this->sinistroModel->findModulo($produto) === null) {
            $_SESSION['flash_error'] = 'Módulo inválido.';
            redirect('/admin/sinistros');
        }
        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $corpo = rich_store((string) ($_POST['corpo'] ?? ''));
        $uploaded = $this->uploadService->storePdf(
            isset($_FILES['arquivo']) && is_array($_FILES['arquivo']) ? $_FILES['arquivo'] : null,
            $this->sinistroModel->storageDir()
        );
        if ($uploaded['error'] !== null && $uploaded['error'] !== 'empty') {
            $_SESSION['flash_error'] = $uploaded['error'];
            redirect('/admin/sinistros?produto=' . urlencode($produto));
        }
        if ($titulo === '' && $corpo === null && $uploaded['error'] === 'empty') {
            $_SESSION['flash_error'] = 'Informe o título, o texto ou um PDF.';
            redirect('/admin/sinistros?produto=' . urlencode($produto));
        }
        $this->sinistroModel->createOrientacao(
            $produto,
            $titulo !== '' ? $titulo : 'Orientações',
            $corpo,
            $uploaded['original'] ?? null,
            $uploaded['stored'] ?? null
        );
        $_SESSION['flash_success'] = 'Orientação adicionada.';
        redirect('/admin/sinistros?produto=' . urlencode($produto));
    }

    public function deleteOrientacao(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();
        $produto = (string) ($_POST['produto'] ?? '');
        $id = (int) ($_POST['id'] ?? 0);
        $item = $id > 0 ? $this->sinistroModel->findOrientacaoById($id) : null;
        $modulo = $this->sinistroModel->findModulo($produto);
        $publicos = array_column($modulo['publicos'] ?? [], 'slug');
        if ($item !== null && !in_array((string) $item['publico'], $publicos, true)) {
            if (!empty($item['arquivo_path'])) {
                $this->uploadService->delete($this->sinistroModel->storageDir(), (string) $item['arquivo_path']);
            }
            $this->sinistroModel->deleteOrientacao($id);
            $_SESSION['flash_success'] = 'Orientação excluída.';
        }
        redirect('/admin/sinistros?produto=' . urlencode($produto));
    }

    public function pagina(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();
        try {
            $this->sinistroModel->savePagina(rich_store((string) ($_POST['intro'] ?? '')) ?? '');
            $_SESSION['flash_success'] = 'Texto de abertura salvo.';
        } catch (\InvalidArgumentException $exception) {
            $_SESSION['flash_error'] = $exception->getMessage();
        } catch (Throwable $exception) {
            app_log('admin.sinistros.pagina_failed', ['error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = 'Não foi possível salvar o texto.';
        }
        redirect('/admin/sinistros?produto=' . urlencode((string) ($_POST['produto'] ?? 'incendio')));
    }

    public function modulo(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();
        $id = (int) ($_POST['id'] ?? 0) ?: null;
        try {
            $slug = $this->sinistroModel->saveModulo($id, [
                'nome' => (string) ($_POST['nome'] ?? ''),
                'resumo' => (string) ($_POST['resumo'] ?? ''),
                'icone' => (string) ($_POST['icone'] ?? 'fa-folder'),
                'cor' => (string) ($_POST['cor'] ?? 'rose'),
                'publicos' => $this->publicosFromPost(),
            ]);
            $_SESSION['flash_success'] = $id ? 'Módulo atualizado.' : 'Módulo criado. Preencha as orientações e os registros.';
            redirect('/admin/sinistros?produto=' . urlencode($slug));
        } catch (\InvalidArgumentException $exception) {
            $_SESSION['flash_error'] = $exception->getMessage();
        } catch (Throwable $exception) {
            app_log('admin.sinistros.modulo_failed', ['error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = 'Não foi possível salvar o módulo.';
        }
        redirect('/admin/sinistros?produto=' . urlencode((string) ($_POST['produto'] ?? 'incendio')));
    }

    public function deleteModulo(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->sinistroModel->deleteModulo($id);
            $_SESSION['flash_success'] = 'Módulo excluído.';
        }
        redirect('/admin/sinistros');
    }

    /**
     * @return array<int, array{slug:string,label:string}>
     */
    private function publicosFromPost(): array
    {
        $slugs = $_POST['publico_slug'] ?? [];
        $labels = $_POST['publico_label'] ?? [];
        $saida = [];
        if (is_array($labels)) {
            foreach ($labels as $i => $label) {
                $saida[] = [
                    'slug' => is_array($slugs) ? (string) ($slugs[$i] ?? '') : '',
                    'label' => (string) $label,
                ];
            }
        }
        $novo = trim((string) ($_POST['publico_novo'] ?? ''));
        if ($novo !== '') {
            foreach (preg_split('/\r\n|\r|\n/', $novo) ?: [] as $linha) {
                $linha = trim((string) $linha);
                if ($linha !== '') {
                    $saida[] = ['slug' => '', 'label' => $linha];
                }
            }
        }

        return $saida;
    }

    private function money(mixed $value): ?float
    {
        $raw = trim(str_replace(['R$', ' '], '', (string) $value));
        if ($raw === '') {
            return null;
        }
        if (str_contains($raw, ',')) {
            $raw = str_replace('.', '', $raw);
            $raw = str_replace(',', '.', $raw);
        }

        return is_numeric($raw) ? round((float) $raw, 2) : null;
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
