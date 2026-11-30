<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\KpiModel;

final class KpiService
{
    public const VALOR_IMOVEL = 500_000;
    public const CUSTO_ASSISTENCIA = 200;
    public const VALOR_FATURA_UNITARIO = 500;
    public const FATURA_MESES = 12;

    public function __construct(
        private readonly KpiModel $kpiModel = new KpiModel(),
        private readonly SolicitacaoApiService $solicitacaoApiService = new SolicitacaoApiService(),
    ) {
    }

    public function getDashboardData(?int $imobiliariaId): array
    {
        if ($imobiliariaId !== null) {
            $snapshot = $this->kpiModel->findByImobiliaria($imobiliariaId);
            $history = $this->kpiModel->getMonthlyHistory($imobiliariaId);
        } else {
            $snapshot = $this->kpiModel->aggregateAll();
            $history = $this->kpiModel->getAggregatedMonthlyHistory();
        }

        if ($snapshot !== null) {
            $snapshot = $this->aplicarMesPublicado($snapshot, $imobiliariaId);
        }

        if ($snapshot === null) {
            $empty = [
                'has_data' => false,
                'has_solicitacoes' => false,
                'has_carteira' => false,
                'scope' => $imobiliariaId !== null ? 'imobiliaria' : 'all',
                'imobiliaria_id' => $imobiliariaId,
                'imobiliaria_name' => null,
                'updated_at' => null,
                'metrics' => [],
                'solicitacoes' => [],
                'categories' => [],
                'table_rows' => [],
                'protecao' => [],
                'patrimonio' => [],
                'restricoes' => [],
                'garantias' => [],
                'economia' => [],
                'fatura' => [],
                'chart_distribuicao' => ['labels' => [], 'data' => []],
                'chart_protecao' => ['labels' => [], 'data' => []],
                'chart_evolucao' => ['labels' => [], 'data' => []],
                'chart_solicitacoes' => ['labels' => [], 'datasets' => []],
                'chart_garantias' => ['labels' => [], 'data' => []],
            ];

            return $this->comFaturaIndividual(
                $this->enrichDerivedMetrics($this->mergeLiveSolicitacoes($empty, $imobiliariaId)),
                $imobiliariaId
            );
        }

        $total = (int) $snapshot['imoveis_ativos'];
        $solicitacoes = $this->buildSolicitacoesPayload($snapshot, $history);
        $hasSolicitacoes = (int) ($solicitacoes['total'] ?? 0) > 0;
        $categoriesPreview = [
            (int) $snapshot['apolice_particular'],
            (int) $snapshot['seguro_kss'],
            (int) $snapshot['seguros_convencionais'],
            (int) $snapshot['cobertura_especial_temporaria'],
        ];
        $hasCarteira = $total > 0 || array_sum($categoriesPreview) > 0;
        $categories = [
            [
                'key' => 'seguro_kss',
                'label' => 'Seguro KSS',
                'value' => (int) $snapshot['seguro_kss'],
                'icon' => 'fa-shield-halved',
                'color' => 'green',
                'description' => 'Imóveis protegidos pela apólice em massa do Seguro Incêndio KSS.',
                'status' => 'Ativo',
            ],
            [
                'key' => 'cobertura_especial_temporaria',
                'label' => 'Seguro provisório KSS',
                'value' => (int) $snapshot['cobertura_especial_temporaria'],
                'icon' => 'fa-clock',
                'color' => 'orange',
                'description' => 'Imóveis protegidos provisoriamente pela KSS enquanto aguardam regularização.',
                'status' => 'Provisório',
            ],
            [
                'key' => 'seguros_convencionais',
                'label' => 'Seguro convencional KSS',
                'value' => (int) $snapshot['seguros_convencionais'],
                'icon' => 'fa-file-contract',
                'color' => 'gray',
                'description' => 'Imóveis com apólices convencionais de seguradoras parceiras.',
                'status' => 'Ativo',
            ],
            [
                'key' => 'apolice_particular',
                'label' => 'Seguro particular',
                'value' => (int) $snapshot['apolice_particular'],
                'icon' => 'fa-house',
                'color' => 'blue',
                'description' => 'Imóveis com apólice contratada individualmente pelo proprietário.',
                'status' => 'Ativo',
            ],
        ];

        foreach ($categories as &$category) {
            $category['percent'] = $total > 0 ? round(($category['value'] / $total) * 100, 1) : 0.0;
        }
        unset($category);

        $tableRows = [
            [
                'label' => 'Imóveis Ativos (total)',
                'value' => $total,
                'percent' => 100.0,
                'status' => 'Base',
                'color' => 'gray',
            ],
        ];

        foreach ($categories as $category) {
            $tableRows[] = [
                'label' => $category['label'],
                'value' => $category['value'],
                'percent' => $category['percent'],
                'status' => $category['status'],
                'color' => $category['color'],
            ];
        }

        $protecao = $this->buildProtecaoPayload($snapshot);
        $restricoes = $this->buildRestricoesPayload($snapshot);
        $garantias = $this->buildGarantiasPayload($snapshot, $total);

        $kpi = $this->mergeLiveSolicitacoes([
            'has_data' => $hasCarteira || $hasSolicitacoes,
            'has_solicitacoes' => $hasSolicitacoes,
            'has_carteira' => $hasCarteira,
            'scope' => $imobiliariaId !== null ? 'imobiliaria' : 'all',
            'imobiliaria_id' => $snapshot['imobiliaria_id'] ?? $imobiliariaId,
            'imobiliaria_name' => (string) ($snapshot['imobiliaria_name'] ?? ''),
            'updated_at' => (string) ($snapshot['updated_at'] ?? ''),
            'bi_ref_month' => (string) ($snapshot['bi_ref_month'] ?? ''),
            'metrics' => [
                'imoveis_ativos' => $total,
                'protecao_carteira_percent' => $protecao['percentual_protegido'],
                'variacao_mes_anterior' => $this->variacaoFromHistory(
                    $total,
                    $history,
                    (string) ($snapshot['bi_ref_month'] ?? '') !== '' ? (string) $snapshot['bi_ref_month'] : null
                ) ?? $snapshot['variacao_mes_anterior'],
            ],
            'solicitacoes' => $solicitacoes,
            'valor_mo_custeado' => $snapshot['valor_mo_custeado'] ?? null,
            'valor_fatura_atual' => $snapshot['valor_fatura_atual'] ?? null,
            'percentual_repasse' => $snapshot['percentual_repasse'] ?? null,
            'categories' => $categories,
            'table_rows' => $tableRows,
            'protecao' => $protecao,
            'restricoes' => $restricoes,
            'garantias' => $garantias,
            'chart_distribuicao' => [
                'labels' => array_column($categories, 'label'),
                'data' => array_column($categories, 'value'),
            ],
            'chart_protecao' => [
                'labels' => [
                    'Protegidos por seguradoras',
                    'Cobertura Provisória KSS',
                    'Sem cobertura',
                ],
                'data' => [
                    $protecao['protegidos_seguradoras'],
                    $protecao['provisoria_kss'],
                    $protecao['sem_cobertura'],
                ],
            ],
            'chart_evolucao' => [
                'labels' => array_map([$this, 'formatMonthLabel'], array_column($history, 'ref_month')),
                'data' => array_column($history, 'imoveis_ativos'),
            ],
            'chart_solicitacoes' => $this->buildSolicitacoesChart($history),
            'chart_garantias' => [
                'labels' => array_column($garantias['items'] ?? [], 'label'),
                'data' => array_column($garantias['items'] ?? [], 'value'),
            ],
        ], $imobiliariaId);

        return $this->comFaturaIndividual($this->enrichDerivedMetrics($kpi), $imobiliariaId);
    }

