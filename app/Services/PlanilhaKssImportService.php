<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\ContratoSemAceitacaoModel;
use App\Models\GarantiaConsultorModel;
use App\Models\KpiModel;
use App\Models\PlanilhaImportacaoModel;
use App\Models\SinistroModel;
use RuntimeException;
use Throwable;

final class PlanilhaKssImportService
{
    public function __construct(
        private readonly PlanilhaKssParser $parser = new PlanilhaKssParser(),
        private readonly KpiModel $kpiModel = new KpiModel(),
        private readonly KpiService $kpiService = new KpiService(),
        private readonly GarantiaConsultorModel $garantiaModel = new GarantiaConsultorModel(),
        private readonly ContratoSemAceitacaoModel $contratoModel = new ContratoSemAceitacaoModel(),
        private readonly SinistroModel $sinistroModel = new SinistroModel(),
        private readonly PlanilhaImportacaoModel $historico = new PlanilhaImportacaoModel(),
    ) {
    }

    /**
     * @param list<array<string, mixed>> $imobiliarias
     * @return array{
     *   bi:int,garantias:int,contratos:int,sinistros:int,
     *   erros:list<string>,avisos:list<string>,
     *   imobiliarias:list<string>
     * }
     */
    public function import(string $path, array $imobiliarias, int $adminId, string $arquivo = 'planilha.xlsx'): array
    {
        $parsed = $this->parser->parseFile($path);
        $index = $this->indexImobiliarias($imobiliarias);
        $erros = $parsed['avisos'];
        $avisos = [];
        $nomes = [];

        $biReady = [];
        foreach ($parsed['bi'] as $row) {
            $id = $this->resolveId($row['imobiliaria'], $index);
            if ($id === null) {
                $erros[] = 'BI: imobiliária não cadastrada: ' . $row['imobiliaria'];
                continue;
            }
            if (!empty($row['_aviso'])) {
                $avisos[] = (string) $row['_aviso'];
            }
            $row['imobiliaria_id'] = $id;
            $biReady[] = $row;
            $nomes[$id] = $row['imobiliaria'];
        }

        $garantiasReady = [];
        foreach ($parsed['garantias'] as $row) {
            $id = $this->resolveId($row['imobiliaria'], $index);
            if ($id === null) {
                $erros[] = 'Garantias: imobiliária não cadastrada: ' . $row['imobiliaria'];
                continue;
            }
            $row['imobiliaria_id'] = $id;
            $garantiasReady[] = $row;
            $nomes[$id] = $row['imobiliaria'];
        }

        $contratosReady = [];
        foreach ($parsed['contratos'] as $row) {
            $id = $this->resolveId($row['imobiliaria'], $index);
            if ($id === null) {
                $erros[] = 'Sem aceitação: imobiliária não cadastrada: ' . $row['imobiliaria'];
                continue;
            }
            $row['imobiliaria_id'] = $id;
            $contratosReady[] = $row;
            $nomes[$id] = $row['imobiliaria'];
        }

        $sinistrosReady = [];
        foreach ($parsed['sinistros'] as $row) {
            $id = $this->resolveId($row['imobiliaria'], $index);
            if ($id === null) {
                $erros[] = 'Sinistros: imobiliária não cadastrada: ' . $row['imobiliaria'];
                continue;
            }
            $row['imobiliaria_id'] = $id;
            $sinistrosReady[] = $row;
            $nomes[$id] = $row['imobiliaria'];
        }

        if ($biReady === [] && $garantiasReady === [] && $contratosReady === [] && $sinistrosReady === []) {
            throw new RuntimeException(
                $erros !== []
                    ? implode(' ', $erros)
                    : 'Nada para importar. Confira o nome das imobiliárias e as abas da planilha.'
            );
        }

        $this->historico->ensureSchema();
        $this->kpiModel->ensureSchema();
        $this->garantiaModel->ensureSchema();
        $this->contratoModel->ensureSchema();
        $this->sinistroModel->ensureSchema();

        $itens = [];
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            foreach ($biReady as $row) {
                $itens[] = $this->persistBi($row, $adminId);
            }
            foreach ($garantiasReady as $row) {
                $itens[] = $this->persistGarantia($row);
            }
            foreach ($contratosReady as $row) {
                $itens[] = $this->persistContrato($row);
            }
            foreach ($sinistrosReady as $row) {
                $itens[] = $this->persistSinistro($row);
            }
            $loteId = $this->historico->create([
                'arquivo' => $arquivo,
                'bi_qtd' => count($biReady),
                'garantias_qtd' => count($garantiasReady),
                'contratos_qtd' => count($contratosReady),
                'sinistros_qtd' => count($sinistrosReady),
                'itens' => $itens,
                'avisos' => array_values(array_unique(array_merge($avisos, $erros))),
            ]);
            if ($pdo->inTransaction()) {
                $pdo->commit();
            }
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }

