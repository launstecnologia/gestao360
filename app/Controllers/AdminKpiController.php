<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\AdminUserModel;
use App\Models\KpiModel;
use App\Services\AuthService;
use App\Services\KpiService;
use App\Services\SolicitacaoApiService;
use Throwable;

final class AdminKpiController extends Controller
{
    public function __construct(
        private readonly AuthService $authService = new AuthService(),
        private readonly AdminUserModel $adminUserModel = new AdminUserModel(),
        private readonly KpiModel $kpiModel = new KpiModel(),
        private readonly KpiService $kpiService = new KpiService(),
        private readonly SolicitacaoApiService $solicitacaoApiService = new SolicitacaoApiService(),
    ) {
    }

    public function index(): void
    {
        $this->ensureAdmin();

        try {
            $imobiliarias = $this->kpiService->listWithStatus($this->adminUserModel->listImobiliarias());
        } catch (Throwable $exception) {
            app_log('admin.kpis.index_failed', ['error' => $exception->getMessage()]);
            $imobiliarias = [];
            $_SESSION['flash_error'] = env('APP_DEBUG', false)
                ? 'Falha ao carregar Dashboard: ' . $exception->getMessage()
                : 'Não foi possível carregar o Dashboard agora.';
        }

        $this->view('admin/kpis/index', [
            'authUser' => $this->authService->user(),
            'imobiliarias' => $imobiliarias,
            'error' => $_SESSION['flash_error'] ?? null,
            'success' => $_SESSION['flash_success'] ?? null,
        ]);

        unset($_SESSION['flash_error'], $_SESSION['flash_success']);
    }

    public function simulacao(): void
    {
        $this->ensureAdmin();

        $this->view('admin/kpis/simulacao', [
            'authUser' => $this->authService->user(),
        ]);
    }

    public function calculadora(): void
    {
        $this->ensureAdmin();

        $this->view('admin/kpis/calculadora', [
            'authUser' => $this->authService->user(),
        ]);
    }

    /**
     * Tela cheia animada de entrada da calculadora (/simular).
     * Admin logado vai direto para a calculadora; senão, para o login.
     */
    public function calculadoraIntro(): void
    {
        $user = $this->authService->user();
        $logado = $this->authService->check() && ($user['is_admin'] ?? false);

        $this->view('admin/kpis/calculadora-intro', [
            'destino' => $logado ? '/admin/calculadora' : '/login',
        ]);
    }

    public function enquadramento(): void
    {
        $this->ensureAdmin();

        $this->view('admin/enquadramento/index', [
            'authUser' => $this->authService->user(),
        ]);
    }

    public function enquadramentoConteudo(): void
    {
        $this->ensureAdmin();

        $arquivo = __DIR__ . '/../Views/admin/enquadramento/central.html';
        if (!is_file($arquivo)) {
            http_response_code(500);
            echo 'Central de Enquadramento indisponível.';
            return;
        }

        header('Content-Type: text/html; charset=UTF-8');
        readfile($arquivo);
        exit;
    }

    public function edit(): void
    {
        $this->ensureAdmin();

        $imobiliariaId = (int) ($_GET['imobiliaria_id'] ?? 0);
        if ($imobiliariaId <= 0) {
            $_SESSION['flash_error'] = 'Imobiliária inválida.';
            redirect('/admin/bi');
        }

        $imobiliaria = $this->findImobiliaria($imobiliariaId);
        if ($imobiliaria === null) {
            $_SESSION['flash_error'] = 'Imobiliária não encontrada.';
            redirect('/admin/bi');
        }

        $monthParam = trim((string) ($_GET['month'] ?? ''));

        // Sem mês: tela de gestão (lista + adicionar mês).
        if ($monthParam === '') {
            $this->showManage($imobiliaria);
            return;
        }

        $this->showMonthForm($imobiliaria, $monthParam);
    }

