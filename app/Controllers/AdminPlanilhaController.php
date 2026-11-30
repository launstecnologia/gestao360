<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\AdminUserModel;
use App\Services\AuthService;
use App\Services\PlanilhaKssImportService;
use RuntimeException;
use Throwable;

final class AdminPlanilhaController extends Controller
{
    public function __construct(
        private readonly AuthService $authService = new AuthService(),
        private readonly AdminUserModel $adminUserModel = new AdminUserModel(),
        private readonly PlanilhaKssImportService $importService = new PlanilhaKssImportService(),
    ) {
    }

    public function form(): void
    {
        $this->ensureAdmin();
        try {
            $envios = $this->importService->historico();
        } catch (Throwable $exception) {
            app_log('admin.planilha.historico_failed', ['error' => $exception->getMessage()]);
            $envios = [];
        }

        $this->view('admin/kpis/importar', [
            'authUser' => $this->authService->user(),
            'error' => $_SESSION['flash_error'] ?? null,
            'success' => $_SESSION['flash_success'] ?? null,
            'relatorio' => $_SESSION['flash_import'] ?? null,
            'envios' => $envios,
        ]);
        unset($_SESSION['flash_error'], $_SESSION['flash_success'], $_SESSION['flash_import']);
    }

    public function store(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();

        $file = isset($_FILES['planilha']) && is_array($_FILES['planilha']) ? $_FILES['planilha'] : null;
        $tmp = (string) ($file['tmp_name'] ?? '');
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        $name = (string) ($file['name'] ?? 'planilha.xlsx');

        if ($error !== UPLOAD_ERR_OK || $tmp === '' || !is_uploaded_file($tmp)) {
            $_SESSION['flash_error'] = 'Envie o arquivo .xlsx da planilha universal.';
            redirect('/admin/bi/importar');
        }

        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (!in_array($ext, ['xlsx', 'csv'], true)) {
            $_SESSION['flash_error'] = 'Formato inválido. Use o modelo .xlsx.';
            redirect('/admin/bi/importar');
        }

        $work = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'kss360_' . bin2hex(random_bytes(8)) . '.' . $ext;
        if (!move_uploaded_file($tmp, $work)) {
            $_SESSION['flash_error'] = 'Não foi possível receber o arquivo.';
            redirect('/admin/bi/importar');
        }

        try {
            $user = $this->authService->user() ?? [];
            $relatorio = $this->importService->import(
                $work,
                $this->adminUserModel->listImobiliarias(),
                (int) ($user['id'] ?? 0),
                $name
            );
            $partes = [];
            if ($relatorio['bi'] > 0) {
                $partes[] = $relatorio['bi'] . ' mês(es) de BI';
            }
            if ($relatorio['garantias'] > 0) {
                $partes[] = $relatorio['garantias'] . ' lançamento(s) de garantias';
            }
            if ($relatorio['contratos'] > 0) {
                $partes[] = $relatorio['contratos'] . ' contrato(s) sem aceitação';
            }
            if ($relatorio['sinistros'] > 0) {
                $partes[] = $relatorio['sinistros'] . ' sinistro(s)';
            }
            $_SESSION['flash_success'] = 'Importação concluída: ' . implode(', ', $partes) . '.';
            $_SESSION['flash_import'] = $relatorio;
        } catch (RuntimeException $exception) {
            $_SESSION['flash_error'] = $exception->getMessage();
        } catch (Throwable $exception) {
            app_log('admin.planilha.import_failed', ['error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = env('APP_DEBUG', false)
                ? 'Falha na importação: ' . $exception->getMessage()
                : 'Não foi possível importar a planilha.';
        } finally {
            @unlink($work);
        }

        redirect('/admin/bi/importar');
    }

    public function api(): void
    {
        $expected = (string) env('PLANILHA_IMPORT_TOKEN', '');
        $given = trim((string) ($_SERVER['HTTP_X_PLANILHA_TOKEN'] ?? ''));
        if ($expected === '') {
            $this->json(503, ['ok' => false, 'erro' => 'Importação automática desativada.']);
        }
        if ($given === '' || !hash_equals($expected, $given)) {
            $this->json(401, ['ok' => false, 'erro' => 'Token inválido.']);
        }

        $file = isset($_FILES['planilha']) && is_array($_FILES['planilha']) ? $_FILES['planilha'] : null;
        $tmp = (string) ($file['tmp_name'] ?? '');
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        $name = (string) ($file['name'] ?? 'planilha.xlsx');
        if ($error !== UPLOAD_ERR_OK || $tmp === '' || !is_uploaded_file($tmp)) {
            $this->json(400, ['ok' => false, 'erro' => 'Envie o arquivo .xlsx da planilha universal.']);
        }

        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (!in_array($ext, ['xlsx', 'csv'], true)) {
            $this->json(400, ['ok' => false, 'erro' => 'Formato inválido. Use o modelo .xlsx.']);
        }

        $work = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'kss360_' . bin2hex(random_bytes(8)) . '.' . $ext;
        if (!move_uploaded_file($tmp, $work)) {
            $this->json(400, ['ok' => false, 'erro' => 'Não foi possível receber o arquivo.']);
        }

        try {
            $relatorio = $this->importService->import(
                $work,
                $this->adminUserModel->listImobiliarias(),
                0,
                $name
            );
            $this->json(200, [
                'ok' => true,
                'bi' => $relatorio['bi'],
                'garantias' => $relatorio['garantias'],
                'contratos' => $relatorio['contratos'],
                'sinistros' => $relatorio['sinistros'],
                'erros' => $relatorio['erros'],
                'imobiliarias' => $relatorio['imobiliarias'],
            ]);
        } catch (RuntimeException $exception) {
            $this->json(422, ['ok' => false, 'erro' => $exception->getMessage()]);
        } catch (Throwable $exception) {
            app_log('admin.planilha.api_failed', ['error' => $exception->getMessage()]);
            $this->json(500, ['ok' => false, 'erro' => 'Não foi possível importar a planilha.']);
        } finally {
            if (is_file($work)) {
                @unlink($work);
            }
        }
    }

    public function reverter(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();
        $id = (int) ($_POST['id'] ?? 0);

        try {
            $this->importService->reverter($id);
            $_SESSION['flash_success'] = 'Envio revertido. Os dados voltaram ao que estavam antes dessa planilha.';
        } catch (RuntimeException $exception) {
            $_SESSION['flash_error'] = $exception->getMessage();
        } catch (Throwable $exception) {
            app_log('admin.planilha.revert_failed', ['id' => $id, 'error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = env('APP_DEBUG', false)
                ? 'Falha ao reverter: ' . $exception->getMessage()
                : 'Não foi possível reverter este envio.';
        }

        redirect('/admin/bi/importar');
    }

    public function modelo(): void
    {
        $this->ensureAdmin();
        $path = dirname(__DIR__, 2) . '/planilhas/KSS360_Relatorio_Mensal_UNIVERSAL.xlsx';
        if (!is_file($path)) {
            http_response_code(404);
            echo 'Modelo não encontrado.';
            return;
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="KSS360_Relatorio_Mensal_UNIVERSAL.xlsx"');
        header('Content-Length: ' . (string) filesize($path));
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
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

    /**
     * @param array<string, mixed> $payload
     */
    private function json(int $status, array $payload): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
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