        return [
            'id' => $loteId,
            'bi' => count($biReady),
            'garantias' => count($garantiasReady),
            'contratos' => count($contratosReady),
            'sinistros' => count($sinistrosReady),
            'erros' => $erros,
            'avisos' => $avisos,
            'imobiliarias' => array_values($nomes),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function historico(int $limit = 30): array
    {
        return $this->historico->list($limit);
    }

    public function reverter(int $id): void
    {
        $lote = $this->historico->find($id);
        if ($lote === null) {
            throw new RuntimeException('Envio não encontrado.');
        }
        if (!empty($lote['reverted_at'])) {
            throw new RuntimeException('Este envio já foi revertido.');
        }

        $this->kpiModel->ensureSchema();
        $this->garantiaModel->ensureSchema();
        $this->contratoModel->ensureSchema();
        $this->sinistroModel->ensureSchema();

        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            foreach (array_reverse($lote['itens']) as $item) {
                $this->reverterItem($item);
            }
            $this->historico->markReverted($id);
            if ($pdo->inTransaction()) {
                $pdo->commit();
            }
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function persistBi(array $row, int $adminId): array
    {
        $imobiliariaId = (int) $row['imobiliaria_id'];
        $refMonth = (string) $row['ref_month'];
        $antesKpi = $this->kpiModel->findByImobiliaria($imobiliariaId);
        $antesMes = $this->kpiModel->findMonth($imobiliariaId, $refMonth);
        $prev = $this->kpiModel->findMonth($imobiliariaId, $this->kpiService->previousMonth($refMonth));
        $variacao = $this->kpiService->calcularVariacao(
            (int) $row['imoveis_ativos'],
            (int) ($prev['imoveis_ativos'] ?? 0)
        );

        $metrics = $row;
        unset($metrics['imobiliaria'], $metrics['imobiliaria_id'], $metrics['_linha'], $metrics['_aviso']);
        $metrics['solicitacoes_ref_month'] = $refMonth;
        $metrics['variacao_mes_anterior'] = $variacao;

        $this->kpiModel->upsert($imobiliariaId, $metrics, $adminId);
        $this->kpiModel->upsertMonth($imobiliariaId, [
            'ref_month' => $refMonth,
            'imoveis_ativos' => (int) $row['imoveis_ativos'],
            'solicitacoes_concluidas' => (int) $row['solicitacoes_concluidas'],
            'solicitacoes_em_aberto' => (int) $row['solicitacoes_em_aberto'],
            'solicitacoes_canceladas' => (int) $row['solicitacoes_canceladas'],
        ]);
        $this->kpiService->realinharSnapshotPublicado($imobiliariaId, $adminId);

        return [
            'tipo' => 'bi',
            'resumo' => $row['imobiliaria'] . ' · ' . $refMonth . ' · ' . (int) $row['imoveis_ativos'] . ' imóveis',
            'antes' => ['kpi' => $antesKpi, 'month' => $antesMes],
            'ref' => ['imobiliaria_id' => $imobiliariaId, 'ref_month' => $refMonth],
        ];
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function persistGarantia(array $row): array
    {
        $existing = $this->garantiaModel->findByKey(
            (int) $row['imobiliaria_id'],
            (string) $row['consultor'],
            (string) $row['ref_date']
        );
        $this->garantiaModel->save($existing['id'] ?? null, $row);

        return [
            'tipo' => 'garantia',
            'resumo' => $row['imobiliaria'] . ' · ' . $row['consultor'] . ' · ' . $row['ref_date']
                . ' · ' . (int) $row['cotacoes'] . ' cotações',
            'antes' => $existing,
            'ref' => [
                'imobiliaria_id' => (int) $row['imobiliaria_id'],
                'consultor' => (string) $row['consultor'],
                'ref_date' => (string) $row['ref_date'],
            ],
        ];
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function persistContrato(array $row): array
    {
        $existing = $this->contratoModel->findByContrato(
            (int) $row['imobiliaria_id'],
            (string) $row['contrato_ksi']
        );
        $this->contratoModel->save($existing['id'] ?? null, $row);

        return [
            'tipo' => 'contrato',
            'resumo' => $row['imobiliaria'] . ' · ' . $row['contrato_ksi'] . ' · ' . $row['inquilino'],
            'antes' => $existing,
            'ref' => [
                'imobiliaria_id' => (int) $row['imobiliaria_id'],
                'contrato_ksi' => (string) $row['contrato_ksi'],
            ],
        ];
    }

    /**
     * @param array<string, mixed> $item
     */
    private function reverterItem(array $item): void
    {
        $tipo = (string) ($item['tipo'] ?? '');
        $antes = $item['antes'] ?? null;
        $ref = is_array($item['ref'] ?? null) ? $item['ref'] : [];

        if ($tipo === 'bi') {
            $imobiliariaId = (int) ($ref['imobiliaria_id'] ?? 0);
            $refMonth = (string) ($ref['ref_month'] ?? '');
            $kpi = is_array($antes) ? ($antes['kpi'] ?? null) : null;
            $month = is_array($antes) ? ($antes['month'] ?? null) : null;
            if (is_array($kpi)) {
                $this->kpiModel->upsert($imobiliariaId, $kpi, 0);
            } elseif ($imobiliariaId > 0) {
                Database::connection()->prepare('DELETE FROM imobiliaria_kpis WHERE imobiliaria_id = :id')
                    ->execute([':id' => $imobiliariaId]);
            }
            if (is_array($month) && $refMonth !== '') {
                $this->kpiModel->upsertMonth($imobiliariaId, $month);
            } elseif ($imobiliariaId > 0 && $refMonth !== '') {
                $this->kpiModel->deleteMonth($imobiliariaId, $refMonth);
            }

            return;
        }

        if ($tipo === 'garantia') {
            if (is_array($antes) && !empty($antes['id'])) {
                $this->garantiaModel->save((int) $antes['id'], $antes);
                return;
            }
            $atual = $this->garantiaModel->findByKey(
                (int) ($ref['imobiliaria_id'] ?? 0),
                (string) ($ref['consultor'] ?? ''),
                (string) ($ref['ref_date'] ?? '')
            );
            if ($atual !== null) {
                $this->garantiaModel->delete((int) $atual['id']);
            }

            return;
        }

        if ($tipo === 'contrato') {
            if (is_array($antes) && !empty($antes['id'])) {
                $this->contratoModel->save((int) $antes['id'], $antes);
                return;
            }
            $atual = $this->contratoModel->findByContrato(
                (int) ($ref['imobiliaria_id'] ?? 0),
                (string) ($ref['contrato_ksi'] ?? '')
            );
            if ($atual !== null) {
                $this->contratoModel->delete((int) $atual['id']);
            }

            return;
        }

        if ($tipo === 'sinistro') {
            if (is_array($antes) && !empty($antes['id'])) {
                $this->sinistroModel->saveSinistro((int) $antes['id'], $antes);
                return;
            }
            $atual = $this->sinistroModel->findByChave(
                (int) ($ref['imobiliaria_id'] ?? 0),
                (string) ($ref['contrato_ksi'] ?? ''),
                (string) ($ref['produto'] ?? '')
            );
            if ($atual !== null) {
                $this->sinistroModel->deleteSinistro((int) $atual['id']);
            }
        }
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function persistSinistro(array $row): array
    {
        $existing = $this->sinistroModel->findByChave(
            (int) $row['imobiliaria_id'],
            (string) $row['contrato_ksi'],
            (string) $row['produto']
        );
        $this->sinistroModel->saveSinistro(
            isset($existing['id']) ? (int) $existing['id'] : null,
            $row
        );

        return [
            'tipo' => 'sinistro',
            'resumo' => $row['imobiliaria'] . ' · ' . $row['contrato_ksi'] . ' · ' . $row['produto'] . ' · ' . $row['status'],
            'antes' => $existing,
            'ref' => [
                'imobiliaria_id' => (int) $row['imobiliaria_id'],
                'contrato_ksi' => (string) $row['contrato_ksi'],
                'produto' => (string) $row['produto'],
            ],
        ];
    }

    /**
     * @param list<array<string, mixed>> $imobiliarias
     * @return array<string, int>
     */
    public function indexImobiliarias(array $imobiliarias): array
    {
        $index = [];
        foreach ($imobiliarias as $imobiliaria) {
            $id = (int) ($imobiliaria['id'] ?? 0);
            $name = (string) ($imobiliaria['name'] ?? '');
            if ($id <= 0 || $name === '') {
                continue;
            }
            $index[$this->parser->normalizeName($name)] = $id;
        }

        return $index;
    }

    /**
     * @param array<string, int> $index
     */
    public function resolveId(string $name, array $index): ?int
    {
        return $index[$this->parser->normalizeName($name)] ?? null;
    }
}
