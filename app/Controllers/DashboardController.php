<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\AdminUserModel;
use App\Models\ContratoSemAceitacaoModel;
use App\Models\GarantiaConsultorModel;
use App\Services\Assist360LinkService;
use App\Services\AuthService;
use App\Services\KpiService;
use App\Services\SsoService;
use Throwable;

final class DashboardController extends Controller
{
    public function __construct(
        private readonly AuthService $authService = new AuthService(),
        private readonly SsoService $ssoService = new SsoService(),
        private readonly KpiService $kpiService = new KpiService(),
        private readonly AdminUserModel $adminUserModel = new AdminUserModel(),
        private readonly Assist360LinkService $assist360LinkService = new Assist360LinkService(),
        private readonly GarantiaConsultorModel $garantiaConsultorModel = new GarantiaConsultorModel(),
    ) {
    }

    public function index(): void
    {
        if (!$this->authService->check()) {
            redirect('/');
        }

        $user = $this->authService->user() ?? [];
        $isAdmin = !empty($user['is_admin']);
        $assist = $this->assistContext($user);

        $this->view('dashboard/index', [
            'user' => $user,
            'isAdmin' => $isAdmin,
            'assistPublicUrl' => $assist['url'],
            'assistImobiliariaNome' => $assist['nome'],
        ]);
    }

    public function assistencia(): void
    {
        redirect('/dashboard');
    }

    public function semAceitacao(): void
    {
        if (!$this->authService->check()) {
            redirect('/');
        }

        $user = $this->authService->user() ?? [];
        $isAdmin = !empty($user['is_admin']);
        $imobiliariaId = $isAdmin
            ? ((int) ($_GET['imobiliaria_id'] ?? 0) ?: null)
            : ((int) ($user['imobiliaria_id'] ?? 0) ?: -1);

        $tipo = strtolower(trim((string) ($_GET['tipo'] ?? '')));
        if (!in_array($tipo, ['residencial', 'comercial'], true)) {
            $tipo = null;
        }

        $notificadoRaw = trim((string) ($_GET['notificado'] ?? ''));
        $notificado = $notificadoRaw === '1' ? true : ($notificadoRaw === '0' ? false : null);
        $q = trim((string) ($_GET['q'] ?? ''));

        $contratos = [];
        $imobiliariaNomes = [];
        try {
            if ($isAdmin) {
                foreach ($this->adminUserModel->listImobiliarias() as $imobiliaria) {
                    $imobiliariaNomes[(int) $imobiliaria['id']] = (string) $imobiliaria['name'];
                }
            }

            $contratos = $imobiliariaId === -1
                ? []
                : (new ContratoSemAceitacaoModel())->list($imobiliariaId, [
                    'tipo' => $tipo,
                    'notificado' => $notificado,
                    'q' => $q,
                ]);

            foreach ($contratos as &$contrato) {
                $id = (int) ($contrato['imobiliaria_id'] ?? 0);
                $contrato['imobiliaria_nome'] = $imobiliariaNomes[$id]
                    ?? (string) ($user['name'] ?? ('Imobiliária #' . $id));
            }
            unset($contrato);
        } catch (Throwable $exception) {
            app_log('dashboard.sem_aceitacao_failed', ['error' => $exception->getMessage()]);
        }

        $this->view('dashboard/sem-aceitacao', [
            'user' => $user,
            'isAdmin' => $isAdmin,
            'contratos' => $contratos,
            'selectedImobiliariaId' => ($imobiliariaId !== null && $imobiliariaId > 0) ? $imobiliariaId : null,
            'selectedTipo' => $tipo,
            'selectedNotificado' => $notificado,
            'searchQ' => $q,
            'showImobiliariaColumn' => $isAdmin && ($imobiliariaId === null || $imobiliariaId <= 0),
        ]);
    }

    public function beneficios(): void
    {
        if (!$this->authService->check()) {
            redirect('/');
        }

        $user = $this->authService->user() ?? [];
        $this->view('dashboard/beneficios', [
            'user' => $user,
            'isAdmin' => !empty($user['is_admin']),
        ]);
    }

