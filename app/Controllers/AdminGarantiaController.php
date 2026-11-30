<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\AdminUserModel;
use App\Models\ContratoSemAceitacaoModel;
use App\Models\GarantiaConsultorModel;
use App\Services\AuthService;
use Throwable;

final class AdminGarantiaController extends Controller
{
    public function __construct(
        private readonly AuthService $authService = new AuthService(),
        private readonly AdminUserModel $adminUserModel = new AdminUserModel(),
        private readonly GarantiaConsultorModel $consultorModel = new GarantiaConsultorModel(),
        private readonly ContratoSemAceitacaoModel $contratoModel = new ContratoSemAceitacaoModel(),
    ) {
    }

    public function index(): void
    {
        $this->ensureAdmin();
        try {
            $rows = $this->consultorModel->list([]);
            $contratos = $this->contratoModel->list(null);
            $imobiliarias = $this->adminUserModel->listImobiliarias();
        } catch (Throwable $exception) {
            app_log('admin.garantias.index_failed', ['error' => $exception->getMessage()]);
            $rows = $contratos = $imobiliarias = [];
        }

        $this->view('admin/garantias/index', [
            'authUser' => $this->authService->user(),
            'rows' => $rows,
            'contratos' => $contratos,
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
        $record = $id > 0 ? $this->consultorModel->find($id) : [
            'imobiliaria_id' => 1,
            'consultor' => '',
            'ref_date' => date('Y-m-d'),
        ];
        $this->view('admin/garantias/form', [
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
        $id = (int) ($_POST['id'] ?? 0) ?: null;
        try {
            $this->consultorModel->save($id, [
                'imobiliaria_id' => (int) ($_POST['imobiliaria_id'] ?? 0),
                'consultor' => trim((string) ($_POST['consultor'] ?? '')),
                'ref_date' => (string) ($_POST['ref_date'] ?? date('Y-m-d')),
                'cotacoes' => (int) ($_POST['cotacoes'] ?? 0),
                'cotacoes_individuais' => (int) ($_POST['cotacoes_individuais'] ?? $_POST['cotacoes'] ?? 0),
                'pre_aprovados' => (int) ($_POST['pre_aprovados'] ?? 0),
                'recusados' => (int) ($_POST['recusados'] ?? 0),
                'apolices_emitidas' => (int) ($_POST['apolices_emitidas'] ?? 0),
                'titulos_capitalizacao' => (int) ($_POST['titulos_capitalizacao'] ?? 0),
                'valor_cotacoes' => $this->money($_POST['valor_cotacoes'] ?? 0),
                'valor_cotacoes_individuais' => $this->money($_POST['valor_cotacoes_individuais'] ?? $_POST['valor_cotacoes'] ?? 0),
                'valor_pre_aprovados' => $this->money($_POST['valor_pre_aprovados'] ?? 0),
                'valor_recusados' => $this->money($_POST['valor_recusados'] ?? 0),
                'valor_apolices' => $this->money($_POST['valor_apolices'] ?? 0),
                'valor_titulos' => $this->money($_POST['valor_titulos'] ?? 0),
            ]);
            $_SESSION['flash_success'] = 'Lançamento de garantias salvo.';
        } catch (Throwable $exception) {
            app_log('admin.garantias.store_failed', ['error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = 'Não foi possível salvar.';
        }
        redirect('/admin/garantias');
    }

    public function delete(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->consultorModel->delete($id);
            $_SESSION['flash_success'] = 'Lançamento excluído.';
        }
        redirect('/admin/garantias');
    }

    public function storeContrato(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();
        $id = (int) ($_POST['id'] ?? 0) ?: null;
        try {
            $this->contratoModel->save($id, [
                'imobiliaria_id' => (int) ($_POST['imobiliaria_id'] ?? 0),
                'contrato_ksi' => trim((string) ($_POST['contrato_ksi'] ?? '')),
                'inquilino' => trim((string) ($_POST['inquilino'] ?? '')),
                'endereco' => trim((string) ($_POST['endereco'] ?? '')),
                'tipo' => (string) ($_POST['tipo'] ?? 'residencial'),
                'notificado' => isset($_POST['notificado']),
                'observacoes' => trim((string) ($_POST['observacoes'] ?? '')) ?: null,
            ]);
            $_SESSION['flash_success'] = 'Contrato sem aceitação salvo.';
        } catch (Throwable $exception) {
            app_log('admin.sem_aceitacao.store_failed', ['error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = 'Não foi possível salvar o contrato.';
        }
        redirect('/admin/garantias');
    }

    public function deleteContrato(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->contratoModel->delete($id);
            $_SESSION['flash_success'] = 'Contrato excluído.';
        }
        redirect('/admin/garantias');
    }

    private function money(mixed $value): float
    {
        $raw = trim(str_replace(['R$', ' '], '', (string) $value));
        if ($raw === '') {
            return 0.0;
        }
        if (str_contains($raw, ',')) {
            $raw = str_replace('.', '', $raw);
            $raw = str_replace(',', '.', $raw);
        }

        return is_numeric($raw) ? round((float) $raw, 2) : 0.0;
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
