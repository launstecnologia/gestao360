<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\AdminUserModel;
use App\Models\GarantiaConsultorModel;
use App\Services\AuthService;
use App\Services\KpiService;
use Throwable;

final class GarantiaController extends Controller
{
    public function __construct(
        private readonly AuthService $authService = new AuthService(),
        private readonly GarantiaConsultorModel $consultorModel = new GarantiaConsultorModel(),
        private readonly KpiService $kpiService = new KpiService(),
        private readonly AdminUserModel $adminUserModel = new AdminUserModel(),
    ) {
    }

    public function index(): void
    {
        if (!$this->authService->check()) {
            redirect('/');
        }

        $user = $this->authService->user() ?? [];
        $isAdmin = !empty($user['is_admin']);
        $imobiliariaId = $this->imobiliariaId($user);

        $padrao = GarantiaConsultorModel::periodoMesAtual();
        $dataDe = trim((string) ($_GET['data_de'] ?? ''));
        $dataAte = trim((string) ($_GET['data_ate'] ?? ''));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dataDe)) {
            $dataDe = $padrao['data_de'];
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dataAte)) {
            $dataAte = $padrao['data_ate'];
        }
        if ($dataDe > $dataAte) {
            [$dataDe, $dataAte] = [$dataAte, $dataDe];
        }
        $filters = [
            'imobiliaria_id' => $imobiliariaId !== null && $imobiliariaId > 0 ? $imobiliariaId : null,
            'consultor' => trim((string) ($_GET['consultor'] ?? '')),
            'data_de' => $dataDe,
            'data_ate' => $dataAte,
        ];

        $rows = [];
        try {
            $rows = $imobiliariaId === -1 ? [] : $this->consultorModel->list($filters);
            $resumo = $this->consultorModel->summarize($rows);
            $ranking = $this->consultorModel->ranking($rows);
            $consultores = $imobiliariaId === -1 ? [] : $this->consultorModel->listConsultores($filters['imobiliaria_id']);
            $kpi = $imobiliariaId === -1
                ? ['has_carteira' => false, 'garantias' => ['items' => [], 'total' => 0, 'percent_carteira' => 0]]
                : $this->kpiService->getDashboardData($filters['imobiliaria_id']);
        } catch (Throwable $exception) {
            app_log('garantias.index_failed', ['error' => $exception->getMessage()]);
            $rows = [];
            $resumo = $this->consultorModel->summarize([]);
            $ranking = [];
            $consultores = [];
            $kpi = ['has_carteira' => false, 'garantias' => []];
        }

        $imobiliarias = [];
        if ($isAdmin) {
            try {
                $imobiliarias = $this->adminUserModel->listImobiliarias();
            } catch (Throwable) {
                $imobiliarias = [];
            }
        }

        $nomesImobiliarias = [];
        foreach ($imobiliarias as $imobiliaria) {
            $nomesImobiliarias[(int) ($imobiliaria['id'] ?? 0)] = (string) ($imobiliaria['name'] ?? '');
        }
        if (!$isAdmin && $imobiliariaId !== null && $imobiliariaId > 0) {
            $nomesImobiliarias[$imobiliariaId] = (string) ($user['name'] ?? $nomesImobiliarias[$imobiliariaId] ?? ('Imobiliária #' . $imobiliariaId));
        }

        $this->view('dashboard/garantias', [
            'user' => $user,
            'isAdmin' => $isAdmin,
            'rows' => $rows,
            'resumo' => $resumo,
            'ranking' => $ranking,
            'consultores' => $consultores,
            'imobiliarias' => $imobiliarias,
            'filters' => $filters,
            'kpi' => $kpi,
            'titulosPorImobiliaria' => $this->consultorModel->titulosPorImobiliaria($rows, $nomesImobiliarias),
        ]);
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