    /**
     * O repasse potencial soma a comissão de cada imobiliária.
     * Esse percentual fica separado do percentual do repasse já faturado.
     *
     * @param array<string, mixed> $kpi
     * @return array<string, mixed>
     */
    private function comFaturaIndividual(array $kpi, ?int $imobiliariaId): array
    {
        $linhas = [];
        $repassePotencial = 0.0;
        $mesesPublicados = $this->kpiModel->mapPublishedMonths($this->competenciaPublicada());
        foreach ($this->kpiModel->listFaturaPorImobiliaria($imobiliariaId) as $row) {
            $id = (int) ($row['imobiliaria_id'] ?? 0);
            if ($id > 0 && isset($mesesPublicados[$id])) {
                $row['imoveis_ativos'] = (int) $mesesPublicados[$id]['imoveis_ativos'];
            }
            $imoveis = max(0, (int) ($row['imoveis_ativos'] ?? 0));
            $pct = is_numeric($row['percentual_repasse'] ?? null) ? (float) $row['percentual_repasse'] : 0.0;
            $potencial = round(($imoveis * self::VALOR_FATURA_UNITARIO) / self::FATURA_MESES, 2);
            $repasse = round($potencial * $pct / 100, 2);
            $repassePotencial += $repasse;
            $linhas[] = [
                'nome' => (string) ($row['nome'] ?? ''),
                'potencial' => $potencial,
                'percentual' => $pct,
                'repasse' => $repasse,
            ];
        }

        if (!isset($kpi['fatura']) || !is_array($kpi['fatura'])) {
            $kpi['fatura'] = [];
        }
        $kpi['fatura']['por_imobiliaria'] = $linhas;
        $kpi['fatura']['repasse_potencial'] = round($repassePotencial, 2);

        return $kpi;
    }