    public function update(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();

        $imobiliariaId = (int) ($_POST['imobiliaria_id'] ?? 0);
        if ($imobiliariaId <= 0 || $this->findImobiliaria($imobiliariaId) === null) {
            $_SESSION['flash_error'] = 'Imobiliária inválida.';
            redirect('/admin/bi');
        }

        $refMonth = trim((string) ($_POST['ref_month'] ?? $_POST['solicitacoes_ref_month'] ?? ''));
        if (!preg_match('/^\d{4}-\d{2}$/', $refMonth)) {
            $_SESSION['flash_error'] = 'Informe um mês válido.';
            redirect('/admin/bi/edit?imobiliaria_id=' . $imobiliariaId . '&month=new');
        }

        $originalRefMonth = trim((string) ($_POST['original_ref_month'] ?? ''));
        if (!preg_match('/^\d{4}-\d{2}$/', $originalRefMonth)) {
            $originalRefMonth = '';
        }

        $existente = $this->kpiModel->findByImobiliaria($imobiliariaId) ?? [];
        $imoveisAtuais = $this->nonNegativeInt($_POST['imoveis_ativos'] ?? 0);
        $concluidas = $this->nonNegativeInt($_POST['solicitacoes_concluidas'] ?? 0);
        $emAberto = $this->nonNegativeInt($_POST['solicitacoes_em_aberto'] ?? 0);
        $canceladas = $this->nonNegativeInt($_POST['solicitacoes_canceladas'] ?? 0);

        $prevMonth = $this->kpiService->previousMonth($refMonth);
        $prevEntry = $this->kpiModel->findMonth($imobiliariaId, $prevMonth);
        $prevImoveis = (int) ($prevEntry['imoveis_ativos'] ?? 0);

        // Campo em branco volta a ser calculado a partir do mês anterior.
        $variacao = $this->nullableFloat($_POST['variacao_mes_anterior'] ?? null)
            ?? $this->kpiService->calcularVariacao($imoveisAtuais, $prevImoveis);

        $metrics = [
            'imoveis_ativos' => $imoveisAtuais,
            'apolice_particular' => $this->nonNegativeInt($_POST['apolice_particular'] ?? 0),
            'seguro_kss' => $this->nonNegativeInt($_POST['seguro_kss'] ?? 0),
            'seguros_convencionais' => $this->nonNegativeInt($_POST['seguros_convencionais'] ?? 0),
            'cobertura_especial_temporaria' => $this->nonNegativeInt($_POST['cobertura_especial_temporaria'] ?? 0),
            'isencao_especial' => $this->nonNegativeInt($_POST['isencao_especial'] ?? 0),
            'sem_aceitacao_total' => $this->nonNegativeInt($_POST['sem_aceitacao_total'] ?? 50),
            'sem_aceitacao_comercial' => $this->nonNegativeInt($_POST['sem_aceitacao_comercial'] ?? 40),
            'sem_aceitacao_residencial' => $this->nonNegativeInt($_POST['sem_aceitacao_residencial'] ?? 10),
            'formalizados_imobiliaria' => array_key_exists('formalizados_imobiliaria', $_POST)
                ? $this->nonNegativeInt($_POST['formalizados_imobiliaria'])
                : (int) ($existente['formalizados_imobiliaria'] ?? 0),
            'comunicacao_alto_risco' => $this->nonNegativeInt($_POST['comunicacao_alto_risco'] ?? 50),
            'contratos_ksi_sem_amparo' => $this->nonNegativeInt($_POST['contratos_ksi_sem_amparo'] ?? 0),
            'contratos_ksi_cobertura_definitiva' => $this->nonNegativeInt($_POST['contratos_ksi_cobertura_definitiva'] ?? 0),
            'garantia_porto' => $this->nonNegativeInt($_POST['garantia_porto'] ?? 0),
            'garantia_pottencial' => $this->nonNegativeInt($_POST['garantia_pottencial'] ?? 0),
            'garantia_too' => $this->nonNegativeInt($_POST['garantia_too'] ?? 0),
            'garantia_credaluga' => $this->nonNegativeInt($_POST['garantia_credaluga'] ?? 0),
            'garantia_capitalizacao' => $this->nonNegativeInt($_POST['garantia_capitalizacao'] ?? 0),
            'variacao_mes_anterior' => $variacao,
            'solicitacoes_ref_month' => $refMonth,
            'solicitacoes_concluidas' => $concluidas,
            'solicitacoes_em_aberto' => $emAberto,
            'solicitacoes_canceladas' => $canceladas,
            'valor_mo_custeado' => $this->nullableMoney($_POST['valor_mo_custeado'] ?? null),
            'valor_fatura_atual' => $this->nullableAmount($_POST['valor_fatura_atual'] ?? null),
            'percentual_repasse' => $this->nullablePercent($_POST['percentual_repasse'] ?? null),
        ];

        $authUser = $this->authService->user();

        try {
            $this->kpiModel->upsert($imobiliariaId, $metrics, (int) ($authUser['id'] ?? 0));
            $this->kpiModel->upsertMonth($imobiliariaId, [
                'ref_month' => $refMonth,
                'imoveis_ativos' => $imoveisAtuais,
                'solicitacoes_concluidas' => $concluidas,
                'solicitacoes_em_aberto' => $emAberto,
                'solicitacoes_canceladas' => $canceladas,
            ]);

            if ($originalRefMonth !== '' && $originalRefMonth !== $refMonth) {
                $this->kpiModel->deleteMonth($imobiliariaId, $originalRefMonth);
            }

            $this->kpiService->realinharSnapshotPublicado($imobiliariaId, (int) ($authUser['id'] ?? 0));

            $_SESSION['flash_success'] = 'Relatório de ' . $this->kpiService->monthLabel($refMonth) . ' salvo com sucesso.';
        } catch (Throwable $exception) {
            app_log('admin.kpis.update_failed', ['imobiliaria_id' => $imobiliariaId, 'error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = env('APP_DEBUG', false)
                ? 'Falha ao salvar Dashboard: ' . $exception->getMessage()
                : 'Não foi possível salvar o Dashboard agora.';
            redirect('/admin/bi/edit?imobiliaria_id=' . $imobiliariaId . '&month=' . urlencode($refMonth));
        }

        redirect('/admin/bi/edit?imobiliaria_id=' . $imobiliariaId);
    }

    public function updateAssist(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();

        $imobiliariaId = (int) ($_POST['imobiliaria_id'] ?? 0);
        if ($imobiliariaId <= 0 || $this->findImobiliaria($imobiliariaId) === null) {
            $_SESSION['flash_error'] = 'Filtre uma imobiliária para editar o Assist 360.';
            redirect('/dashboard/bi');
        }

        $existing = $this->kpiModel->findByImobiliaria($imobiliariaId) ?? [];
        $refMonth = trim((string) ($_POST['solicitacoes_ref_month'] ?? $existing['solicitacoes_ref_month'] ?? ''));
        if (!preg_match('/^\d{4}-\d{2}$/', $refMonth)) {
            $refMonth = $this->kpiService->currentMonth();
        }

        $concluidas = $this->nonNegativeInt($_POST['solicitacoes_concluidas'] ?? 0);
        $emAberto = $this->nonNegativeInt($_POST['solicitacoes_em_aberto'] ?? 0);
        $canceladas = $this->nonNegativeInt($_POST['solicitacoes_canceladas'] ?? ($existing['solicitacoes_canceladas'] ?? 0));
        $monthRow = $this->kpiModel->findMonth($imobiliariaId, $refMonth);
        $imoveisMes = $monthRow !== null
            ? (int) $monthRow['imoveis_ativos']
            : (int) ($existing['imoveis_ativos'] ?? 0);

        $metrics = array_merge($existing, [
            'imoveis_ativos' => (int) ($existing['imoveis_ativos'] ?? 0),
            'solicitacoes_ref_month' => $refMonth,
            'solicitacoes_concluidas' => $concluidas,
            'solicitacoes_em_aberto' => $emAberto,
            'solicitacoes_canceladas' => $canceladas,
            'valor_mo_custeado' => $this->nullableMoney($_POST['valor_mo_custeado'] ?? null),
        ]);

        $authUser = $this->authService->user();

        try {
            $this->kpiModel->upsert($imobiliariaId, $metrics, (int) ($authUser['id'] ?? 0));
            $this->kpiModel->upsertMonth($imobiliariaId, [
                'ref_month' => $refMonth,
                'imoveis_ativos' => $imoveisMes,
                'solicitacoes_concluidas' => $concluidas,
                'solicitacoes_em_aberto' => $emAberto,
                'solicitacoes_canceladas' => $canceladas,
            ]);
            $this->kpiService->realinharSnapshotPublicado($imobiliariaId, (int) ($authUser['id'] ?? 0));
            $_SESSION['flash_success'] = 'Assist 360 atualizado.';
        } catch (Throwable $exception) {
            app_log('admin.kpis.assist_failed', ['imobiliaria_id' => $imobiliariaId, 'error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = env('APP_DEBUG', false)
                ? 'Falha ao salvar Assist 360: ' . $exception->getMessage()
                : 'Não foi possível salvar o Assist 360 agora.';
        }

        redirect('/dashboard/bi?imobiliaria_id=' . $imobiliariaId);
    }

    public function updateFatura(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();

        $imobiliariaId = (int) ($_POST['imobiliaria_id'] ?? 0);
        if ($imobiliariaId <= 0 || $this->findImobiliaria($imobiliariaId) === null) {
            $_SESSION['flash_error'] = 'Filtre uma imobiliária para editar a fatura.';
            redirect('/dashboard/bi');
        }

        $existing = $this->kpiModel->findByImobiliaria($imobiliariaId) ?? [];
        $metrics = array_merge($existing, [
            'imoveis_ativos' => (int) ($existing['imoveis_ativos'] ?? 0),
            'valor_fatura_atual' => $this->nullableAmount($_POST['valor_fatura_atual'] ?? null),
            'percentual_repasse' => $this->nullablePercent($_POST['percentual_repasse'] ?? null),
        ]);

        $authUser = $this->authService->user();

        try {
            $this->kpiModel->upsert($imobiliariaId, $metrics, (int) ($authUser['id'] ?? 0));
            $this->kpiService->realinharSnapshotPublicado($imobiliariaId, (int) ($authUser['id'] ?? 0));
            $_SESSION['flash_success'] = 'Fatura do seguro incêndio atualizada.';
        } catch (Throwable $exception) {
            app_log('admin.kpis.fatura_failed', ['imobiliaria_id' => $imobiliariaId, 'error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = env('APP_DEBUG', false)
                ? 'Falha ao salvar fatura: ' . $exception->getMessage()
                : 'Não foi possível salvar a fatura agora.';
        }

        redirect('/dashboard/bi?imobiliaria_id=' . $imobiliariaId);
    }

    public function deleteMonth(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();

        $imobiliariaId = (int) ($_POST['imobiliaria_id'] ?? 0);
        $refMonth = trim((string) ($_POST['ref_month'] ?? ''));

        if ($imobiliariaId <= 0 || $this->findImobiliaria($imobiliariaId) === null) {
            $_SESSION['flash_error'] = 'Imobiliária inválida.';
            redirect('/admin/bi');
        }

        if (!preg_match('/^\d{4}-\d{2}$/', $refMonth)) {
            $_SESSION['flash_error'] = 'Mês inválido.';
            redirect('/admin/bi/edit?imobiliaria_id=' . $imobiliariaId);
        }

        try {
            $this->kpiModel->deleteMonth($imobiliariaId, $refMonth);
            $authUser = $this->authService->user();
            $this->kpiService->realinharSnapshotPublicado($imobiliariaId, (int) ($authUser['id'] ?? 0));
            $_SESSION['flash_success'] = 'Relatório de ' . $this->kpiService->monthLabel($refMonth) . ' excluído.';
        } catch (Throwable $exception) {
            app_log('admin.kpis.delete_month_failed', [
                'imobiliaria_id' => $imobiliariaId,
                'ref_month' => $refMonth,
                'error' => $exception->getMessage(),
            ]);
            $_SESSION['flash_error'] = 'Não foi possível excluir o mês.';
        }

        redirect('/admin/bi/edit?imobiliaria_id=' . $imobiliariaId);
    }

    public function syncSolicitacoes(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();

        $imobiliariaId = (int) ($_POST['imobiliaria_id'] ?? 0);
        if ($imobiliariaId <= 0 || $this->findImobiliaria($imobiliariaId) === null) {
            $_SESSION['flash_error'] = 'Imobiliária inválida.';
            redirect('/admin/bi');
        }

        if (!$this->solicitacaoApiService->isConfigured()) {
            $_SESSION['flash_error'] = 'API de solicitações não configurada.';
            redirect('/admin/bi/edit?imobiliaria_id=' . $imobiliariaId);
        }

        $refMonth = trim((string) ($_POST['solicitacoes_ref_month'] ?? ''));
        if (!preg_match('/^\d{4}-\d{2}$/', $refMonth)) {
            $refMonth = $this->kpiService->currentMonth();
        }

        $live = $this->solicitacaoApiService->fetchDashboard($imobiliariaId, $refMonth);
        if ($live === null) {
            $detail = $this->solicitacaoApiService->getLastError();
            $_SESSION['flash_error'] = 'Não foi possível buscar solicitações na API externa.'
                . ($detail !== null && $detail !== '' ? ' ' . $detail : '');
            redirect('/admin/bi/edit?imobiliaria_id=' . $imobiliariaId . '&month=' . urlencode($refMonth));
        }

        $existing = $this->kpiModel->findByImobiliaria($imobiliariaId) ?? [];
        $historyByMonth = [];
        foreach ($this->kpiModel->listMonths($imobiliariaId) as $entry) {
            $historyByMonth[$entry['ref_month']] = $entry;
        }

        $applied = $this->kpiService->applyLiveSolicitacoesToAdmin($existing, $historyByMonth, $live);
        $kpi = $applied['kpi'];
        $historyByMonth = $applied['historyByMonth'];

        $imoveisAtuais = (int) ($historyByMonth[$refMonth]['imoveis_ativos'] ?? $kpi['imoveis_ativos'] ?? 0);
        $prevMonth = $this->kpiService->previousMonth($refMonth);
        $prevImoveis = (int) ($historyByMonth[$prevMonth]['imoveis_ativos'] ?? 0);

        $metrics = [
            'imoveis_ativos' => $imoveisAtuais,
            'apolice_particular' => (int) ($kpi['apolice_particular'] ?? 0),
            'seguro_kss' => (int) ($kpi['seguro_kss'] ?? 0),
            'seguros_convencionais' => (int) ($kpi['seguros_convencionais'] ?? 0),
            'cobertura_especial_temporaria' => (int) ($kpi['cobertura_especial_temporaria'] ?? 0),
            'isencao_especial' => (int) ($kpi['isencao_especial'] ?? 0),
            'sem_aceitacao_total' => (int) ($kpi['sem_aceitacao_total'] ?? 50),
            'sem_aceitacao_comercial' => (int) ($kpi['sem_aceitacao_comercial'] ?? 40),
            'sem_aceitacao_residencial' => (int) ($kpi['sem_aceitacao_residencial'] ?? 10),
            'formalizados_imobiliaria' => (int) ($kpi['formalizados_imobiliaria'] ?? 50),
            'comunicacao_alto_risco' => (int) ($kpi['comunicacao_alto_risco'] ?? 50),
            'contratos_ksi_sem_amparo' => (int) ($kpi['contratos_ksi_sem_amparo'] ?? 0),
            'contratos_ksi_cobertura_definitiva' => (int) ($kpi['contratos_ksi_cobertura_definitiva'] ?? 0),
            'garantia_porto' => (int) ($kpi['garantia_porto'] ?? 0),
            'garantia_pottencial' => (int) ($kpi['garantia_pottencial'] ?? 0),
            'garantia_too' => (int) ($kpi['garantia_too'] ?? 0),
            'garantia_credaluga' => (int) ($kpi['garantia_credaluga'] ?? 0),
            'garantia_capitalizacao' => (int) ($kpi['garantia_capitalizacao'] ?? 0),
            'variacao_mes_anterior' => $this->kpiService->calcularVariacao($imoveisAtuais, $prevImoveis),
            'solicitacoes_ref_month' => (string) ($kpi['solicitacoes_ref_month'] ?? $refMonth),
            'solicitacoes_concluidas' => (int) ($kpi['solicitacoes_concluidas'] ?? 0),
            'solicitacoes_em_aberto' => (int) ($kpi['solicitacoes_em_aberto'] ?? 0),
            'solicitacoes_canceladas' => (int) ($kpi['solicitacoes_canceladas'] ?? 0),
            'valor_mo_custeado' => $kpi['valor_mo_custeado'] ?? null,
            'valor_fatura_atual' => $kpi['valor_fatura_atual'] ?? null,
            'percentual_repasse' => $kpi['percentual_repasse'] ?? null,
        ];

        $authUser = $this->authService->user();
        // Totais da API são de todo o período: o mês guarda só o recorte mensal do histórico.
        $mesApi = $historyByMonth[$refMonth] ?? [];

        try {
            $this->kpiModel->upsert($imobiliariaId, $metrics, (int) ($authUser['id'] ?? 0));
            $this->kpiModel->upsertMonth($imobiliariaId, [
                'ref_month' => $refMonth,
                'imoveis_ativos' => $imoveisAtuais,
                'solicitacoes_concluidas' => (int) ($mesApi['solicitacoes_concluidas'] ?? 0),
                'solicitacoes_em_aberto' => (int) ($mesApi['solicitacoes_em_aberto'] ?? 0),
                'solicitacoes_canceladas' => 0,
            ]);
            $this->kpiService->realinharSnapshotPublicado($imobiliariaId, (int) ($authUser['id'] ?? 0));
            $_SESSION['flash_success'] = 'Solicitações sincronizadas da API (agendadas e concluídas de todo o período).';
        } catch (Throwable $exception) {
            app_log('admin.kpis.sync_failed', ['imobiliaria_id' => $imobiliariaId, 'error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = 'Falha ao salvar solicitações sincronizadas.';
        }

        redirect('/admin/bi/edit?imobiliaria_id=' . $imobiliariaId . '&month=' . urlencode($refMonth));
    }

    public function legacyIndexRedirect(): void
    {
        redirect('/admin/bi');
    }

    public function legacyEditRedirect(): void
    {
        $query = trim((string) ($_SERVER['QUERY_STRING'] ?? ''));
        redirect('/admin/bi/edit' . ($query !== '' ? '?' . $query : ''));
    }

    /**
     * @param array{id:int,name:string} $imobiliaria
     */
    private function showManage(array $imobiliaria): void
    {
        $imobiliariaId = (int) $imobiliaria['id'];
        $months = [];
        foreach ($this->kpiModel->listMonths($imobiliariaId) as $entry) {
            $entry['label'] = $this->kpiService->monthLabel((string) $entry['ref_month']);
            $months[] = $entry;
        }

        $this->view('admin/kpis/manage', [
            'authUser' => $this->authService->user(),
            'imobiliaria' => $imobiliaria,
            'months' => $months,
            'error' => $_SESSION['flash_error'] ?? null,
            'success' => $_SESSION['flash_success'] ?? null,
        ]);

        unset($_SESSION['flash_error'], $_SESSION['flash_success']);
    }

    /**
     * @param array{id:int,name:string} $imobiliaria
     */
    private function showMonthForm(array $imobiliaria, string $monthParam): void
    {
        $imobiliariaId = (int) $imobiliaria['id'];
        $isNew = ($monthParam === 'new');
        $refMonth = $isNew ? $this->kpiService->currentMonth() : $monthParam;

        if (!$isNew && !preg_match('/^\d{4}-\d{2}$/', $refMonth)) {
            $_SESSION['flash_error'] = 'Mês inválido.';
            redirect('/admin/bi/edit?imobiliaria_id=' . $imobiliariaId);
        }

        $kpi = $this->kpiModel->findByImobiliaria($imobiliariaId);
        $monthEntry = $isNew ? [] : ($this->kpiModel->findMonth($imobiliariaId, $refMonth) ?? []);

        if (!$isNew && $monthEntry === []) {
            $_SESSION['flash_error'] = 'Mês não encontrado. Use Adicionar mês para cadastrar.';
            redirect('/admin/bi/edit?imobiliaria_id=' . $imobiliariaId);
        }

        $historyByMonth = [];
        foreach ($this->kpiModel->listMonths($imobiliariaId) as $entry) {
            $historyByMonth[$entry['ref_month']] = $entry;
        }

        $apiConfigured = $this->solicitacaoApiService->isConfigured();
        $apiOk = false;
        $apiWarning = null;

        if ($apiConfigured) {
            $live = $this->solicitacaoApiService->fetchDashboard($imobiliariaId, $refMonth);
            if ($live !== null) {
                $applied = $this->kpiService->applyLiveSolicitacoesToAdmin($kpi, $historyByMonth, $live);
                $historyByMonth = $applied['historyByMonth'];

                // Mês ainda não salvo: pré-preenche pela API. Mês existente mantém o que foi editado à mão.
                if ($monthEntry === []) {
                    $kpi = $applied['kpi'];
                    if (isset($historyByMonth[$refMonth])) {
                        $monthEntry = array_merge($monthEntry, $historyByMonth[$refMonth]);
                    }
                }

                $apiOk = true;
            } else {
                $detail = $this->solicitacaoApiService->getLastError();
                $apiWarning = 'Não foi possível carregar solicitações do Assist360. Exibindo dados salvos localmente.'
                    . ($detail !== null && $detail !== '' ? ' Motivo: ' . $detail : '');
            }
        }

        if (!is_array($kpi)) {
            $kpi = [];
        }

        $imoveisAtuais = (int) ($monthEntry['imoveis_ativos'] ?? $kpi['imoveis_ativos'] ?? 0);
        $prevMonth = $this->kpiService->previousMonth($refMonth);
        $prevImoveis = (int) ($historyByMonth[$prevMonth]['imoveis_ativos'] ?? 0);

        // Valor salvo manualmente tem prioridade; sem valor, mostra o cálculo automático.
        if (($kpi['variacao_mes_anterior'] ?? null) === null) {
            $kpi['variacao_mes_anterior'] = $this->kpiService->calcularVariacao($imoveisAtuais, $prevImoveis);
        }

        $kpi['solicitacoes_ref_month'] = $refMonth;

        $this->view('admin/kpis/form', [
            'authUser' => $this->authService->user(),
            'imobiliaria' => $imobiliaria,
            'kpi' => $kpi,
            'monthEntry' => $monthEntry,
            'refMonth' => $refMonth,
            'monthLabel' => $this->kpiService->monthLabel($refMonth),
            'isNew' => $isNew,
            'previousMonthRef' => $prevMonth,
            'apiConfigured' => $apiConfigured,
            'apiOk' => $apiOk,
            'apiWarning' => $apiWarning,
            'currentMonth' => $this->kpiService->currentMonth(),
            'error' => $_SESSION['flash_error'] ?? null,
            'success' => $_SESSION['flash_success'] ?? null,
        ]);

        unset($_SESSION['flash_error'], $_SESSION['flash_success']);
    }

    private function findImobiliaria(int $id): ?array
    {
        foreach ($this->adminUserModel->listImobiliarias() as $imobiliaria) {
            if ((int) $imobiliaria['id'] === $id) {
                return $imobiliaria;
            }
        }

        return null;
    }

    private function nonNegativeInt(mixed $value): int
    {
        $intValue = (int) trim((string) $value);

        return max(0, $intValue);
    }

    private function nullableFloat(mixed $value): ?float
    {
        $raw = str_replace(',', '.', trim((string) $value));

        return is_numeric($raw) ? round((float) $raw, 2) : null;
    }

    private function nullableMoney(mixed $value): ?float
    {
        $raw = trim((string) $value);
        if ($raw === '') {
            return null;
        }

        $raw = str_replace(['R$', ' '], '', $raw);
        $raw = str_replace("\u{00a0}", '', $raw);
        if (str_contains($raw, ',')) {
            $raw = str_replace('.', '', $raw);
            $raw = str_replace(',', '.', $raw);
        }

        if (!is_numeric($raw)) {
            return null;
        }

        $amount = round((float) $raw, 2);

        return $amount > 0 ? $amount : null;
    }

    private function nullableAmount(mixed $value): ?float
    {
        $raw = trim((string) $value);
        if ($raw === '') {
            return null;
        }

        $raw = str_replace(['R$', '%', ' '], '', $raw);
        $raw = str_replace("\u{00a0}", '', $raw);
        if (str_contains($raw, ',')) {
            $raw = str_replace('.', '', $raw);
            $raw = str_replace(',', '.', $raw);
        }

        if (!is_numeric($raw)) {
            return null;
        }

        return round((float) $raw, 2);
    }

    private function nullablePercent(mixed $value): ?float
    {
        $amount = $this->nullableAmount($value);
        if ($amount === null) {
            return null;
        }

        return max(0.0, min(100.0, $amount));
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