    public function bi(): void
    {
        if (!$this->authService->check()) {
            redirect('/');
        }

        $user = $this->authService->user() ?? [];
        $isAdmin = !empty($user['is_admin']);
        $context = $this->loadKpiContext($user, $isAdmin);

        $this->view('dashboard/bi', array_merge($context, [
            'user' => $user,
            'isAdmin' => $isAdmin,
            'canManageBi' => $isAdmin,
            'success' => $_SESSION['flash_success'] ?? null,
            'error' => $_SESSION['flash_error'] ?? null,
        ]));
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);
    }

    public function legacyKpisRedirect(): void
    {
        $query = trim((string) ($_SERVER['QUERY_STRING'] ?? ''));
        redirect('/dashboard/bi' . ($query !== '' ? '?' . $query : ''));
    }

    /**
     * @param array<string, mixed> $user
     */
    private function loadKpiContext(array $user, bool $isAdmin): array
    {
        $userImobiliariaId = isset($user['imobiliaria_id']) ? (int) $user['imobiliaria_id'] : 0;

        if ($isAdmin) {
            $imobiliariaIdRaw = trim((string) ($_GET['imobiliaria_id'] ?? ''));
            $selectedImobiliariaId = $imobiliariaIdRaw !== '' ? (int) $imobiliariaIdRaw : null;
        } else {
            // Usuário da imobiliária só vê a própria carteira.
            $selectedImobiliariaId = $userImobiliariaId > 0 ? $userImobiliariaId : -1;
        }

        try {
            $imobiliarias = $isAdmin ? $this->adminUserModel->listImobiliarias() : [];
            if (!$isAdmin && $userImobiliariaId > 0) {
                $imobiliarias = [[
                    'id' => $userImobiliariaId,
                    'name' => (string) ($user['name'] ?? ('Imobiliária #' . $userImobiliariaId)),
                ]];
            }

            $kpi = $selectedImobiliariaId === -1
                ? $this->emptyKpiPayload(null)
                : $this->kpiService->getDashboardData(
                    $selectedImobiliariaId !== null && $selectedImobiliariaId > 0
                        ? $selectedImobiliariaId
                        : null
                );
        } catch (Throwable $exception) {
            app_log('dashboard.kpi_failed', ['error' => $exception->getMessage()]);
            $imobiliarias = [];
            $kpi = $this->emptyKpiPayload(
                $selectedImobiliariaId !== null && $selectedImobiliariaId > 0
                    ? $selectedImobiliariaId
                    : null
            );
        }

        $resolvedImobiliariaId = ($selectedImobiliariaId !== null && $selectedImobiliariaId > 0)
            ? $selectedImobiliariaId
            : null;
        $garantiaFilters = $this->garantiaFilters($resolvedImobiliariaId);
        $garantiaFunil = [
            'totais' => [],
            'percentuais' => [],
            'percentuais_valor' => [],
        ];
        $garantiaRanking = [];
        $garantiaConsultores = [];
        $funilRows = [];
        if ($selectedImobiliariaId !== -1) {
            try {
                $funilRows = $this->garantiaConsultorModel->list($garantiaFilters);
                $garantiaFunil = $this->garantiaConsultorModel->summarize($funilRows);
                $garantiaRanking = $this->garantiaConsultorModel->ranking($funilRows);
                $garantiaConsultores = $this->garantiaConsultorModel->listConsultores($resolvedImobiliariaId);
            } catch (Throwable $exception) {
                app_log('dashboard.garantia_funil_failed', ['error' => $exception->getMessage()]);
            }
        }

        $nomesImobiliarias = [];
        foreach ($imobiliarias as $imobiliaria) {
            $nomesImobiliarias[(int) ($imobiliaria['id'] ?? 0)] = (string) ($imobiliaria['name'] ?? '');
        }

        return [
            'kpi' => $kpi,
            'imobiliarias' => $imobiliarias,
            'selectedImobiliariaId' => $resolvedImobiliariaId,
            'garantiaFunil' => $garantiaFunil,
            'garantiaFilters' => $garantiaFilters,
            'garantiaConsultores' => $garantiaConsultores,
            'garantiaRanking' => $garantiaRanking,
            'titulosPorImobiliaria' => $this->garantiaConsultorModel->titulosPorImobiliaria($funilRows, $nomesImobiliarias),
        ];
    }

    /**
     * @return array{imobiliaria_id:?int,consultor:string,data_de:string,data_ate:string}
     */
    private function garantiaFilters(?int $imobiliariaId): array
    {
        $padrao = \App\Models\GarantiaConsultorModel::periodoMesAtual();
        $dataDe = $this->dateQueryParam('data_de');
        $dataAte = $this->dateQueryParam('data_ate');
        if ($dataDe === '') {
            $dataDe = $padrao['data_de'];
        }
        if ($dataAte === '') {
            $dataAte = $padrao['data_ate'];
        }
        if ($dataDe !== '' && $dataAte !== '' && $dataDe > $dataAte) {
            [$dataDe, $dataAte] = [$dataAte, $dataDe];
        }

        return [
            'imobiliaria_id' => $imobiliariaId,
            'consultor' => trim((string) ($_GET['consultor'] ?? '')),
            'data_de' => $dataDe,
            'data_ate' => $dataAte,
        ];
    }

    private function dateQueryParam(string $key): string
    {
        $raw = trim((string) ($_GET[$key] ?? ''));
        if ($raw === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) {
            return '';
        }

        $parsed = \DateTime::createFromFormat('Y-m-d', $raw);

        return ($parsed instanceof \DateTime && $parsed->format('Y-m-d') === $raw) ? $raw : '';
    }

    /**
     * @return array<string, mixed>
     */
    private function emptyKpiPayload(?int $selectedImobiliariaId): array
    {
        return [
            'has_data' => false,
            'has_solicitacoes' => false,
            'has_carteira' => false,
            'scope' => $selectedImobiliariaId !== null ? 'imobiliaria' : 'all',
            'imobiliaria_id' => $selectedImobiliariaId,
            'imobiliaria_name' => null,
            'updated_at' => null,
            'metrics' => [],
            'solicitacoes' => [],
            'categories' => [],
            'table_rows' => [],
            'chart_distribuicao' => ['labels' => [], 'data' => []],
            'chart_evolucao' => ['labels' => [], 'data' => []],
            'chart_solicitacoes' => ['labels' => [], 'datasets' => []],
        ];
    }

    public function startSso(): void
    {
        if (!$this->authService->check()) {
            redirect('/');
        }

        $target = (string) ($_GET['target'] ?? '');

        try {
            $redirectUrl = $this->ssoService->buildRedirect($target, $this->authService->user() ?? []);
            redirect($redirectUrl);
        } catch (\Throwable $exception) {
            http_response_code(400);
            echo 'Falha ao iniciar SSO: ' . e($exception->getMessage());
        }
    }

    /**
     * @param array<string, mixed> $user
     * @return array{url:?string,nome:string}
     */
    private function assistContext(array $user): array
    {
        $url = $this->assist360LinkService->tenantSolicitarUrl($user)
            ?: rtrim((string) env('ASSIST360_PUBLIC_URL', 'https://assist360.ksssolucoes.com.br'), '/');

        return [
            'url' => $url !== '' ? $url : null,
            'nome' => (string) ($user['name'] ?? 'Imobiliária'),
        ];
    }
}