    /**
     * @param array<string, mixed> $kpi
     * @return array<string, mixed>
     */
    private function enrichDerivedMetrics(array $kpi): array
    {
        $total = (int) ($kpi['metrics']['imoveis_ativos'] ?? $kpi['protecao']['total_imoveis'] ?? 0);
        $protegidos = (int) ($kpi['protecao']['protegidos_total'] ?? 0);
        $semCobertura = (int) ($kpi['protecao']['sem_cobertura'] ?? max(0, $total - $protegidos));
        $provisoria = (int) ($kpi['protecao']['provisoria_kss'] ?? 0);
        $seguroKss = (int) ($kpi['protecao']['seguro_kss'] ?? 0);

        if ($seguroKss === 0) {
            foreach ($kpi['categories'] ?? [] as $category) {
                if (($category['key'] ?? '') === 'seguro_kss') {
                    $seguroKss = (int) ($category['value'] ?? 0);
                    break;
                }
            }
        }

        $kpi['patrimonio'] = $this->buildPatrimonioPayload($total, $protegidos, $provisoria, $semCobertura, $seguroKss);
        $kpi['fatura'] = $this->buildFaturaPayload($total, $kpi);

        $agendado = (int) ($kpi['solicitacoes']['em_aberto'] ?? 0);
        $concluidas = (int) ($kpi['solicitacoes']['concluidas'] ?? 0);
        $assistencias = $agendado + $concluidas;
        $calculado = $assistencias * self::CUSTO_ASSISTENCIA;
        $manual = $kpi['valor_mo_custeado'] ?? null;
        $temManual = is_numeric($manual) && (float) $manual > 0;
        $kpi['economia'] = [
            'assistencias' => $assistencias,
            'agendado' => $agendado,
            'concluidas' => $concluidas,
            'custo_unitario' => self::CUSTO_ASSISTENCIA,
            'valor_custeado' => $temManual ? (float) $manual : $calculado,
            'valor_calculado' => $calculado,
            'is_manual' => $temManual,
            'label' => 'Valor M.O. custeado pelo seguro KSS',
            'description' => 'Mão de obra das manutenções agendadas e concluídas, custeada pelo Seguro Incêndio KSS.',
        ];

        return $kpi;
    }

