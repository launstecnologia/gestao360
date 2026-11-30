<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ComunicacaoModel;
use App\Services\AuthService;
use Throwable;

final class AdminComunicacaoController extends Controller
{
    private const MAX_PDF_BYTES = 10_485_760;

    public function __construct(
        private readonly AuthService $authService = new AuthService(),
        private readonly ComunicacaoModel $comunicacaoModel = new ComunicacaoModel(),
    ) {
    }

    public function index(): void
    {
        $this->ensureAdmin();

        try {
            $itens = $this->comunicacaoModel->listAll();
        } catch (Throwable $exception) {
            app_log('admin.comunicacoes.index_failed', ['error' => $exception->getMessage()]);
            $itens = [];
            $_SESSION['flash_error'] = env('APP_DEBUG', false)
                ? 'Falha ao carregar comunicações: ' . $exception->getMessage()
                : 'Não foi possível carregar as comunicações agora.';
        }

        $this->view('admin/comunicacoes/index', [
            'authUser' => $this->authService->user(),
            'itens' => $itens,
            'error' => $_SESSION['flash_error'] ?? null,
            'success' => $_SESSION['flash_success'] ?? null,
        ]);
        unset($_SESSION['flash_error'], $_SESSION['flash_success']);
    }

    public function create(): void
    {
        $this->ensureAdmin();
        $this->view('admin/comunicacoes/form', [
            'authUser' => $this->authService->user(),
            'mode' => 'create',
            'record' => [
                'tipo' => 'texto',
                'titulo' => '',
                'corpo' => '',
                'publicado' => true,
                'ordem' => 0,
                'destaque' => false,
            ],
            'error' => $_SESSION['flash_error'] ?? null,
        ]);
        unset($_SESSION['flash_error']);
    }