    /**
     * @param array<string, mixed> $snapshot
     * @return array<string, mixed>
     */
    private function buildProtecaoPayload(array $snapshot): array
    {
        $total = (int) ($snapshot['imoveis_ativos'] ?? 0);
        $particular = (int) ($snapshot['apolice_particular'] ?? 0);
        $seguroKss = (int) ($snapshot['seguro_kss'] ?? 0);
        $convencionais = (int) ($snapshot['seguros_convencionais'] ?? 0);
        $provisoria = (int) ($snapshot['cobertura_especial_temporaria'] ?? 0);

        $protegidosSeguradoras = $particular + $seguroKss + $convencionais;
        $protegidosTotal = $protegidosSeguradoras + $provisoria;
        $semCobertura = max(0, $total - $protegidosTotal);
        $percentual = $total > 0 ? round(($protegidosTotal / $total) * 100, 1) : 0.0;

        return [
            'total_imoveis' => $total,
            'protegidos_seguradoras' => $protegidosSeguradoras,
            'provisoria_kss' => $provisoria,
            'seguro_kss' => $seguroKss,
            'protegidos_total' => $protegidosTotal,
            'sem_cobertura' => $semCobertura,
            'percentual_protegido' => $percentual,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildPatrimonioPayload(
        int $total,
        int $protegidos,
        int $provisoria,
        int $semCobertura,
        int $seguroKss
    ): array {
        $valor = self::VALOR_IMOVEL;

        return [
            'valor_unitario' => $valor,
            'administrado' => $total * $valor,
            'protegido' => $protegidos * $valor,
            'provisorio' => $provisoria * $valor,
            'sem_cobertura' => $semCobertura * $valor,
            'protegido_kss' => $seguroKss * $valor,
        ];
    }

    /**
     * Fatura potencial mensal do seguro incêndio: (imóveis ativos × R$ 500) ÷ 12.
     *
     * @param array<string, mixed> $kpi
     * @return array<string, mixed>
     */
    private function buildFaturaPayload(int $imoveisAtivos, array $kpi): array
    {
        $unit = self::VALOR_FATURA_UNITARIO;
        $meses = self::FATURA_MESES;
        $atualRaw = $kpi['valor_fatura_atual'] ?? null;
        $pctRaw = $kpi['percentual_repasse'] ?? null;
        $atual = is_numeric($atualRaw) ? (float) $atualRaw : 0.0;
        $percentual = is_numeric($pctRaw) ? (float) $pctRaw : 0.0;
        $quantidade = max(0, $imoveisAtivos);
        $publicado = (string) ($kpi['bi_ref_month'] ?? '');
        if (preg_match('/^\d{4}-\d{2}$/', $publicado)) {
            $refMonth = $publicado;
        } else {
            $assistMonth = (string) ($kpi['solicitacoes']['ref_month'] ?? $kpi['solicitacoes_ref_month'] ?? '');
            $refMonth = $this->previousMonth(preg_match('/^\d{4}-\d{2}$/', $assistMonth) ? $assistMonth : null);
        }

        return [
            'valor_unitario' => $unit,
            'quantidade' => $quantidade,
            'meses' => $meses,
            'base' => 'imoveis_ativos',
            'potencial' => round(($quantidade * $unit) / $meses, 2),
            'atual' => $atual,
            'percentual_repasse' => $percentual,
            'repasse' => round($atual * $percentual / 100, 2),
            'has_atual' => is_numeric($atualRaw),
            'has_percentual' => is_numeric($pctRaw),
            'ref_month' => $refMonth,
        ];
    }

    /**
     * @param array<string, mixed> $snapshot
     * @return array<string, mixed>
     */
    private function buildRestricoesPayload(array $snapshot): array
    {
        $defaults = KpiModel::defaultRestricoes();
        $semAceitacao = (int) ($snapshot['sem_aceitacao_total'] ?? $defaults['sem_aceitacao_total']);
        $comercial = (int) ($snapshot['sem_aceitacao_comercial'] ?? $defaults['sem_aceitacao_comercial']);
        $residencial = (int) ($snapshot['sem_aceitacao_residencial'] ?? $defaults['sem_aceitacao_residencial']);
        $formalizados = (int) ($snapshot['formalizados_imobiliaria'] ?? $defaults['formalizados_imobiliaria']);
        $comunicados = (int) ($snapshot['comunicacao_alto_risco'] ?? $defaults['comunicacao_alto_risco']);
        $semAmparo = (int) ($snapshot['contratos_ksi_sem_amparo'] ?? $defaults['contratos_ksi_sem_amparo']);
        $isencaoEspecial = (int) ($snapshot['isencao_especial'] ?? $defaults['isencao_especial']);
        $definitiva = (int) ($snapshot['contratos_ksi_cobertura_definitiva'] ?? $defaults['contratos_ksi_cobertura_definitiva']);
        $provisoria = (int) ($snapshot['cobertura_especial_temporaria'] ?? 0);

        $pctComercial = $semAceitacao > 0 ? round(($comercial / $semAceitacao) * 100, 1) : 0.0;
        $pctResidencial = $semAceitacao > 0 ? round(($residencial / $semAceitacao) * 100, 1) : 0.0;
        $pctComunicado = $semAceitacao > 0 ? round(($comunicados / $semAceitacao) * 100, 1) : 0.0;
        $pendentesComunicacao = max(0, $semAceitacao - $comunicados);

        return [
            'sem_aceitacao' => [
                'total' => $semAceitacao,
                'comercial' => $comercial,
                'residencial' => $residencial,
                'percent_comercial' => $pctComercial,
                'percent_residencial' => $pctResidencial,
                'description' => 'Imóveis sem aceitação pelas seguradoras.',
            ],
            'cobertura_provisoria' => [
                'total' => $provisoria,
                'description' => 'Imóveis protegidos provisoriamente pela KSS enquanto aguardam regularização junto às seguradoras.',
            ],
            'formalizados' => [
                'total' => $formalizados,
                'description' => 'Imóveis cuja situação já foi oficialmente comunicada e formalizada para a imobiliária.',
            ],
            'comunicacao_alto_risco' => [
                'comunicados' => $comunicados,
                'percent_comunicado' => $pctComunicado,
                'pendentes' => $pendentesComunicacao,
                'base_sem_aceitacao' => $semAceitacao,
                'description' => 'Imóveis sem aceitação já comunicados à imobiliária (notificação KSS).',
            ],
            'isencao_especial' => [
                'total' => $isencaoEspecial,
                'description' => 'Imóveis com isenção especial no seguro incêndio.',
            ],
            'contratos_ksi_sem_amparo' => [
                'total' => $semAmparo,
                'description' => 'Sem notificação KSS.',
            ],
            'contratos_ksi_cobertura_definitiva' => [
                'total' => $definitiva,
                'description' => 'Contratos KSI que já migraram da cobertura provisória para cobertura definitiva.',
            ],
        ];
    }

    /**
     * @param array<string, mixed> $snapshot
     * @return array<string, mixed>
     */
    private function buildGarantiasPayload(array $snapshot, int $totalImoveis): array
    {
        $items = [
            [
                'key' => 'porto',
                'label' => 'Porto',
                'value' => (int) ($snapshot['garantia_porto'] ?? 0),
            ],
            [
                'key' => 'pottencial',
                'label' => 'Pottencial',
                'value' => (int) ($snapshot['garantia_pottencial'] ?? 0),
            ],
            [
                'key' => 'too',
                'label' => 'TOO',
                'value' => (int) ($snapshot['garantia_too'] ?? 0),
            ],
            [
                'key' => 'credaluga',
                'label' => 'Credaluga',
                'value' => (int) ($snapshot['garantia_credaluga'] ?? 0),
            ],
            [
                'key' => 'capitalizacao',
                'label' => 'Capitalização',
                'value' => (int) ($snapshot['garantia_capitalizacao'] ?? 0),
            ],
        ];

        $total = 0;
        foreach ($items as $item) {
            $total += $item['value'];
        }

        foreach ($items as &$item) {
            $item['percent'] = $totalImoveis > 0 ? round(($item['value'] / $totalImoveis) * 100, 1) : 0.0;
        }
        unset($item);

        return [
            'items' => $items,
            'total' => $total,
            'percent_carteira' => $totalImoveis > 0 ? round(($total / $totalImoveis) * 100, 1) : 0.0,
            'description' => 'Base dos dados: fatura das garantidoras das imobiliárias.',
        ];
    }

    private function mergeLiveSolicitacoes(array $kpi, ?int $imobiliariaId): array
    {
        // Assist 360 do BI é preenchido à mão; a API só entra pelo botão de sincronizar no admin.
        return $kpi;
    }

    /**
     * @param array<string,mixed> $live
     */
    private function buildSolicitacoesPayloadFromLive(array $live, string $refMonth): array
    {
        $concluidas = (int) ($live['concluidas'] ?? 0);
        $emAberto = (int) ($live['em_aberto'] ?? 0);
        $canceladas = (int) ($live['canceladas'] ?? 0);
        $total = (int) ($live['total'] ?? ($concluidas + $emAberto + $canceladas));

        $base = [
            'ref_month' => $refMonth,
            'ref_month_label' => $this->formatMonthLabel($refMonth) . '/' . substr($refMonth, 0, 4),
            'total' => $total,
            'concluidas' => $concluidas,
            'em_aberto' => $emAberto,
            'canceladas' => $canceladas,
            'source' => 'assist360_api',
        ];

        $payload = array_merge($base, $this->buildSolicitacoesCards($concluidas, $emAberto, $canceladas, $total));
        $payload['items'] = $this->normalizeSolicitacaoItems($live['solicitacoes'] ?? []);

        return $payload;
    }

    /**
     * @return array{cards:array<int,array<string,mixed>>,table_rows:array<int,array<string,mixed>>,chart_status:array{labels:array<int,string>,data:array<int,int>}}
     */
    private function buildSolicitacoesCards(int $concluidas, int $emAberto, int $canceladas, int $total): array
    {
        $cards = [
            [
                'key' => 'total',
                'label' => 'Total no mês',
                'value' => $total,
                'icon' => 'fa-list',
                'color' => 'blue',
                'description' => 'Atendimentos Assist360 no mês de referência.',
                'status' => 'Mês',
            ],
            [
                'key' => 'concluidas',
                'label' => 'Concluído',
                'value' => $concluidas,
                'icon' => 'fa-circle-check',
                'color' => 'green',
                'description' => 'Solicitações finalizadas com sucesso.',
                'status' => 'Concluída',
            ],
            [
                'key' => 'em_aberto',
                'label' => 'Agendado',
                'value' => $emAberto,
                'icon' => 'fa-clock',
                'color' => 'orange',
                'description' => 'Manutenções agendadas / em andamento.',
                'status' => 'Agendado',
            ],
            [
                'key' => 'canceladas',
                'label' => 'Canceladas',
                'value' => $canceladas,
                'icon' => 'fa-circle-xmark',
                'color' => 'red',
                'description' => 'Solicitações canceladas no período.',
                'status' => 'Cancelada',
            ],
        ];

        foreach ($cards as &$card) {
            $card['percent'] = $total > 0 && $card['key'] !== 'total'
                ? round(($card['value'] / $total) * 100, 1)
                : ($card['key'] === 'total' ? 100.0 : 0.0);
        }
        unset($card);

        return [
            'cards' => $cards,
            'table_rows' => array_map(static fn (array $card): array => [
                'label' => $card['label'],
                'value' => $card['value'],
                'percent' => $card['percent'],
                'status' => $card['status'],
                'color' => $card['color'],
            ], $cards),
            'chart_status' => [
                'labels' => ['Concluído', 'Agendado', 'Canceladas'],
                'data' => [$concluidas, $emAberto, $canceladas],
            ],
        ];
    }

    /**
     * @param array<int,array<string,mixed>> $items
     * @return array<int,array<string,mixed>>
     */
    private function normalizeSolicitacaoItems(array $items): array
    {
        $normalized = [];
        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

                $grupo = (string) ($item['grupo'] ?? 'aberto');
                $normalized[] = [
                    'id' => (int) ($item['id'] ?? 0),
                    'numero' => (string) ($item['numero'] ?? ''),
                    'locatario_nome' => (string) ($item['locatario_nome'] ?? ''),
                    'categoria_nome' => (string) ($item['categoria_nome'] ?? ''),
                    'status_nome' => (string) ($item['status_nome'] ?? ''),
                    'grupo' => $grupo,
                    'grupo_label' => match ($grupo) {
                        'concluidas' => 'Concluída',
                        'canceladas' => 'Cancelada',
                        default => 'Agendado',
                    },
                'created_at' => (string) ($item['created_at'] ?? ''),
            ];
        }

        return $normalized;
    }

    /**
     * @param array<int,array<string,mixed>> $history
     */
    private function buildSolicitacoesChartFromApiHistory(array $history): array
    {
        return [
            'labels' => array_map(
                fn (array $entry): string => $this->formatMonthLabel((string) ($entry['month'] ?? '')),
                $history
            ),
            'datasets' => [
                [
                    'label' => 'Concluído',
                    'data' => array_map(static fn (array $entry): int => (int) ($entry['solicitacoes_concluidas'] ?? $entry['concluidas'] ?? 0), $history),
                    'backgroundColor' => '#10b981',
                ],
                [
                    'label' => 'Agendado',
                    'data' => array_map(static fn (array $entry): int => (int) ($entry['solicitacoes_aberto'] ?? $entry['em_aberto'] ?? 0), $history),
                    'backgroundColor' => '#0ea5e9',
                ],
                [
                    'label' => 'Canceladas',
                    'data' => array_map(static fn (array $entry): int => (int) ($entry['solicitacoes_canceladas'] ?? $entry['canceladas'] ?? 0), $history),
                    'backgroundColor' => '#f43f5e',
                ],
            ],
        ];
    }

    private function buildSolicitacoesPayload(array $snapshot, array $history): array
    {
        $concluidas = (int) ($snapshot['solicitacoes_concluidas'] ?? 0);
        $emAberto = (int) ($snapshot['solicitacoes_em_aberto'] ?? 0);
        $canceladas = (int) ($snapshot['solicitacoes_canceladas'] ?? 0);
        $total = $concluidas + $emAberto + $canceladas;
        $refMonth = (string) ($snapshot['solicitacoes_ref_month'] ?? date('Y-m'));

        $cards = [
            [
                'key' => 'total',
                'label' => 'Total no mês',
                'value' => $total,
                'icon' => 'fa-list',
                'color' => 'blue',
                'description' => 'Atendimentos Assist360 no mês de referência.',
                'status' => 'Mês',
            ],
            [
                'key' => 'concluidas',
                'label' => 'Concluído',
                'value' => $concluidas,
                'icon' => 'fa-circle-check',
                'color' => 'green',
                'description' => 'Solicitações finalizadas com sucesso.',
                'status' => 'Concluída',
            ],
            [
                'key' => 'em_aberto',
                'label' => 'Agendado',
                'value' => $emAberto,
                'icon' => 'fa-clock',
                'color' => 'orange',
                'description' => 'Manutenções agendadas / em andamento.',
                'status' => 'Agendado',
            ],
            [
                'key' => 'canceladas',
                'label' => 'Canceladas',
                'value' => $canceladas,
                'icon' => 'fa-circle-xmark',
                'color' => 'red',
                'description' => 'Solicitações canceladas no período.',
                'status' => 'Cancelada',
            ],
        ];

        foreach ($cards as &$card) {
            $card['percent'] = $total > 0 && $card['key'] !== 'total'
                ? round(($card['value'] / $total) * 100, 1)
                : ($card['key'] === 'total' ? 100.0 : 0.0);
        }
        unset($card);

        $tableRows = array_map(static fn (array $card): array => [
            'label' => $card['label'],
            'value' => $card['value'],
            'percent' => $card['percent'],
            'status' => $card['status'],
            'color' => $card['color'],
        ], $cards);

        return [
            'ref_month' => $refMonth,
            'ref_month_label' => $this->formatMonthLabel($refMonth) . '/' . substr($refMonth, 0, 4),
            'total' => $total,
            'concluidas' => $concluidas,
            'em_aberto' => $emAberto,
            'canceladas' => $canceladas,
            'cards' => $cards,
            'table_rows' => $tableRows,
            'chart_status' => [
                'labels' => ['Concluído', 'Agendado', 'Canceladas'],
                'data' => [$concluidas, $emAberto, $canceladas],
            ],
            'history' => $history,
            'items' => [],
        ];
    }

    private function buildSolicitacoesChart(array $history): array
    {
        return [
            'labels' => array_map([$this, 'formatMonthLabel'], array_column($history, 'ref_month')),
            'datasets' => [
                [
                    'label' => 'Concluído',
                    'data' => array_column($history, 'solicitacoes_concluidas'),
                    'backgroundColor' => '#10b981',
                ],
                [
                    'label' => 'Agendado',
                    'data' => array_column($history, 'solicitacoes_em_aberto'),
                    'backgroundColor' => '#0ea5e9',
                ],
                [
                    'label' => 'Canceladas',
                    'data' => array_column($history, 'solicitacoes_canceladas'),
                    'backgroundColor' => '#f43f5e',
                ],
            ],
        ];
    }

    public function currentMonth(): string
    {
        return date('Y-m');
    }

    /**
     * Mês fechado que o BI publica. Em outubro, a competência é setembro:
     * um lançamento do mês corrente não esconde o fechamento anterior.
     */
    public function competenciaPublicada(): string
    {
        return $this->previousMonth($this->currentMonth());
    }

    /**
     * Copia imóveis e Assist do mês publicado para o que o BI e a listagem leem.
     *
     * @param array<string, mixed> $snapshot
     * @return array<string, mixed>
     */
    private function aplicarMesPublicado(array $snapshot, ?int $imobiliariaId): array
    {
        $competencia = $this->competenciaPublicada();

        if ($imobiliariaId !== null) {
            $month = $this->kpiModel->findPublishedMonth($imobiliariaId, $competencia);
            if ($month === null) {
                return $snapshot;
            }

            $snapshot['imoveis_ativos'] = (int) $month['imoveis_ativos'];
            $snapshot['solicitacoes_concluidas'] = (int) $month['solicitacoes_concluidas'];
            $snapshot['solicitacoes_em_aberto'] = (int) $month['solicitacoes_em_aberto'];
            $snapshot['solicitacoes_canceladas'] = (int) $month['solicitacoes_canceladas'];
            $snapshot['solicitacoes_ref_month'] = (string) $month['ref_month'];
            $snapshot['bi_ref_month'] = (string) $month['ref_month'];

            return $snapshot;
        }

        $months = $this->kpiModel->mapPublishedMonths($competencia);
        $imoveis = (int) ($snapshot['imoveis_ativos'] ?? 0);
        $concluidas = (int) ($snapshot['solicitacoes_concluidas'] ?? 0);
        $emAberto = (int) ($snapshot['solicitacoes_em_aberto'] ?? 0);
        $canceladas = (int) ($snapshot['solicitacoes_canceladas'] ?? 0);

        foreach ($this->kpiModel->listAll() as $kpi) {
            $id = (int) $kpi['imobiliaria_id'];
            $month = $months[$id] ?? null;
            if ($month === null) {
                continue;
            }
            $imoveis += (int) $month['imoveis_ativos'] - (int) ($kpi['imoveis_ativos'] ?? 0);
            $concluidas += (int) $month['solicitacoes_concluidas'] - (int) ($kpi['solicitacoes_concluidas'] ?? 0);
            $emAberto += (int) $month['solicitacoes_em_aberto'] - (int) ($kpi['solicitacoes_em_aberto'] ?? 0);
            $canceladas += (int) $month['solicitacoes_canceladas'] - (int) ($kpi['solicitacoes_canceladas'] ?? 0);
        }

        $snapshot['imoveis_ativos'] = max(0, $imoveis);
        $snapshot['solicitacoes_concluidas'] = max(0, $concluidas);
        $snapshot['solicitacoes_em_aberto'] = max(0, $emAberto);
        $snapshot['solicitacoes_canceladas'] = max(0, $canceladas);
        $snapshot['solicitacoes_ref_month'] = $competencia;
        $snapshot['bi_ref_month'] = $competencia;

        return $snapshot;
    }

    /**
     * Grava no cadastro geral o mês publicado, para um salvamento posterior
     * não voltar a exibir a quantidade antiga.
     */
    public function realinharSnapshotPublicado(int $imobiliariaId, int $adminId): void
    {
        $existing = $this->kpiModel->findByImobiliaria($imobiliariaId);
        if ($existing === null) {
            return;
        }

        $month = $this->kpiModel->findPublishedMonth($imobiliariaId, $this->competenciaPublicada());
        if ($month === null) {
            return;
        }

        $refMonth = (string) $month['ref_month'];
        $imoveis = (int) $month['imoveis_ativos'];
        $concluidas = (int) $month['solicitacoes_concluidas'];
        $emAberto = (int) $month['solicitacoes_em_aberto'];
        $canceladas = (int) $month['solicitacoes_canceladas'];
        $prev = $this->kpiModel->findMonth($imobiliariaId, $this->previousMonth($refMonth));
        $variacao = $this->calcularVariacao($imoveis, (int) ($prev['imoveis_ativos'] ?? 0));

        $igual = (int) ($existing['imoveis_ativos'] ?? 0) === $imoveis
            && (int) ($existing['solicitacoes_concluidas'] ?? 0) === $concluidas
            && (int) ($existing['solicitacoes_em_aberto'] ?? 0) === $emAberto
            && (int) ($existing['solicitacoes_canceladas'] ?? 0) === $canceladas
            && (string) ($existing['solicitacoes_ref_month'] ?? '') === $refMonth;
        if ($igual) {
            return;
        }

        $metrics = $existing;
        $metrics['imoveis_ativos'] = $imoveis;
        $metrics['solicitacoes_concluidas'] = $concluidas;
        $metrics['solicitacoes_em_aberto'] = $emAberto;
        $metrics['solicitacoes_canceladas'] = $canceladas;
        $metrics['solicitacoes_ref_month'] = $refMonth;
        $metrics['variacao_mes_anterior'] = $variacao;
        $this->kpiModel->upsert($imobiliariaId, $metrics, $adminId);
    }

    /**
     * Variação percentual vs. mês anterior.
     * Retorna null quando não há base (mês anterior zero ou inexistente).
     */
    public function calcularVariacao(int $imoveisAtuais, int $imoveisMesAnterior): ?float
    {
        if ($imoveisMesAnterior <= 0) {
            return null;
        }

        return round((($imoveisAtuais - $imoveisMesAnterior) / $imoveisMesAnterior) * 100, 1);
    }

    public function previousMonth(?string $refMonth = null): string
    {
        $base = $refMonth !== null && preg_match('/^\d{4}-\d{2}$/', $refMonth)
            ? \DateTime::createFromFormat('Y-m-d', $refMonth . '-01')
            : new \DateTime('first day of this month');

        if ($base === false) {
            $base = new \DateTime('first day of this month');
        }

        return $base->modify('-1 month')->format('Y-m');
    }

    /**
     * @param array<int,array<string,mixed>> $history
     */
    public function variacaoFromHistory(int $imoveisAtuais, array $history, ?string $currentRefMonth = null): ?float
    {
        $prevMonth = $this->previousMonth($currentRefMonth ?? $this->currentMonth());
        $prevImoveis = null;

        foreach ($history as $entry) {
            if ((string) ($entry['ref_month'] ?? '') === $prevMonth) {
                $prevImoveis = (int) ($entry['imoveis_ativos'] ?? 0);
                break;
            }
        }

        if ($prevImoveis === null) {
            return null;
        }

        return $this->calcularVariacao($imoveisAtuais, $prevImoveis);
    }

    /**
     * Aplica totais e histórico de solicitações vindos da API sobre o KPI/histórico local.
     *
     * @param array<string,mixed>|null $kpi
     * @param array<string,array<string,mixed>> $historyByMonth
     * @param array<string,mixed> $live
     * @return array{kpi:array<string,mixed>,historyByMonth:array<string,array<string,mixed>>,api_ok:bool}
     */
    public function applyLiveSolicitacoesToAdmin(?array $kpi, array $historyByMonth, array $live): array
    {
        $kpi = $kpi ?? [];
        $kpi['solicitacoes_concluidas'] = (int) ($live['concluidas'] ?? 0);
        $kpi['solicitacoes_em_aberto'] = (int) ($live['em_aberto'] ?? 0);
        $kpi['solicitacoes_canceladas'] = (int) ($live['canceladas'] ?? 0);
        $kpi['solicitacoes_ref_month'] = (string) ($live['month'] ?? $this->currentMonth());

        foreach ($live['history'] ?? [] as $entry) {
            if (!is_array($entry)) {
                continue;
            }
            $month = (string) ($entry['month'] ?? '');
            if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
                continue;
            }
            $existing = $historyByMonth[$month] ?? [];
            $historyByMonth[$month] = [
                'ref_month' => $month,
                'imoveis_ativos' => (int) ($existing['imoveis_ativos'] ?? 0),
                'solicitacoes_concluidas' => (int) ($entry['solicitacoes_concluidas'] ?? $entry['concluidas'] ?? 0),
                'solicitacoes_em_aberto' => (int) ($entry['solicitacoes_aberto'] ?? $entry['em_aberto'] ?? 0),
                'solicitacoes_canceladas' => (int) ($entry['solicitacoes_canceladas'] ?? $entry['canceladas'] ?? 0),
            ];
        }

        return [
            'kpi' => $kpi,
            'historyByMonth' => $historyByMonth,
            'api_ok' => true,
        ];
    }

    public function listWithStatus(array $imobiliarias): array
    {
        $kpisByImobiliaria = [];
        foreach ($this->kpiModel->listAll() as $kpi) {
            $kpisByImobiliaria[(int) $kpi['imobiliaria_id']] = $kpi;
        }
        $mesesPublicados = $this->kpiModel->mapPublishedMonths($this->competenciaPublicada());

        return array_map(static function (array $imobiliaria) use ($kpisByImobiliaria, $mesesPublicados): array {
            $id = (int) $imobiliaria['id'];
            $kpi = $kpisByImobiliaria[$id] ?? null;
            $month = $mesesPublicados[$id] ?? null;
            $imoveis = null;
            $solicitacoes = null;
            $refMonth = null;
            if ($month !== null) {
                $imoveis = (int) $month['imoveis_ativos'];
                $solicitacoes = (int) ($month['solicitacoes_total'] ?? 0);
                $refMonth = (string) $month['ref_month'];
            } elseif ($kpi !== null) {
                $imoveis = (int) $kpi['imoveis_ativos'];
                $solicitacoes = (int) ($kpi['solicitacoes_total'] ?? 0);
            }

            return [
                'id' => $id,
                'name' => (string) $imobiliaria['name'],
                'has_kpi' => $kpi !== null || $month !== null,
                'imoveis_ativos' => $imoveis,
                'solicitacoes_total' => $solicitacoes,
                'bi_ref_month' => $refMonth,
                'updated_at' => $kpi !== null ? (string) $kpi['updated_at'] : null,
            ];
        }, $imobiliarias);
    }