    public function store(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();

        $payload = $this->payloadFromRequest(null);
        if ($payload['error'] !== null) {
            $_SESSION['flash_error'] = $payload['error'];
            redirect('/admin/comunicacoes/create');
        }

        try {
            $this->comunicacaoModel->create($payload['data']);
            $_SESSION['flash_success'] = 'Comunicação publicada.';
        } catch (Throwable $exception) {
            $this->cleanupFile($payload['data']['arquivo_path'] ?? null);
            app_log('admin.comunicacoes.store_failed', ['error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = 'Não foi possível salvar a comunicação.';
            redirect('/admin/comunicacoes/create');
        }

        redirect('/admin/comunicacoes');
    }

    public function edit(): void
    {
        $this->ensureAdmin();
        $record = $this->requireRecord((int) ($_GET['id'] ?? 0));
        $this->view('admin/comunicacoes/form', [
            'authUser' => $this->authService->user(),
            'mode' => 'edit',
            'record' => $record,
            'error' => $_SESSION['flash_error'] ?? null,
        ]);
        unset($_SESSION['flash_error']);
    }

    public function update(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();

        $record = $this->requireRecord((int) ($_POST['id'] ?? 0));
        $payload = $this->payloadFromRequest($record);
        if ($payload['error'] !== null) {
            $_SESSION['flash_error'] = $payload['error'];
            redirect('/admin/comunicacoes/edit?id=' . (int) $record['id']);
        }

        try {
            $this->comunicacaoModel->update((int) $record['id'], $payload['data']);
            if (
                !empty($record['arquivo_path'])
                && ($payload['data']['arquivo_path'] ?? null) !== $record['arquivo_path']
            ) {
                $this->cleanupFile((string) $record['arquivo_path']);
            }
            $_SESSION['flash_success'] = 'Comunicação atualizada.';
        } catch (Throwable $exception) {
            if (($payload['data']['arquivo_path'] ?? null) !== ($record['arquivo_path'] ?? null)) {
                $this->cleanupFile($payload['data']['arquivo_path'] ?? null);
            }
            app_log('admin.comunicacoes.update_failed', ['error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = 'Não foi possível atualizar a comunicação.';
            redirect('/admin/comunicacoes/edit?id=' . (int) $record['id']);
        }

        redirect('/admin/comunicacoes');
    }

    public function lote(): void
    {
        $this->ensureAdmin();
        $this->view('admin/comunicacoes/lote', [
            'authUser' => $this->authService->user(),
            'error' => $_SESSION['flash_error'] ?? null,
        ]);
        unset($_SESSION['flash_error']);
    }

    public function storeLote(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();

        $publicado = isset($_POST['publicado']);
        $user = $this->authService->user() ?? [];
        $createdBy = isset($user['id']) ? (int) $user['id'] : null;
        $titulos = $_POST['titulo'] ?? [];
        $corpos = $_POST['corpo'] ?? [];
        if (!is_array($titulos)) {
            $titulos = [];
        }
        if (!is_array($corpos)) {
            $corpos = [];
        }

        $criados = 0;
        $erros = [];
        $storedFiles = [];

        try {
            $pdfs = $this->uploadedFileList('pdfs');
            foreach ($pdfs as $index => $file) {
                $uploaded = $this->storePdfFromFile($file);
                if ($uploaded['error'] === 'empty') {
                    continue;
                }
                if ($uploaded['error'] !== null) {
                    $nome = (string) ($file['name'] ?? ('PDF ' . ($index + 1)));
                    $erros[] = $nome . ': ' . $uploaded['error'];
                    continue;
                }

                $storedFiles[] = $uploaded['stored'];
                $titulo = $this->titleFromFilename((string) ($uploaded['original'] ?? 'PDF'));
                $this->comunicacaoModel->create([
                    'tipo' => 'pdf',
                    'titulo' => $titulo,
                    'corpo' => null,
                    'arquivo_nome' => $uploaded['original'],
                    'arquivo_path' => $uploaded['stored'],
                    'publicado' => $publicado,
                    'ordem' => 0,
                    'created_by' => $createdBy,
                ]);
                $criados++;
            }

            $totalTextos = max(count($titulos), count($corpos));
            for ($i = 0; $i < $totalTextos; $i++) {
                $titulo = trim((string) ($titulos[$i] ?? ''));
                $corpo = rich_store((string) ($corpos[$i] ?? '')) ?? '';
                if ($titulo === '' && $corpo === '') {
                    continue;
                }
                if ($titulo === '' || $corpo === '') {
                    $erros[] = 'Texto ' . ($i + 1) . ': preencha título e texto.';
                    continue;
                }

                $this->comunicacaoModel->create([
                    'tipo' => 'texto',
                    'titulo' => $titulo,
                    'corpo' => $corpo,
                    'arquivo_nome' => null,
                    'arquivo_path' => null,
                    'publicado' => $publicado,
                    'ordem' => 0,
                    'created_by' => $createdBy,
                ]);
                $criados++;
            }
        } catch (Throwable $exception) {
            foreach ($storedFiles as $storedName) {
                $this->cleanupFile($storedName);
            }
            app_log('admin.comunicacoes.lote_failed', ['error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = 'Não foi possível publicar o lote agora.';
            redirect('/admin/comunicacoes/lote');
        }

        if ($criados === 0 && $erros === []) {
            $_SESSION['flash_error'] = 'Inclua pelo menos um texto ou um PDF.';
            redirect('/admin/comunicacoes/lote');
        }

        if ($criados === 0) {
            $_SESSION['flash_error'] = implode(' ', $erros);
            redirect('/admin/comunicacoes/lote');
        }

        $msg = $criados === 1 ? '1 comunicado publicado.' : $criados . ' comunicados publicados.';
        if ($erros !== []) {
            $msg .= ' Alguns não foram: ' . implode(' ', $erros);
            $_SESSION['flash_error'] = $msg;
        } else {
            $_SESSION['flash_success'] = $msg;
        }

        redirect('/admin/comunicacoes');
    }

    public function delete(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();

        $record = $this->requireRecord((int) ($_POST['id'] ?? 0));
        try {
            $this->comunicacaoModel->delete((int) $record['id']);
            $this->cleanupFile($record['arquivo_path'] ?? null);
            $_SESSION['flash_success'] = 'Comunicação excluída.';
        } catch (Throwable $exception) {
            app_log('admin.comunicacoes.delete_failed', ['error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = 'Não foi possível excluir a comunicação.';
        }

        redirect('/admin/comunicacoes');
    }

    /**
     * @param array<string, mixed>|null $current
     * @return array{data: array<string, mixed>, error: ?string}
     */
    private function payloadFromRequest(?array $current): array
    {
        $tipo = (string) ($_POST['tipo'] ?? 'texto');
        if (!in_array($tipo, ['texto', 'pdf'], true)) {
            $tipo = 'texto';
        }

        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $corpo = rich_store((string) ($_POST['corpo'] ?? ''));
        $ordem = (int) ($_POST['ordem'] ?? 0);
        $publicado = isset($_POST['publicado']);
        $destaque = isset($_POST['destaque']);
        $user = $this->authService->user() ?? [];

        if ($titulo === '') {
            return ['data' => [], 'error' => 'Informe o título.'];
        }

        $data = [
            'tipo' => $tipo,
            'titulo' => $titulo,
            'corpo' => $corpo,
            'arquivo_nome' => $current['arquivo_nome'] ?? null,
            'arquivo_path' => $current['arquivo_path'] ?? null,
            'publicado' => $publicado,
            'destaque' => $destaque,
            'template_key' => $current['template_key'] ?? null,
            'ordem' => $ordem,
            'created_by' => isset($user['id']) ? (int) $user['id'] : null,
        ];

        if ($tipo === 'texto') {
            if ($corpo === null && empty($current['template_key'])) {
                return ['data' => [], 'error' => 'Informe o texto da comunicação.'];
            }
            if ($corpo === null && $current !== null) {
                $data['corpo'] = $current['corpo'] ?? null;
            }
            $data['arquivo_nome'] = null;
            $data['arquivo_path'] = null;
            return ['data' => $data, 'error' => null];
        }

        $uploaded = $this->storePdfFromFile($_FILES['arquivo'] ?? null);
        if ($uploaded['error'] === 'empty') {
            if ($current === null || empty($current['arquivo_path'])) {
                return ['data' => [], 'error' => 'Envie um arquivo PDF.'];
            }
            return ['data' => $data, 'error' => null];
        }
        if ($uploaded['error'] !== null) {
            return ['data' => [], 'error' => $uploaded['error']];
        }

        $data['arquivo_nome'] = $uploaded['original'];
        $data['arquivo_path'] = $uploaded['stored'];

        return ['data' => $data, 'error' => null];
    }

    /**
     * @param array<string, mixed>|null $file
     * @return array{stored: ?string, original: ?string, error: ?string}
     */
    private function storePdfFromFile(?array $file): array
    {
        if ($file === null || $file === []) {
            return ['stored' => null, 'original' => null, 'error' => 'empty'];
        }

        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error === UPLOAD_ERR_NO_FILE) {
            return ['stored' => null, 'original' => null, 'error' => 'empty'];
        }
        if ($error === UPLOAD_ERR_OK && (int) ($file['size'] ?? 0) === 0) {
            return ['stored' => null, 'original' => null, 'error' => 'empty'];
        }
        if ($error !== UPLOAD_ERR_OK) {
            return ['stored' => null, 'original' => null, 'error' => 'Falha no envio do PDF.'];
        }

        $tmp = (string) ($file['tmp_name'] ?? '');
        $size = (int) ($file['size'] ?? 0);
        $original = (string) ($file['name'] ?? 'arquivo.pdf');

        if ($tmp === '' || !is_uploaded_file($tmp)) {
            return ['stored' => null, 'original' => null, 'error' => 'Arquivo inválido.'];
        }
        if ($size > self::MAX_PDF_BYTES) {
            return ['stored' => null, 'original' => null, 'error' => 'O PDF deve ter no máximo 10 MB.'];
        }

        $extension = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        if ($extension !== 'pdf') {
            return ['stored' => null, 'original' => null, 'error' => 'Envie apenas arquivos PDF.'];
        }

        $mime = '';
        if (class_exists('finfo')) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = (string) $finfo->file($tmp);
        }
        if ($mime !== '' && $mime !== 'application/pdf' && $mime !== 'application/x-pdf') {
            return ['stored' => null, 'original' => null, 'error' => 'O arquivo não é um PDF válido.'];
        }

        $stored = bin2hex(random_bytes(16)) . '.pdf';
        $destination = $this->comunicacaoModel->absolutePath($stored);
        if (!move_uploaded_file($tmp, $destination)) {
            return ['stored' => null, 'original' => null, 'error' => 'Não foi possível gravar o PDF.'];
        }

        return ['stored' => $stored, 'original' => $original, 'error' => null];
    }

    /**
     * @return list<array{name: string, type: string, tmp_name: string, error: int, size: int}>
     */
    private function uploadedFileList(string $field): array
    {
        if (!isset($_FILES[$field]) || !is_array($_FILES[$field])) {
            return [];
        }

        $bag = $_FILES[$field];
        if (!isset($bag['name']) || !is_array($bag['name'])) {
            return [];
        }

        $list = [];
        foreach ($bag['name'] as $i => $name) {
            $list[] = [
                'name' => (string) $name,
                'type' => (string) ($bag['type'][$i] ?? ''),
                'tmp_name' => (string) ($bag['tmp_name'][$i] ?? ''),
                'error' => (int) ($bag['error'][$i] ?? UPLOAD_ERR_NO_FILE),
                'size' => (int) ($bag['size'][$i] ?? 0),
            ];
        }

        return $list;
    }

    private function titleFromFilename(string $filename): string
    {
        $base = pathinfo($filename, PATHINFO_FILENAME);
        $base = str_replace(['_', '-'], ' ', $base);
        $base = trim(preg_replace('/\s+/', ' ', $base) ?? $base);
        if ($base === '') {
            return 'PDF';
        }

        return mb_substr($base, 0, 255);
    }

    /**
     * @return array{stored: ?string, original: ?string, error: ?string}
     */
    private function storePdfUpload(): array
    {
        return $this->storePdfFromFile(isset($_FILES['arquivo']) && is_array($_FILES['arquivo']) ? $_FILES['arquivo'] : null);
    }

    /**
     * @return array<string, mixed>
     */
    private function requireRecord(int $id): array
    {
        $record = $id > 0 ? $this->comunicacaoModel->find($id) : null;
        if ($record === null) {
            $_SESSION['flash_error'] = 'Comunicação não encontrada.';
            redirect('/admin/comunicacoes');
        }

        return $record;
    }

    private function cleanupFile(mixed $storedName): void
    {
        if (!is_string($storedName) || $storedName === '' || str_contains($storedName, '..') || str_contains($storedName, '/') || str_contains($storedName, '\\')) {
            return;
        }

        $path = $this->comunicacaoModel->absolutePath($storedName);
        if (is_file($path)) {
            @unlink($path);
        }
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