    public function lastMonths(int $count = 6): array
    {
        $months = [];
        $date = new \DateTime('first day of this month');

        for ($i = $count - 1; $i >= 0; $i--) {
            $monthDate = (clone $date)->modify('-' . $i . ' months');
            $months[] = [
                'ref_month' => $monthDate->format('Y-m'),
                'label' => $this->formatMonthLabel($monthDate->format('Y-m')),
            ];
        }

        return $months;
    }

    public function monthLabel(string $refMonth): string
    {
        $parts = explode('-', $refMonth);
        if (count($parts) !== 2) {
            return $refMonth;
        }

        $monthNames = [
            '01' => 'Janeiro', '02' => 'Fevereiro', '03' => 'Março', '04' => 'Abril',
            '05' => 'Maio', '06' => 'Junho', '07' => 'Julho', '08' => 'Agosto',
            '09' => 'Setembro', '10' => 'Outubro', '11' => 'Novembro', '12' => 'Dezembro',
        ];

        return ($monthNames[$parts[1]] ?? $refMonth) . '/' . $parts[0];
    }

    private function formatMonthLabel(string $refMonth): string
    {
        $parts = explode('-', $refMonth);
        if (count($parts) !== 2) {
            return $refMonth;
        }

        $monthNames = [
            '01' => 'Jan', '02' => 'Fev', '03' => 'Mar', '04' => 'Abr',
            '05' => 'Mai', '06' => 'Jun', '07' => 'Jul', '08' => 'Ago',
            '09' => 'Set', '10' => 'Out', '11' => 'Nov', '12' => 'Dez',
        ];

        return $monthNames[$parts[1]] ?? $refMonth;
    }
}
