<?php
/** @var array $kpi */
/** @var array $imobiliarias */
/** @var int|null $selectedImobiliariaId */

$kpiFormAction = '/dashboard/bi';
$canManageBi = !empty($canManageBi);

$tones = [
    'blue'   => ['hex' => '#0a0e16', 'soft' => '#f5f6f3', 'text' => 'text-stone-800', 'icon' => 'bg-stone-100 text-stone-700'],
    'green'  => ['hex' => '#7c9e30', 'soft' => '#f3f6ea', 'text' => 'text-lime-900',  'icon' => 'bg-lime-100 text-lime-800'],
    'red'    => ['hex' => '#8e2f2f', 'soft' => '#f8eeee', 'text' => 'text-red-800',   'icon' => 'bg-red-100 text-red-800'],
    'orange' => ['hex' => '#8a5a12', 'soft' => '#f8f3e8', 'text' => 'text-amber-800', 'icon' => 'bg-amber-100 text-amber-800'],
    'gray'   => ['hex' => '#5e6774', 'soft' => '#f5f6f3', 'text' => 'text-stone-600', 'icon' => 'bg-stone-100 text-stone-600'],
];

$fmtInt = static fn (int|float $n): string => number_format((float) $n, 0, ',', '.');
$fmtMoney = static fn (int|float $n): string => 'R$ ' . number_format((float) $n, 2, ',', '.');
$fmtPct = static function (int|float $n): string {
    $v = (float) $n;
    if (abs($v - round($v)) < 0.05) {
        return number_format(round($v), 0, ',', '.') . '%';
    }
    return number_format($v, 1, ',', '.') . '%';
};
$infoIcon = static function (string $text): string {
    $text = trim($text);
    if ($text === '') {
        return '';
    }

    return '<button type="button" class="kss-info" aria-label="Informação" '
        . 'onmousedown="event.preventDefault(); event.stopPropagation();">'
        . '<i class="fas fa-circle-info" aria-hidden="true"></i>'
        . '<span class="kss-info-tip">' . htmlspecialchars($text, ENT_QUOTES, 'UTF-8') . '</span>'
        . '</button>';
};

$updatedLabel = !empty($kpi['updated_at'])
    ? date('d/m/Y \à\s H:i', strtotime((string) $kpi['updated_at']))
    : date('d/m/Y \à\s H:i');

$protecao = $kpi['protecao'] ?? [];
$patrimonio = $kpi['patrimonio'] ?? [];
$restricoes = $kpi['restricoes'] ?? [];
$economia = $kpi['economia'] ?? [];
$fatura = $kpi['fatura'] ?? [];
$garantias = $kpi['garantias'] ?? [];
$garantiaFunil = $garantiaFunil ?? ['totais' => [], 'percentuais' => [], 'percentuais_valor' => []];
$funilTotais = $garantiaFunil['totais'] ?? [];
$funilPcts = $garantiaFunil['percentuais'] ?? [];
$funilPctsValor = $garantiaFunil['percentuais_valor'] ?? [];
$fmtDollar = static fn (int|float $n): string => '$ ' . number_format((float) $n, 2, ',', '.');
$funilCards = [
    ['label' => 'Cotações gerais', 'key' => 'cotacoes', 'valor' => 'valor_cotacoes', 'accent' => '#7c9e30', 'hint' => 'Total de cotações do período. Base dos percentuais do funil.'],
    ['label' => 'Pré-aprovados', 'key' => 'pre_aprovados', 'valor' => 'valor_pre_aprovados', 'accent' => '#58701f', 'hint' => 'Percentual sobre as cotações gerais.'],
    ['label' => 'Recusados', 'key' => 'recusados', 'valor' => 'valor_recusados', 'accent' => '#8e2f2f', 'hint' => 'Percentual sobre as cotações.'],
    ['label' => 'Apólices emitidas', 'key' => 'apolices_emitidas', 'valor' => 'valor_apolices', 'accent' => '#0a0e16', 'hint' => 'A quantidade usa as cotações como base. O percentual de valor usa os pré-aprovados.'],
    ['label' => 'Títulos CAP', 'key' => 'titulos_capitalizacao', 'valor' => 'valor_titulos', 'accent' => '#8a5a12', 'hint' => 'Quantidade e valor dos títulos gerados no período.'],
];
$garantiaFilters = $garantiaFilters ?? [];
$garantiaConsultores = $garantiaConsultores ?? [];
$garantiaRanking = $garantiaRanking ?? [];
$funilQuery = array_filter([
    'imobiliaria_id' => $selectedImobiliariaId ?: null,
    'consultor' => trim((string) ($garantiaFilters['consultor'] ?? '')),
    'data_de' => (string) ($garantiaFilters['data_de'] ?? ''),
    'data_ate' => (string) ($garantiaFilters['data_ate'] ?? ''),
], static fn ($value): bool => $value !== null && $value !== '');
$funilDashQuery = $funilQuery !== [] ? ('?' . http_build_query($funilQuery)) : '';
$funilClearQuery = !empty($selectedImobiliariaId) ? ('?imobiliaria_id=' . (int) $selectedImobiliariaId) : '';
$periodoConsultores = \App\Models\GarantiaConsultorModel::periodoMesAtual();
$funilHasActiveFilters = trim((string) ($garantiaFilters['consultor'] ?? '')) !== ''
    || (string) ($garantiaFilters['data_de'] ?? '') !== $periodoConsultores['data_de']
    || (string) ($garantiaFilters['data_ate'] ?? '') !== $periodoConsultores['data_ate'];
$sol = $kpi['solicitacoes'] ?? [];
$semAceitacao = $restricoes['sem_aceitacao'] ?? [];
$comAltoRisco = $restricoes['comunicacao_alto_risco'] ?? [];
$pctProtecao = (float) ($protecao['percentual_protegido'] ?? $kpi['metrics']['protecao_carteira_percent'] ?? 0);
$qtdImoveis = (int) ($protecao['total_imoveis'] ?? $kpi['metrics']['imoveis_ativos'] ?? 0);
$isencaoTotal = (int) ($restricoes['isencao_especial']['total'] ?? 0);
$pctRing = max(0, min(100, $pctProtecao));

$ocultarRodapeDistribuicao = static function (string $key, string $label): bool {
    $label = mb_strtolower($label);
    foreach (['sem aceitação', 'sem aceitacao'] as $needle) {
        if (str_contains($label, $needle) || str_contains(mb_strtolower($key), 'sem_aceitacao')) {
            return true;
        }
    }

    return false;
};

$seguroBar = [];
$chartSeguro = ['labels' => [], 'data' => [], 'colors' => []];
foreach ($kpi['categories'] ?? [] as $category) {
    $tone = $tones[$category['color'] ?? 'gray'] ?? $tones['gray'];
    $label = (string) $category['label'];
    $key = (string) ($category['key'] ?? '');
    $item = [
        'key' => $key,
        'label' => $label,
        'value' => (int) $category['value'],
        'hex' => $tone['hex'],
        'soft' => $tone['soft'],
        'icon' => $tone['icon'],
        'text' => $tone['text'],
        'percent' => (float) ($category['percent'] ?? 0),
        'description' => (string) ($category['description'] ?? ''),
        'fa' => (string) ($category['icon'] ?? 'fa-circle'),
    ];

    if ($ocultarRodapeDistribuicao($key, $label)) {
        continue;
    }

    $seguroBar[] = $item;
    $chartSeguro['labels'][] = $label;
    $chartSeguro['keys'][] = $key;
    $chartSeguro['data'][] = (int) $category['value'];
    $chartSeguro['colors'][] = $tone['hex'];
}
$isencaoPct = $qtdImoveis > 0 ? round(($isencaoTotal / $qtdImoveis) * 100, 1) : 0.0;
$seguroBar[] = [
    'key' => 'isencao_especial',
    'label' => 'Isenção especial',
    'value' => $isencaoTotal,
    'hex' => $tones['orange']['hex'],
    'soft' => $tones['orange']['soft'],
    'icon' => $tones['orange']['icon'],
    'text' => $tones['orange']['text'],
    'percent' => $isencaoPct,
    'description' => 'Imóveis com isenção especial. Esta fatia não entra na cobertura protegida.',
    'fa' => 'fa-tag',
];
$chartSeguro['labels'][] = 'Isenção especial';
$chartSeguro['keys'][] = 'isencao_especial';
$chartSeguro['data'][] = $isencaoTotal;
$chartSeguro['colors'][] = $tones['orange']['hex'];
$seguroBarSum = max(1, array_sum(array_column($seguroBar, 'value')));
$seguroDestaque = array_values(array_filter(
    $seguroBar,
    static fn (array $item): bool => in_array($item['key'], ['seguro_kss', 'cobertura_especial_temporaria'], true)
));
$seguroAbaixo = array_values(array_filter(
    $seguroBar,
    static fn (array $item): bool => in_array($item['key'], ['seguros_convencionais', 'apolice_particular', 'isencao_especial'], true)
));

$garantiaItems = $garantias['items'] ?? [];
$garantiaPalette = ['#0a0e16', '#7c9e30', '#8a5a12', '#5e6774', '#58701f'];
$chartGarantias = ['labels' => [], 'data' => [], 'colors' => []];
foreach ($garantiaItems as $i => $gItem) {
    $chartGarantias['labels'][] = (string) ($gItem['label'] ?? '');
    $chartGarantias['keys'][] = (string) ($gItem['key'] ?? '');
    $chartGarantias['data'][] = (int) ($gItem['value'] ?? 0);
    $chartGarantias['colors'][] = $garantiaPalette[$i % count($garantiaPalette)];
}

$chartAssist = [
    'labels' => ['Agendado', 'Concluído'],
    'data' => [(int) ($sol['em_aberto'] ?? 0), (int) ($sol['concluidas'] ?? 0)],
    'colors' => ['#8a5a12', '#7c9e30'],
];
$assistTotal = max(1, array_sum($chartAssist['data']));

$imobiliariaLabel = trim((string) ($kpi['imobiliaria_name'] ?? ''));
$protegidos = (int) ($protecao['protegidos_total'] ?? 0);
?>

<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&display=swap">
<style>
    body { background: var(--kss-canvas); }
    .kss-bi {
        font-family: Manrope, "Segoe UI", sans-serif;
        color: var(--kss-ink);
        font-feature-settings: "tnum" 1;
    }
    .kss-bi .num { font-variant-numeric: tabular-nums; letter-spacing: -0.035em; }
    .kss-panel {
        background: var(--kss-paper);
        border: 1px solid var(--kss-line);
        border-radius: 14px;
        box-shadow: none;
        overflow: visible;
    }
    .kss-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.15rem 1.5rem 1rem;
        border-bottom: 1px solid var(--kss-line);
        background: var(--kss-paper);
        position: relative;
        z-index: 4;
    }
    .kss-kicker { display: flex; align-items: center; gap: 0.65rem; }
    .kss-kicker::before {
        content: "";
        width: 4px;
        height: 1.15rem;
        border-radius: 99px;
        background: var(--kss-green);
        flex-shrink: 0;
    }
    .kss-title {
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: var(--kss-green);
        line-height: 1.2;
    }
    .kss-sub { color: var(--kss-muted); font-size: 0.8rem; margin-top: 0.2rem; }
    .kss-bar { display: flex; height: 10px; border-radius: 6px; overflow: hidden; background: var(--kss-line); }
    .kss-bar > span { display: block; min-width: 3px; }
    .kss-card {
        position: relative;
        background: var(--kss-paper);
        border: 1px solid var(--kss-line);
        border-radius: 14px;
        padding: 1.2rem 1.25rem 1.15rem 1.35rem;
        overflow: visible;
        isolation: isolate;
        min-height: 148px;
        display: flex;
        flex-direction: column;
        transition: border-color .18s ease;
    }
    a.kss-card { color: inherit; text-decoration: none; cursor: pointer; }
    .kss-card:hover,
    .kss-card:focus-within {
        border-color: var(--kss-line-strong);
        z-index: 6;
    }
    .kss-card::before {
        content: "";
        position: absolute;
        inset: 0;
        width: auto;
        background: var(--accent, #7c9e30);
        border-radius: inherit;
        clip-path: inset(0 calc(100% - 4px) 0 0 round 14px);
        z-index: 0;
        pointer-events: none;
    }
    .kss-card.dark {
        background: var(--kss-hero);
        border-color: var(--kss-hero);
        color: #fff;
    }
    .kss-card.dark::before { background: #7c9e30; }
    .kss-card.dark:hover { border-color: #0a0e16; }
    .kss-ico {
        width: 2.35rem;
        height: 2.35rem;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 0.9rem;
    }
    .kss-ring {
        width: 5.75rem;
        height: 5.75rem;
        border-radius: 999px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        background: conic-gradient(var(--kss-green) 0 <?= (float) $pctRing ?>%, var(--kss-line) <?= (float) $pctRing ?>% 100%);
    }
    .kss-ring > span {
        width: 4.2rem;
        height: 4.2rem;
        border-radius: 999px;
        background: var(--kss-paper);
        display: grid;
        place-items: center;
        font-weight: 800;
        font-size: 1.2rem;
        color: var(--kss-ink);
        letter-spacing: -0.04em;
    }
    .kss-chart-well {
        background: var(--kss-canvas);
        border: 1px solid var(--kss-line);
        border-radius: 14px;
        padding: 1rem 1.1rem 0.85rem;
        min-height: 280px;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .kss-seguro-layout {
        display: grid;
        gap: 1.15rem;
        align-items: stretch;
    }
    @media (min-width: 1280px) {
        .kss-seguro-layout {
            grid-template-columns: minmax(0, 1.25fr) minmax(300px, 0.75fr);
        }
    }
    .kss-seguro-cards {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 0.75rem;
        align-content: stretch;
    }
    .kss-seguro-cards .kss-seg-hi { grid-column: span 3; min-height: 168px; }
    .kss-seguro-cards .kss-seg-lo { grid-column: span 2; min-height: 148px; }
    .kss-seguro-cards .kss-seg-name {
        display: flex;
        align-items: center;
        gap: 0.3rem;
        margin-top: 0.85rem;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #64748b;
        line-height: 1.25;
        min-width: 0;
    }
    .kss-seguro-cards .kss-seg-name > span { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    @media (max-width: 1023px) {
        .kss-seguro-cards { grid-template-columns: 1fr 1fr; }
        .kss-seguro-cards .kss-seg-hi,
        .kss-seguro-cards .kss-seg-lo { grid-column: auto; min-height: 132px; }
    }
    @media (max-width: 520px) {
        .kss-seguro-cards { grid-template-columns: 1fr; }
    }
    .kss-legend { display: flex; flex-direction: column; gap: 0.45rem; margin-top: 0.75rem; }
    .kss-legend-row { display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; color: #5e6774; }
    .kss-legend-dot { width: 0.55rem; height: 0.55rem; border-radius: 99px; flex-shrink: 0; }
    .kss-assist {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.85rem;
        align-items: stretch;
    }
    @media (min-width: 1024px) {
        .kss-assist { grid-template-columns: repeat(3, minmax(0, 1fr)) minmax(168px, 0.92fr); }
    }
    .kss-assist .kss-card {
        min-height: 0;
        padding: 1rem 1.1rem 0.95rem 1.2rem;
        gap: 0.15rem;
    }
    .kss-assist .kss-ico {
        width: 2rem;
        height: 2rem;
        font-size: 0.8rem;
    }
    .kss-assist-value {
        margin: 0.45rem 0 0;
        font-size: 1.85rem;
        font-weight: 650;
        line-height: 1.15;
        letter-spacing: -0.03em;
        color: var(--kss-ink);
    }
    .kss-assist-hint { margin-top: 0.25rem; font-size: 0.72rem; color: #94a3b8; }
    .kss-assist-input {
        display: block;
        width: 100%;
        margin: 0.45rem 0 0;
        padding: 0 0 0.2rem;
        border: 0;
        border-bottom: 1px dashed #cbd5e1;
        background: transparent;
        font-size: 1.85rem;
        font-weight: 650;
        line-height: 1.15;
        letter-spacing: -0.03em;
        color: var(--kss-ink);
        border-radius: 0;
    }
    .kss-assist-input:focus {
        outline: none;
        border-bottom-color: #7c9e30;
    }
    .kss-assist-input.money { font-size: 1.45rem; color: #58701f; }
    .kss-assist-chart {
        background: var(--kss-canvas);
        border: 1px solid var(--kss-line);
        border-radius: 14px;
        padding: 0.85rem 0.95rem 0.8rem;
        display: flex;
        flex-direction: column;
        min-height: 0;
    }
    .kss-assist-chart .kss-assist-canvas {
        position: relative;
        height: 124px;
        flex: 0 0 auto;
    }
    .kss-fatura {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    @media (min-width: 768px) {
        .kss-fatura { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    .kss-fatura-input {
        display: block;
        width: 100%;
        margin-top: auto;
        padding-top: 1.25rem;
        border: 0;
        background: transparent;
        font-size: 1.7rem;
        font-weight: 600;
        letter-spacing: -0.025em;
        line-height: 1.15;
        color: inherit;
        border-radius: 0;
    }
    @media (min-width: 640px) {
        .kss-fatura-input { font-size: 1.875rem; }
    }
    .kss-fatura-input:focus { outline: none; }
    .kss-info {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 1.15rem;
        height: 1.15rem;
        margin-left: 0.25rem;
        color: #94a3b8;
        cursor: help;
        flex-shrink: 0;
        vertical-align: middle;
        line-height: 1;
        font-size: 0.92rem;
        background: none;
        border: 0;
        padding: 0;
        overflow: visible;
        z-index: 8;
        letter-spacing: 0;
        text-transform: none;
        font-weight: 400;
    }
    .kss-info i {
        display: block;
        line-height: 1;
        letter-spacing: 0;
        text-transform: none;
        overflow: visible;
    }
    .kss-info:hover,
    .kss-info:focus {
        color: var(--kss-green);
        outline: none;
    }
    .kss-card.dark .kss-info { color: #64748b; }
    .kss-card.dark .kss-info:hover,
    .kss-card.dark .kss-info:focus { color: #b7d36a; }
    .kss-info-tip {
        display: none;
        position: absolute;
        left: 50%;
        top: calc(100% + 8px);
        transform: translateX(-50%);
        width: max-content;
        max-width: 240px;
        padding: 0.55rem 0.7rem;
        background: #0a0e16;
        color: #f5f6f3;
        font-size: 0.72rem;
        font-weight: 500;
        letter-spacing: 0;
        text-transform: none;
        line-height: 1.4;
        border-radius: 10px;
        z-index: 60;
        text-align: left;
        white-space: normal;
    }
    .kss-info-tip::before {
        content: "";
        position: absolute;
        left: 50%;
        top: -5px;
        width: 8px;
        height: 8px;
        background: #0a0e16;
        transform: translateX(-50%) rotate(45deg);
    }
    .kss-info:hover .kss-info-tip,
    .kss-info:focus .kss-info-tip,
    .kss-info:focus-within .kss-info-tip {
        display: block;
    }
    .kss-bi .text-blue-600,
    .kss-bi .text-blue-700,
    .kss-bi .hover\:text-blue-700:hover { color: var(--kss-green); }
    .kss-bi .text-slate-900,
    .kss-bi .text-gray-900 { color: var(--kss-ink); }
    .kss-bi .text-slate-800,
    .kss-bi .text-slate-700 { color: var(--kss-ink-soft); }
    .kss-bi .text-slate-600,
    .kss-bi .text-slate-500 { color: var(--kss-muted); }
    .kss-bi .text-slate-400,
    .kss-bi .text-slate-300 { color: var(--kss-faint); }
    .kss-bi .bg-slate-900 { background: var(--kss-green); }
    .kss-bi .hover\:bg-slate-800:hover { background: var(--kss-green-hover); }
    .kss-bi .bg-slate-50,
    .kss-bi .hover\:bg-slate-50:hover,
    .kss-bi .hover\:bg-slate-50\/80:hover { background: var(--kss-canvas); }
    .kss-bi .bg-blue-50,
    .kss-bi .bg-blue-100,
    .kss-bi .bg-emerald-50,
    .kss-bi .bg-emerald-100,
    .kss-bi .bg-lime-100 { background: var(--kss-soft); }
    .kss-bi .text-emerald-700,
    .kss-bi .text-emerald-600,
    .kss-bi .text-lime-800,
    .kss-bi .text-lime-900 { color: var(--kss-green-press); }
    .kss-bi .bg-emerald-500 { background: var(--kss-green); }
    .kss-bi .text-sky-300 { color: #c5d98a; }
    .kss-bi .border-slate-200,
    .kss-bi .border-slate-100 { border-color: var(--kss-line); }
    .kss-bi .divide-slate-100 > :not([hidden]) ~ :not([hidden]) { border-color: var(--kss-line); }
    .kss-bi .rounded-xl { border-radius: 10px; }
    .kss-bi .rounded-2xl { border-radius: 14px; }
    .kss-bi .shadow-sm { box-shadow: none; }
    .kss-bi .focus\:ring-blue-500\/30:focus { --tw-ring-color: rgba(124, 158, 48, 0.35); }
    .kss-bi .focus\:border-blue-500:focus { border-color: #7c9e30; }
    .kss-bi .border-rose-100 { border-color: var(--kss-line); }
    .kss-bi .bg-rose-50\/50 { background: var(--kss-danger-soft); }
    .kss-bi .hover\:bg-rose-100\/80:hover { background: var(--kss-danger-soft); }
    .kss-bi .text-rose-600,
    .kss-bi .text-rose-700,
    .kss-bi .group:hover .group-hover\:text-rose-700 { color: var(--kss-danger); }
    .kss-bi .text-rose-500 { color: var(--kss-danger); }
    .kss-bi .text-orange-600,
    .kss-bi .text-orange-700,
    .kss-bi .text-orange-800 { color: var(--kss-warning); }
    .kss-bi .bg-orange-100 { background: var(--kss-warning-soft); }
    .kss-bi .text-orange-500\/80 { color: var(--kss-warning); }
    .kss-bi [data-sim="pct-potencial"],
    .kss-bi [data-sim="pct-repasse"] {
        cursor: text;
        border-bottom: 1px dashed #94a3b8;
    }
    .kss-bi.kss-simulando [data-sim] { cursor: text; }
    .kss-bi.kss-simulando input.kss-sim-input {
        appearance: none;
        -webkit-appearance: none;
        font: inherit;
        color: inherit !important;
        -webkit-text-fill-color: currentColor;
        background: transparent !important;
        border: 0 !important;
        border-radius: 0;
        padding: 0 !important;
        margin: 0;
        box-shadow: none !important;
        outline: none;
        width: auto;
        max-width: 100%;
        field-sizing: content;
        caret-color: currentColor;
    }
    .kss-bi.kss-simulando .kss-card.dark input.kss-sim-input {
        color: #fff !important;
        -webkit-text-fill-color: #fff;
    }
    .kss-bi.kss-simulando form[action*="/admin/bi"] button[type="submit"] { display: none; }
</style>

<section class="kss-bi space-y-5">
    <div class="kss-panel">
        <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4 px-4 py-4 sm:px-6 sm:py-5">
            <div class="kss-bi-brand flex items-center gap-3 sm:gap-4 min-w-0">
                <img src="/assets/img/kss-indicadores.png?v=20261015" alt="KSS Indicadores" class="h-10 sm:h-12 w-auto max-w-[46%] sm:max-w-[250px] shrink-0 object-contain">
                <div class="min-w-0 border-l border-slate-200 pl-3 sm:pl-4">
                    <p class="text-sm font-semibold text-slate-900 truncate"><?= e($imobiliariaLabel !== '' ? $imobiliariaLabel : 'Todas as imobiliárias') ?></p>
                    <p class="text-xs text-slate-500 mt-0.5">Atualizado em <?= e($updatedLabel) ?></p>
                </div>
            </div>
            <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
                <?php if ($canManageBi): ?>
                <a href="/admin/simulacao"
                   class="inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-xl border border-lime-300 bg-lime-50 px-4 py-2.5 text-sm font-semibold text-lime-800 hover:bg-lime-100">
                    <i class="fas fa-calculator"></i> Simulação
                </a>
                <?php endif; ?>
                <?php if ($canManageBi): ?>
                <form method="get" action="<?= e($kpiFormAction) ?>" class="flex flex-col gap-2 sm:flex-row sm:items-center w-full sm:w-auto">
                    <?php if (trim((string) ($garantiaFilters['consultor'] ?? '')) !== ''): ?>
                        <input type="hidden" name="consultor" value="<?= e((string) $garantiaFilters['consultor']) ?>">
                    <?php endif; ?>
                    <?php if ((string) ($garantiaFilters['data_de'] ?? '') !== ''): ?>
                        <input type="hidden" name="data_de" value="<?= e((string) $garantiaFilters['data_de']) ?>">
                    <?php endif; ?>
                    <?php if ((string) ($garantiaFilters['data_ate'] ?? '') !== ''): ?>
                        <input type="hidden" name="data_ate" value="<?= e((string) $garantiaFilters['data_ate']) ?>">
                    <?php endif; ?>
                    <select name="imobiliaria_id" class="w-full sm:w-auto sm:min-w-[220px] min-w-0 rounded-xl border border-slate-200 px-3 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                        <option value="">Todas as imobiliárias</option>
                        <?php foreach ($imobiliarias as $imobiliaria): ?>
                            <option value="<?= (int) $imobiliaria['id'] ?>" <?= ((int) ($selectedImobiliariaId ?? 0) === (int) $imobiliaria['id']) ? 'selected' : '' ?>>
                                <?= e((string) $imobiliaria['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button class="w-full sm:w-auto rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Filtrar</button>
                </form>
                <a href="/admin/bi" class="inline-flex w-full sm:w-auto items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">
                    Gerenciar
                </a>
                <?php else: ?>
                <p class="text-sm text-slate-500 self-center">Carteira da sua imobiliária</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if (empty($kpi['has_data'])): ?>
        <div class="kss-panel p-8">
            <h3 class="text-lg font-semibold text-slate-900">Sem dados cadastrados</h3>
            <p class="mt-2 text-sm text-slate-600">
                <?php if ($selectedImobiliariaId !== null): ?>
                    Esta imobiliária ainda não possui dados do Dashboard cadastrados.
                <?php else: ?>
                    Nenhuma imobiliária possui dados do Dashboard cadastrados ainda.
                <?php endif; ?>
            </p>
            <?php if ($canManageBi): ?>
            <a href="/admin/bi" class="mt-5 inline-flex rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
                Cadastrar Dashboard
            </a>
            <?php endif; ?>
        </div>
        <?php require __DIR__ . '/kpi-garantias-funil.php'; ?>
    <?php else: ?>

        <?php if (!empty($kpi['has_carteira'])): ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <article class="kss-card dark" style="--accent:#7c9e30">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400 inline-flex items-center">
                        Qtd imóveis ADM
                        <?= $infoIcon('Quantidade de imóveis sob administração da imobiliária.') ?>
                    </p>
                    <span class="kss-ico bg-white/10 text-sky-300"><i class="fas fa-building"></i></span>
            </div>
                <p class="num mt-auto pt-6 text-4xl font-semibold tracking-tight" data-sim="imoveis" data-sim-kind="int" data-sim-raw="<?= (int) $qtdImoveis ?>"><?= e($fmtInt($qtdImoveis)) ?></p>
                <p class="mt-2 text-sm text-slate-400">Imóveis sob administração<?php if (!empty($kpi['bi_ref_month'])): ?> · <?= e(mes_ref_label((string) $kpi['bi_ref_month'])) ?><?php endif; ?></p>
            </article>
            <article class="kss-card" style="--accent:#0a0e16">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400 inline-flex items-center">
                        Valor imóveis ADM
                        <?= $infoIcon('Valor estimado da carteira: quantidade de imóveis × R$ 500.000,00 por imóvel.') ?>
                    </p>
                    <span class="kss-ico bg-blue-50 text-blue-600"><i class="fas fa-coins"></i></span>
            </div>
                <p class="num mt-auto pt-5 text-[1.7rem] sm:text-3xl font-semibold tracking-tight text-slate-900 leading-tight" data-sim="patrimonio" data-sim-kind="money" data-sim-formula="1" data-sim-raw="<?= e((string) (float) ($patrimonio['administrado'] ?? 0)) ?>"><?= e($fmtMoney((float) ($patrimonio['administrado'] ?? 0))) ?></p>
                <p class="mt-2 text-sm text-slate-400"><span data-sim-out="imoveis-txt"><?= e($fmtInt($qtdImoveis)) ?></span> × <span data-sim="valor-imovel" data-sim-kind="money" data-sim-raw="<?= e((string) (float) ($patrimonio['valor_unitario'] ?? 500000)) ?>"><?= e($fmtMoney((float) ($patrimonio['valor_unitario'] ?? 500000))) ?></span></p>
            </article>
            <article class="kss-card" style="--accent:#7c9e30">
                <div class="flex items-start justify-between gap-3">
                        <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400 inline-flex items-center">
                            Carteira protegida
                            <?= $infoIcon('Percentual de imóveis com seguro incêndio (KSS, provisório, convencional KSS ou particular).') ?>
                        </p>
                        <p class="mt-1 text-sm font-medium text-emerald-700">com seguro incêndio</p>
                        </div>
                    <div class="kss-ring" data-sim-ring title="<?= e($fmtPct($pctProtecao)) ?> da carteira protegida">
                        <span data-sim-out="pct-protecao"><?= e($fmtPct($pctProtecao)) ?></span>
                        </div>
                    </div>
                <p class="mt-auto pt-3 text-sm text-slate-500"><span data-sim-out="protegidos"><?= e($fmtInt($protegidos)) ?></span> de <span data-sim-out="imoveis-txt"><?= e($fmtInt($qtdImoveis)) ?></span> imóveis</p>
                <div class="mt-2 h-1.5 rounded-full bg-emerald-50 overflow-hidden">
                    <div class="h-full rounded-full bg-emerald-500" data-sim-out="pct-bar" data-sim-width="1" style="width: <?= $pctRing ?>%"></div>
                    </div>
            </article>
        </div>

        <?php
        $canEditFatura = !empty($canManageBi) && !empty($selectedImobiliariaId);
        $faturaAtualInput = number_format((float) ($fatura['atual'] ?? 0), 2, ',', '.');
        $faturaPctInput = number_format((float) ($fatura['percentual_repasse'] ?? 0), 2, ',', '.');
        $faturaPotencial = (float) ($fatura['potencial'] ?? 0);
        $faturaAtual = (float) ($fatura['atual'] ?? 0);
        $faturaRepasse = (float) ($fatura['repasse'] ?? 0);
        $faturaPct = (float) ($fatura['percentual_repasse'] ?? 0);
        $repassePotencial = isset($fatura['repasse_potencial'])
            ? (float) $fatura['repasse_potencial']
            : round($faturaPotencial * $faturaPct / 100, 2);
        $pctPotencial = $faturaPotencial > 0
            ? round(($repassePotencial / $faturaPotencial) * 100, 2)
            : $faturaPct;
        $faturaPorImobiliaria = $fatura['por_imobiliaria'] ?? [];
        $faturaRefLabel = mes_ref_label($fatura['ref_month'] ?? null);
        ?>
        <div class="kss-panel">
            <div class="kss-head">
                <div>
                    <div class="kss-kicker">
                        <span class="kss-title inline-flex items-center">
                            Fatura e comissão
                            <?= $infoIcon('O valor potencial usa a comissão de cada imobiliária. O repasse usa a comissão da fatura atual. Cada percentual abre com um clique.') ?>
                        </span>
                    </div>
                    <p class="kss-sub">Potencial, fatura do mês e repasse</p>
                </div>
                <?php if (!empty($canManageBi) && empty($selectedImobiliariaId)): ?>
                    <p class="text-xs text-slate-500">Filtre uma imobiliária para editar a fatura.</p>
                <?php endif; ?>
            </div>
            <div class="p-6 space-y-4">
                <?php if ($canEditFatura): ?>
                <form method="post" action="/admin/bi/fatura" class="space-y-4">
                    <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">
                    <input type="hidden" name="imobiliaria_id" value="<?= (int) $selectedImobiliariaId ?>">
                <?php endif; ?>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <article class="kss-card" style="--accent:#5e6774; background:var(--kss-canvas); min-height:132px;">
                            <div class="flex items-center justify-between">
                                <span class="kss-ico bg-slate-200 text-slate-600"><i class="fas fa-file-invoice-dollar"></i></span>
                                <span class="text-xs font-bold text-slate-700">100%</span>
                    </div>
                            <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-slate-500 inline-flex items-center">
                                Valor potencial da fatura
                                <?= $infoIcon('Valor mensal: (imóveis ativos × R$ 500,00) ÷ 12. A comissão deste card é só do valor potencial e não altera o repasse da fatura atual.') ?>
                            </p>
                            <p class="num mt-1 text-3xl font-semibold text-slate-900" data-sim="potencial" data-sim-kind="money" data-sim-formula="1" data-sim-raw="<?= e((string) (float) $faturaPotencial) ?>"><?= e($fmtMoney($faturaPotencial)) ?></p>
                            <p class="mt-1 text-[11px] text-slate-400">Valor potencial de repasse <strong class="font-semibold text-slate-700" data-sim-out="repasse-potencial"><?= e($fmtMoney($repassePotencial)) ?></strong></p>
                            <p class="mt-0.5 text-[11px] text-slate-400">Comissão <strong class="font-semibold text-slate-900" data-sim="pct-potencial" data-sim-kind="pct" data-sim-raw="<?= e((string) $pctPotencial) ?>"><?= e(number_format($pctPotencial, 2, ',', '.')) ?>%</strong></p>
                            <div class="mt-3 h-1.5 rounded-full bg-white/80 overflow-hidden">
                                <div class="h-full rounded-full" style="width:100%; background:#5e6774"></div>
            </div>
                        </article>
                        <article class="kss-card" style="--accent:#7c9e30; background:var(--kss-soft); min-height:132px;">
                            <div class="flex items-center justify-between">
                                <span class="kss-ico bg-blue-100 text-blue-600"><i class="fas fa-receipt"></i></span>
        </div>
                            <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-slate-500 inline-flex items-center">
                                Valor atual da fatura
                                <?= $infoIcon('Valor que a imobiliária pagou no último mês para a seguradora.') ?>
                            </p>
                            <?php if ($canEditFatura): ?>
                                <input type="text" inputmode="decimal" name="valor_fatura_atual"
                                       value="<?= e($faturaAtualInput) ?>"
                                       data-sim="fatura" data-sim-kind="money" data-sim-raw="<?= e((string) (float) $faturaAtual) ?>"
                                       class="num mt-1 w-full text-3xl font-semibold text-slate-900 bg-transparent border-0 p-0 focus:outline-none">
                            <?php else: ?>
                                <p class="num mt-1 text-3xl font-semibold text-slate-900" data-sim="fatura" data-sim-kind="money" data-sim-raw="<?= e((string) (float) $faturaAtual) ?>"><?= e($fmtMoney($faturaAtual)) ?></p>
                            <?php endif; ?>
                            <p class="mt-1 text-[11px] text-slate-400"><?= e($faturaRefLabel) ?></p>
                        </article>
                        <article class="kss-card" style="--accent:#58701f; background:var(--kss-soft); min-height:132px;">
                            <div class="flex items-center justify-between">
                                <span class="kss-ico bg-emerald-100 text-emerald-600"><i class="fas fa-dollar-sign"></i></span>
                </div>
                            <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-slate-500 inline-flex items-center">
                                Repasse imobiliária
                                <?= $infoIcon('Valor atual da fatura × a comissão deste card. Esta comissão é independente da comissão do valor potencial.') ?>
                            </p>
                            <p class="num mt-1 text-3xl font-semibold text-slate-900" data-sim="repasse" data-sim-kind="money" data-sim-formula="1" data-sim-raw="<?= e((string) (float) $faturaRepasse) ?>"><?= e($fmtMoney($faturaRepasse)) ?></p>
                            <p class="mt-1 text-[11px] text-slate-400"><?= e($faturaRefLabel) ?></p>
                            <p class="mt-1 text-[11px] text-slate-400">Comissão <strong class="font-semibold text-slate-900" data-sim="pct-repasse" data-sim-kind="pct" data-sim-raw="<?= e((string) $faturaPct) ?>"><?= e(number_format($faturaPct, 2, ',', '.')) ?>%</strong></p>
                            <?php if ($canEditFatura): ?>
                                <input type="hidden" name="percentual_repasse" value="<?= e($faturaPctInput) ?>">
                            <?php endif; ?>
                        </article>
            </div>
                <?php if (count($faturaPorImobiliaria) > 1): ?>
                    <div class="rounded-xl border border-slate-100 bg-slate-50/80 px-4 py-3">
                        <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-slate-400">Comissão do potencial por imobiliária</p>
                        <div class="mt-2 grid gap-x-4 gap-y-1 sm:grid-cols-2 lg:grid-cols-3 text-[12px] text-slate-600">
                            <?php foreach ($faturaPorImobiliaria as $linhaFatura): ?>
                                <div class="flex items-center justify-between gap-2 min-w-0">
                                    <span class="truncate"><?= e((string) $linhaFatura['nome']) ?></span>
                                    <strong class="num font-semibold text-slate-800 shrink-0"><?= e(number_format((float) $linhaFatura['percentual'], 2, ',', '.')) ?>%</strong>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if ($canEditFatura): ?>
                    <div class="flex justify-end">
                        <button type="submit" class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
                            Salvar fatura
                        </button>
                    </div>
                </form>
                <?php endif; ?>
            </div>
        </div>

        <div class="kss-panel">
            <div class="kss-head">
                <div>
                    <div class="kss-kicker">
                        <span class="kss-title inline-flex items-center">
                            Seguro incêndio
                            <?= $infoIcon('Seguro KSS e Seguro provisório KSS em destaque. Abaixo: convencional KSS, particular e isenção especial.') ?>
                        </span>
                    </div>
                    <p class="kss-sub">Distribuição da carteira</p>
                </div>
            </div>
            <div class="p-6">
                <?php
                $seguroNomesCurtos = [
                    'seguro_kss' => 'Seguro KSS',
                    'cobertura_especial_temporaria' => 'Provisório KSS',
                    'seguros_convencionais' => 'Convencional KSS',
                    'apolice_particular' => 'Particular',
                    'isencao_especial' => 'Isenção especial',
                ];
                ?>
                <div class="kss-seguro-layout">
                    <div class="kss-seguro-cards">
                        <?php foreach ($seguroDestaque as $category): ?>
                            <article class="kss-card kss-seg-hi" style="--accent: <?= e($category['hex']) ?>; background: <?= e($category['soft']) ?>;">
                                <div class="flex items-center justify-between">
                                    <span class="kss-ico <?= e($category['icon']) ?>"><i class="fas <?= e($category['fa']) ?>"></i></span>
                                    <span class="text-xs font-bold <?= e($category['text']) ?>" data-sim-out="cat-pct" data-sim-key="<?= e($category['key']) ?>"><?= e($fmtPct((float) $category['percent'])) ?></span>
                                </div>
                                <p class="kss-seg-name" title="<?= e($category['label']) ?>">
                                    <span><?= e($seguroNomesCurtos[$category['key']] ?? $category['label']) ?></span>
                                    <?= $infoIcon($category['description']) ?>
                                </p>
                                <p class="num mt-1 text-3xl font-semibold text-slate-900" data-sim="cat" data-sim-key="<?= e($category['key']) ?>" data-sim-kind="int" data-sim-raw="<?= (int) $category['value'] ?>"><?= e($fmtInt((int) $category['value'])) ?></p>
                                <div class="mt-auto pt-3 h-1.5 rounded-full bg-white/80 overflow-hidden">
                                    <div class="h-full rounded-full" data-sim-out="cat-bar" data-sim-key="<?= e($category['key']) ?>" data-sim-width="1" style="width: <?= min(100, (float) $category['percent']) ?>%; background: <?= e($category['hex']) ?>"></div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                        <?php foreach ($seguroAbaixo as $category): ?>
                            <article class="kss-card kss-seg-lo" style="--accent: <?= e($category['hex']) ?>; background: <?= e($category['soft']) ?>;">
                                <div class="flex items-center justify-between">
                                    <span class="kss-ico <?= e($category['icon']) ?>"><i class="fas <?= e($category['fa']) ?>"></i></span>
                                    <span class="text-xs font-bold <?= e($category['text']) ?>" data-sim-out="cat-pct" data-sim-key="<?= e($category['key']) ?>"><?= e($fmtPct((float) $category['percent'])) ?></span>
                                </div>
                                <p class="kss-seg-name" title="<?= e($category['label']) ?>">
                                    <span><?= e($seguroNomesCurtos[$category['key']] ?? $category['label']) ?></span>
                                    <?= $infoIcon($category['description']) ?>
                                </p>
                                <p class="num mt-1 text-2xl font-semibold text-slate-900" data-sim="cat" data-sim-key="<?= e($category['key']) ?>" data-sim-kind="int" data-sim-raw="<?= (int) $category['value'] ?>"><?= e($fmtInt((int) $category['value'])) ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                    <div class="kss-chart-well">
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-400 mb-1 inline-flex items-center">
                            Distribuição
                            <?= $infoIcon('O centro mostra os imóveis administrados. As fatias são Seguro KSS, provisório KSS, convencional KSS, particular e isenção especial. A isenção não entra na cobertura protegida.') ?>
                        </p>
                        <div class="flex-1 relative" style="min-height: 200px;">
                            <canvas id="chartDistribuicao"></canvas>
                        </div>
                        <div class="kss-legend">
                            <?php foreach ($seguroBar as $category): ?>
                                <div class="kss-legend-row">
                                    <i class="kss-legend-dot" style="background: <?= e($category['hex']) ?>"></i>
                                    <span class="flex-1 truncate"><?= e($seguroNomesCurtos[$category['key']] ?? $category['label']) ?></span>
                                    <strong class="num text-slate-800" data-sim-out="cat-legend" data-sim-key="<?= e((string) ($category['key'] ?? '')) ?>"><?= e($fmtInt((int) $category['value'])) ?></strong>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

                <?php
                $semAceitacaoQuery = [];
                if (!empty($selectedImobiliariaId)) {
                    $semAceitacaoQuery['imobiliaria_id'] = (int) $selectedImobiliariaId;
                }
                $semAceitacaoUrl = static function (array $extra = []) use ($semAceitacaoQuery): string {
                    $query = array_merge($semAceitacaoQuery, $extra);
                    $qs = http_build_query($query);

                    return '/dashboard/sem-aceitacao' . ($qs !== '' ? '?' . $qs : '');
                };
                ?>
        <div class="kss-panel">
            <div class="kss-head">
                <div>
                    <div class="kss-kicker">
                        <span class="kss-title inline-flex items-center">
                            Sem aceitação
                            <?= $infoIcon((string) ($semAceitacao['description'] ?? 'Imóveis sem aceitação pelas seguradoras.')) ?>
                        </span>
                    </div>
                    <p class="kss-sub">Dois recortes do mesmo total: tipo do imóvel e notificação KSS</p>
                </div>
                <a href="<?= e($semAceitacaoUrl()) ?>" class="inline-flex items-center gap-1.5 text-sm font-semibold text-rose-700 hover:text-rose-800">
                    Ver contratos <i class="fas fa-arrow-right text-[10px]"></i>
                </a>
            </div>
            <div class="p-6">
                <div class="flex items-end justify-between gap-3 mb-4">
                    <p class="text-sm text-slate-500">Total sem aceitação</p>
                    <p class="num text-3xl font-semibold text-slate-900" data-sim="sem-total" data-sim-kind="int" data-sim-raw="<?= (int) ($semAceitacao['total'] ?? 0) ?>"><?= e($fmtInt((int) ($semAceitacao['total'] ?? 0))) ?></p>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div>
                        <p class="mb-2 text-[11px] font-bold uppercase tracking-[0.14em] text-slate-400">Por tipo</p>
                        <div class="grid grid-cols-2 gap-3">
                            <a href="<?= e($semAceitacaoUrl(['tipo' => 'residencial'])) ?>" class="kss-card" style="--accent:#64748b; min-height: 108px;" title="Contratos residenciais sem aceitação">
                                <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Residencial</p>
                                <p class="num mt-2 text-2xl font-semibold text-slate-900" data-sim="sem-res" data-sim-kind="int" data-sim-raw="<?= (int) ($semAceitacao['residencial'] ?? 0) ?>"><?= e($fmtInt((int) ($semAceitacao['residencial'] ?? 0))) ?></p>
                            </a>
                            <a href="<?= e($semAceitacaoUrl(['tipo' => 'comercial'])) ?>" class="kss-card" style="--accent:#334155; min-height: 108px;" title="Contratos comerciais sem aceitação">
                                <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Comercial</p>
                                <p class="num mt-2 text-2xl font-semibold text-slate-900" data-sim="sem-com" data-sim-kind="int" data-sim-raw="<?= (int) ($semAceitacao['comercial'] ?? 0) ?>"><?= e($fmtInt((int) ($semAceitacao['comercial'] ?? 0))) ?></p>
                            </a>
                        </div>
                    </div>
                    <div>
                        <p class="mb-2 text-[11px] font-bold uppercase tracking-[0.14em] text-slate-400">Por notificação</p>
                        <div class="grid grid-cols-2 gap-3">
                            <a href="<?= e($semAceitacaoUrl(['notificado' => '1'])) ?>" class="kss-card" style="--accent:#ea580c; min-height: 108px;" title="Contratos já comunicados (notificação KSS)">
                                <p class="text-[11px] font-bold uppercase tracking-wide text-orange-600">Com notificação</p>
                                <p class="num mt-2 text-2xl font-semibold text-orange-800" data-sim="sem-notif" data-sim-kind="int" data-sim-raw="<?= (int) ($comAltoRisco['comunicados'] ?? 0) ?>"><?= e($fmtInt((int) ($comAltoRisco['comunicados'] ?? 0))) ?></p>
                            </a>
                            <a href="<?= e($semAceitacaoUrl(['notificado' => '0'])) ?>" class="kss-card" style="--accent:#8e2f2f; min-height: 108px;" title="Contratos ainda não notificados">
                                <p class="text-[11px] font-bold uppercase tracking-wide text-rose-700">Sem notificação</p>
                                <p class="num mt-2 text-2xl font-semibold text-rose-800" data-sim="sem-pend" data-sim-kind="int" data-sim-formula="1" data-sim-raw="<?= (int) ($comAltoRisco['pendentes'] ?? 0) ?>"><?= e($fmtInt((int) ($comAltoRisco['pendentes'] ?? 0))) ?></p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php endif; ?>

        <div class="kss-panel">
            <div class="kss-head">
                        <div>
                    <div class="kss-kicker">
                        <span class="kss-title inline-flex items-center">
                            Assist 360 · manutenções
                            <?= $infoIcon('Manutenções da Assist 360 na carteira: agendadas, concluídas e valor de mão de obra custeado pelo seguro KSS.') ?>
                        </span>
                        </div>
                    <p class="kss-sub">De toda a carteira<?= !empty($canManageBi) ? ' · edição manual' : '' ?></p>
                    </div>
                <?php if (!empty($canManageBi) && empty($selectedImobiliariaId)): ?>
                    <p class="text-xs text-slate-500">Filtre uma imobiliária para editar estes números.</p>
        <?php endif; ?>
                    </div>
            <?php
            $canEditAssist = !empty($canManageBi) && !empty($selectedImobiliariaId);
            $valorMoCalculado = number_format((float) ($economia['valor_custeado'] ?? 0), 2, ',', '.');
            $valorMoInput = !empty($economia['is_manual']) ? $valorMoCalculado : '';
            $assistRefMonth = (string) ($sol['ref_month'] ?? date('Y-m'));
            ?>
            <?php
            $agendadoN = (int) ($sol['em_aberto'] ?? 0);
            $concluidoN = (int) ($sol['concluidas'] ?? 0);
            $assistHead = static function (string $label, string $labelClass, string $iconWrap, string $icon, string $info = '') use ($infoIcon): void {
                echo '<div class="flex items-center justify-between gap-2">';
                echo '<p class="text-[11px] font-bold uppercase tracking-[0.14em] ' . $labelClass . ' inline-flex items-center">'
                    . htmlspecialchars($label, ENT_QUOTES, 'UTF-8')
                    . $infoIcon($info)
                    . '</p>';
                echo '<span class="kss-ico ' . $iconWrap . '"><i class="fas ' . $icon . '"></i></span>';
                echo '</div>';
            };
            $infoAgendado = 'Manutenções agendadas ou em andamento.';
            $infoConcluido = 'Manutenções já finalizadas.';
            $infoMo = (string) ($economia['description'] ?? 'Mão de obra das manutenções agendadas e concluídas, custeada pelo Seguro Incêndio KSS.');
            $infoStatus = 'Proporção entre manutenções agendadas e concluídas.';
            ?>
            <?php if ($canEditAssist): ?>
            <form method="post" action="/admin/bi/assist" class="p-5 sm:p-6 space-y-4">
                <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">
                <input type="hidden" name="imobiliaria_id" value="<?= (int) $selectedImobiliariaId ?>">
                <input type="hidden" name="solicitacoes_ref_month" value="<?= e($assistRefMonth) ?>">
                <input type="hidden" name="solicitacoes_canceladas" value="<?= (int) ($sol['canceladas'] ?? 0) ?>">
                <div class="kss-assist">
                    <label class="kss-card" style="--accent:#8a5a12">
                        <?php $assistHead('Agendado', 'text-orange-700', 'bg-orange-100 text-orange-600', 'fa-calendar-day', $infoAgendado); ?>
                        <input type="number" min="0" name="solicitacoes_em_aberto"
                               value="<?= $agendadoN ?>"
                               data-sim="assist-ag" data-sim-kind="int" data-sim-raw="<?= (int) $agendadoN ?>"
                               class="num kss-assist-input">
                        <p class="kss-assist-hint"><span data-sim-out="assist-pct-ag"><?= e($fmtPct(($agendadoN / $assistTotal) * 100)) ?></span> do total</p>
                    </label>
                    <label class="kss-card" style="--accent:#7c9e30">
                        <?php $assistHead('Concluído', 'text-emerald-700', 'bg-emerald-100 text-emerald-600', 'fa-circle-check', $infoConcluido); ?>
                        <input type="number" min="0" name="solicitacoes_concluidas"
                               value="<?= $concluidoN ?>"
                               data-sim="assist-ok" data-sim-kind="int" data-sim-raw="<?= (int) $concluidoN ?>"
                               class="num kss-assist-input">
                        <p class="kss-assist-hint"><span data-sim-out="assist-pct-ok"><?= e($fmtPct(($concluidoN / $assistTotal) * 100)) ?></span> do total</p>
                    </label>
                    <label class="kss-card" style="--accent:#0a0e16">
                        <?php $assistHead('Valor M.O. KSS', 'text-blue-700', 'bg-blue-100 text-blue-600', 'fa-hand-holding-dollar', $infoMo); ?>
                        <input type="text" inputmode="decimal" name="valor_mo_custeado"
                               value="<?= e($valorMoInput) ?>"
                               placeholder="<?= e($valorMoCalculado) ?>"
                               data-sim="assist-mo" data-sim-kind="money" data-sim-formula="1" data-sim-raw="<?= e((string) (float) ($economia['valor_custeado'] ?? 0)) ?>"
                               class="num kss-assist-input money">
                        <p class="kss-assist-hint">Vazio = (agendado + concluído) × <span data-sim="assist-unit" data-sim-kind="money" data-sim-raw="<?= e((string) (float) ($economia['custo_unitario'] ?? 200)) ?>"><?= e($fmtMoney((float) ($economia['custo_unitario'] ?? 200))) ?></span></p>
                    </label>
                    <div class="kss-assist-chart">
                        <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-slate-500 inline-flex items-center">
                            Status
                            <?= $infoIcon($infoStatus) ?>
                        </p>
                        <div class="kss-assist-canvas">
                            <canvas id="chartAssist"></canvas>
                    </div>
                </div>
            </div>
                <div class="flex justify-end">
                    <button type="submit" class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
                        Salvar Assist 360
                        </button>
                    </div>
            </form>
            <?php else: ?>
            <div class="p-5 sm:p-6">
                <div class="kss-assist">
                    <article class="kss-card" style="--accent:#8a5a12">
                        <?php $assistHead('Agendado', 'text-orange-700', 'bg-orange-100 text-orange-600', 'fa-calendar-day', $infoAgendado); ?>
                        <p class="num kss-assist-value" data-sim="assist-ag" data-sim-kind="int" data-sim-raw="<?= (int) $agendadoN ?>"><?= e($fmtInt($agendadoN)) ?></p>
                        <p class="kss-assist-hint"><span data-sim-out="assist-pct-ag"><?= e($fmtPct(($agendadoN / $assistTotal) * 100)) ?></span> do total</p>
                    </article>
                    <article class="kss-card" style="--accent:#7c9e30">
                        <?php $assistHead('Concluído', 'text-emerald-700', 'bg-emerald-100 text-emerald-600', 'fa-circle-check', $infoConcluido); ?>
                        <p class="num kss-assist-value" data-sim="assist-ok" data-sim-kind="int" data-sim-raw="<?= (int) $concluidoN ?>"><?= e($fmtInt($concluidoN)) ?></p>
                        <p class="kss-assist-hint"><span data-sim-out="assist-pct-ok"><?= e($fmtPct(($concluidoN / $assistTotal) * 100)) ?></span> do total</p>
                    </article>
                    <article class="kss-card" style="--accent:#0a0e16">
                        <?php $assistHead('Valor M.O. KSS', 'text-blue-700', 'bg-blue-100 text-blue-600', 'fa-hand-holding-dollar', $infoMo); ?>
                        <p class="num kss-assist-value" style="color:#1e40af; font-size:1.45rem;" data-sim="assist-mo" data-sim-kind="money" data-sim-formula="1" data-sim-raw="<?= e((string) (float) ($economia['valor_custeado'] ?? 0)) ?>"><?= e($fmtMoney((float) ($economia['valor_custeado'] ?? 0))) ?></p>
                        <p class="kss-assist-hint">
                            <span data-sim-out="assist-qtd"><?= e($fmtInt((int) ($economia['assistencias'] ?? 0))) ?></span> × <span data-sim="assist-unit" data-sim-kind="money" data-sim-raw="<?= e((string) (float) ($economia['custo_unitario'] ?? 200)) ?>"><?= e($fmtMoney((float) ($economia['custo_unitario'] ?? 200))) ?></span>
                        </p>
                    </article>
                    <div class="kss-assist-chart">
                        <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-slate-500 inline-flex items-center">
                            Status
                            <?= $infoIcon($infoStatus) ?>
                        </p>
                        <div class="kss-assist-canvas">
                            <canvas id="chartAssist"></canvas>
                </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php $solItems = $sol['items'] ?? []; ?>
            <?php if ($solItems !== []): ?>
            <div class="border-t border-slate-100">
                <div class="px-6 py-4 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-900">Lista do mês</h3>
                    <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-full"><?= count($solItems) ?></span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-slate-400 uppercase text-[11px] tracking-wide">
                            <tr>
                                <th class="text-left px-6 py-3 font-semibold">Protocolo</th>
                                <th class="text-left px-6 py-3 font-semibold">Locatário</th>
                                <th class="text-left px-6 py-3 font-semibold">Categoria</th>
                                <th class="text-left px-6 py-3 font-semibold">Status</th>
                                <th class="text-left px-6 py-3 font-semibold">Grupo</th>
                                <th class="text-left px-6 py-3 font-semibold">Abertura</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($solItems as $item): ?>
                                <?php
                                $grupoColor = match ((string) ($item['grupo'] ?? '')) {
                                    'concluidas' => 'bg-emerald-50 text-emerald-700',
                                    'canceladas' => 'bg-rose-50 text-rose-700',
                                    'aberto', 'em_aberto' => 'bg-orange-50 text-orange-700',
                                    default => 'bg-slate-100 text-slate-600',
                                };
                                $createdAt = !empty($item['created_at']) ? date('d/m/Y H:i', strtotime((string) $item['created_at'])) : '—';
                                ?>
                                <tr class="hover:bg-slate-50/80">
                                    <td class="px-6 py-3 font-semibold text-slate-900"><?= e((string) ($item['numero'] ?? '')) ?></td>
                                    <td class="px-6 py-3 text-slate-700"><?= e((string) ($item['locatario_nome'] ?? '')) ?></td>
                                    <td class="px-6 py-3 text-slate-500"><?= e((string) ($item['categoria_nome'] ?? '—')) ?></td>
                                    <td class="px-6 py-3 text-slate-700"><?= e((string) ($item['status_nome'] ?? '')) ?></td>
                                    <td class="px-6 py-3">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold <?= e($grupoColor) ?>">
                                            <?= e((string) ($item['grupo_label'] ?? '')) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-slate-500"><?= e($createdAt) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <?php
        $showOnerosasChart = true;
        require __DIR__ . '/kpi-garantias-funil.php';
        ?>

        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
        <script>
            const fmtBR = (n) => Number(n).toLocaleString('pt-BR');
            Chart.defaults.font.family = 'Manrope, Segoe UI, sans-serif';
            Chart.defaults.color = '#5e6774';
            Chart.defaults.plugins.tooltip.backgroundColor = '#0a0e16';
            Chart.defaults.plugins.tooltip.titleColor = '#fff';
            Chart.defaults.plugins.tooltip.bodyColor = '#e2e8f0';
            Chart.defaults.plugins.tooltip.padding = 12;
            Chart.defaults.plugins.tooltip.cornerRadius = 10;
            Chart.defaults.plugins.tooltip.displayColors = true;
            Chart.defaults.plugins.legend.display = false;

            const centerText = {
                id: 'centerText',
                afterDraw(chart, _args, opts) {
                    const { ctx, chartArea } = chart;
                    if (!chartArea || !opts || !opts.value) return;
                    const x = (chartArea.left + chartArea.right) / 2;
                    const y = (chartArea.top + chartArea.bottom) / 2;
                    ctx.save();
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillStyle = '#0a0e16';
                    ctx.font = '700 ' + (opts.size || 22) + 'px ui-sans-serif, system-ui, sans-serif';
                    ctx.fillText(opts.value, x, y - 7);
                    ctx.fillStyle = '#94a3b8';
                    ctx.font = '600 ' + (opts.labelSize || 11) + 'px ui-sans-serif, system-ui, sans-serif';
                    ctx.fillText(opts.label || '', x, y + 11);
                    ctx.restore();
                }
            };

            const barValueLabels = {
                id: 'barValueLabels',
                afterDatasetsDraw(chart) {
                    const { ctx } = chart;
                    const meta = chart.getDatasetMeta(0);
                    ctx.save();
                    ctx.font = '600 12px ui-sans-serif, system-ui, sans-serif';
                    ctx.fillStyle = '#0a0e16';
                    ctx.textBaseline = 'middle';
                    meta.data.forEach((bar, i) => {
                        const val = chart.data.datasets[0].data[i];
                        ctx.fillText(fmtBR(val), bar.x + 10, bar.y);
                    });
                    ctx.restore();
                }
            };

            const doughnutOpts = (center) => ({
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                        plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ' ' + ctx.label + ': ' + fmtBR(ctx.parsed)
                        }
                    },
                    centerText: center
                },
                animation: { animateRotate: true, duration: 900 }
            });

            const seguro = <?= json_encode($chartSeguro, JSON_UNESCAPED_UNICODE) ?>;
            const elSeguro = document.getElementById('chartDistribuicao');
            if (elSeguro && seguro.data && seguro.data.length) {
                const totalSeguro = seguro.data.reduce((a, b) => a + b, 0);
                window.kssSeguroKeys = seguro.keys || [];
                window.kssChartSeguro = new Chart(elSeguro, {
                    type: 'doughnut',
                    data: {
                        labels: seguro.labels,
                        datasets: [{
                            data: seguro.data,
                            backgroundColor: seguro.colors,
                            borderWidth: 4,
                            borderColor: '#fff',
                            hoverOffset: 8,
                            borderRadius: 8
                        }]
                    },
                    options: doughnutOpts({ value: fmtBR(<?= (int) $qtdImoveis ?>), label: 'administrados' }),
                    plugins: [centerText]
                });
            }

            const assist = <?= json_encode($chartAssist, JSON_UNESCAPED_UNICODE) ?>;
            const elAssist = document.getElementById('chartAssist');
            if (elAssist) {
                const totalAssist = assist.data.reduce((a, b) => a + b, 0);
                const assistOpts = doughnutOpts({ value: fmtBR(totalAssist), label: 'atendimentos', size: 18, labelSize: 10 });
                assistOpts.cutout = '68%';
                window.kssChartAssist = new Chart(elAssist, {
                    type: 'doughnut',
                    data: {
                        labels: assist.labels,
                        datasets: [{
                            data: assist.data,
                            backgroundColor: assist.colors,
                            borderWidth: 3,
                            borderColor: '#f8fafc',
                            hoverOffset: 4,
                            borderRadius: 6
                        }]
                    },
                    options: assistOpts,
                    plugins: [centerText]
                });
            }

            const garantias = <?= json_encode($chartGarantias, JSON_UNESCAPED_UNICODE) ?>;
            const elGar = document.getElementById('chartGarantias');
            if (elGar && garantias.data && garantias.data.length) {
                window.kssGarantiaKeys = garantias.keys || [];
                window.kssChartGarantias = new Chart(elGar, {
                    type: 'bar',
                    data: {
                        labels: garantias.labels,
                        datasets: [{
                            data: garantias.data,
                            backgroundColor: garantias.colors,
                            borderRadius: 10,
                            borderSkipped: false,
                            barThickness: 22
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        layout: { padding: { right: 48 } },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: { label: (ctx) => ' ' + fmtBR(ctx.parsed.x) }
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                grid: { color: '#f1f5f9', drawBorder: false },
                                ticks: { display: false },
                                border: { display: false }
                            },
                            y: {
                                grid: { display: false },
                                ticks: { color: '#334155', font: { weight: '600', size: 12 } },
                                border: { display: false }
                            }
                        },
                        animation: { duration: 900 }
                    },
                    plugins: [barValueLabels]
                });
            }
        </script>
    <?php endif; ?>
    <script>
    (function () {
        var root = document.querySelector('.kss-bi');
        if (!root) return;
        var abrir = document.getElementById('abrir-simulacao-bi');
        var rotuloBtn = abrir ? abrir.innerHTML : '';
        var saidaBackup = [];
        var chartBackup = null;

        function parseBr(v) {
            var s = String(v || '').trim().replace(/[R$\u00a0\s]/g, '');
            if (s.indexOf(',') >= 0) s = s.replace(/\./g, '').replace(',', '.');
            else if (/^\d{1,3}(\.\d{3})+$/.test(s)) s = s.replace(/\./g, '');
            var n = parseFloat(s);
            return isNaN(n) ? 0 : Math.max(0, n);
        }
        function parseIntBr(v) {
            return Math.round(parseBr(String(v || '').replace(/[^\d,.-]/g, '')));
        }
        function fmtInt(n) {
            return Math.round(Number(n) || 0).toLocaleString('pt-BR');
        }
        function fmtMoney(n) {
            return (Number(n) || 0).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
        function fmtPct(n) {
            var v = Number(n) || 0;
            if (Math.abs(v - Math.round(v)) < 0.05) return Math.round(v).toLocaleString('pt-BR') + '%';
            return v.toLocaleString('pt-BR', { minimumFractionDigits: 1, maximumFractionDigits: 1 }) + '%';
        }
        function nodes(attr, name, key) {
            var sel = '[' + attr + '="' + name + '"]';
            if (key !== undefined && key !== null && key !== '') sel += '[data-sim-key="' + String(key).replace(/"/g, '') + '"]';
            return Array.prototype.slice.call(root.querySelectorAll(sel));
        }
        function fieldInput(el) {
            return el.tagName === 'INPUT' ? el : el.querySelector('input');
        }
        function valueOf(el) {
            if (!el) return 0;
            var kind = el.dataset.simKind || 'int';
            var input = fieldInput(el);
            var raw = '';
            if (input && document.activeElement === input) raw = String(input.value || '').trim();
            else if (el.tagName === 'INPUT') raw = String(el.value || '').trim();
            else raw = String(el.textContent || '').trim();
            if (raw === '') raw = el.dataset.simRaw || '0';
            return kind === 'int' ? parseIntBr(raw) : parseBr(raw);
        }
        function read(name, key) {
            var list = nodes('data-sim', name, key);
            return list.length ? valueOf(list[0]) : 0;
        }
        function writeOut(name, key, text) {
            nodes('data-sim-out', name, key).forEach(function (el) {
                if (el.dataset.simWidth === '1') el.style.width = text;
                else el.textContent = text;
            });
        }
        function fmtPctNum(n) {
            return (Number(n) || 0).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
        function paintField(el, num) {
            var kind = el.dataset.simKind || 'int';
            var text = kind === 'pct' ? (fmtPctNum(num) + '%') : (kind === 'money' ? fmtMoney(num) : fmtInt(num));
            if (kind === 'money' && el.tagName !== 'INPUT') text = 'R$ ' + text;
            el.dataset.simRaw = String(num);
            if (el.tagName === 'INPUT') {
                el.value = text;
                return;
            }
            if (el.querySelector('input')) return;
            el.textContent = text;
        }
        function writeFormula(name, key, num, kind) {
            nodes('data-sim', name, key).forEach(function (el) {
                if (el.dataset.simFormula !== '1' && el.dataset.simTouched === '1') return;
                var input = fieldInput(el);
                if (input && document.activeElement === input) return;
                paintField(el, num);
            });
        }
        function openEditor(el) {
            if (!el || el.tagName === 'INPUT' || el.querySelector('input')) return;
            var kind = el.dataset.simKind || 'int';
            var input = document.createElement('input');
            input.type = 'text';
            input.className = 'kss-sim-input num';
            var anterior = (el.textContent || '').trim();
            input.value = anterior;
            el.textContent = '';
            el.appendChild(input);
            input.focus();
            input.select();
            var fechado = false;
            var fechar = function (cancelar) {
                if (fechado) return;
                fechado = true;
                if (cancelar) {
                    el.textContent = anterior;
                    return;
                }
                var n = kind === 'int' ? parseIntBr(input.value) : parseBr(input.value);
                el.dataset.simTouched = '1';
                el.dataset.simRaw = String(n);
                el.textContent = kind === 'pct' ? (fmtPctNum(n) + '%') : (kind === 'money' ? ('R$ ' + fmtMoney(n)) : fmtInt(n));
                if (el.dataset.sim === 'pct-repasse') sincronizarRepasseSalvo(n);
                if (root.classList.contains('kss-simulando')) recalc();
                else atualizarComissoes();
            };
            input.addEventListener('blur', function () { fechar(false); });
            input.addEventListener('keydown', function (ev) {
                if (ev.key === 'Enter') { ev.preventDefault(); input.blur(); }
                if (ev.key === 'Escape') { ev.preventDefault(); fechar(true); }
            });
        }
        function paintDoughnut(chart, values, center) {
            if (!chart) return;
            chart.data.datasets[0].data = values;
            if (chart.options.plugins && chart.options.plugins.centerText) {
                chart.options.plugins.centerText.value = fmtInt(center);
            }
            chart.update();
        }
        function sincronizarRepasseSalvo(n) {
            if (root.classList.contains('kss-simulando')) return;
            var campo = root.querySelector('input[name="percentual_repasse"]');
            if (!campo) return;
            campo.value = fmtPctNum(n);
        }
        function atualizarComissoes() {
            var potencial = read('potencial');
            var fatura = read('fatura');
            var pctPot = read('pct-potencial');
            var pctRep = read('pct-repasse');
            writeOut('repasse-potencial', null, 'R$ ' + fmtMoney(potencial * pctPot / 100));
            writeFormula('repasse', null, fatura * pctRep / 100, 'money');
        }
        function recalc() {
            var imoveis = read('imoveis');
            var valorImovel = nodes('data-sim', 'valor-imovel').length ? read('valor-imovel') : 500000;
            var unitFatura = nodes('data-sim', 'fatura-unit').length ? read('fatura-unit') : 500;
            var meses = nodes('data-sim', 'fatura-meses').length ? read('fatura-meses') : 12;
            var fatura = read('fatura');
            var pctPot = read('pct-potencial');
            var pctRep = read('pct-repasse');
            writeOut('imoveis-txt', null, fmtInt(imoveis));
            writeFormula('patrimonio', null, imoveis * valorImovel, 'money');
            writeFormula('potencial', null, meses > 0 ? (imoveis * unitFatura) / meses : 0, 'money');
            writeFormula('repasse', null, fatura * pctRep / 100, 'money');
            writeOut('repasse-potencial', null, 'R$ ' + fmtMoney(read('potencial') * pctPot / 100));

            var catNodes = nodes('data-sim', 'cat');
            var protegidos = 0;
            catNodes.forEach(function (el) {
                if (el.dataset.simKey === 'isencao_especial') return;
                protegidos += valueOf(el);
            });
            var pctProt = imoveis > 0 ? (protegidos / imoveis) * 100 : 0;
            writeOut('protegidos', null, fmtInt(protegidos));
            writeOut('pct-protecao', null, fmtPct(pctProt));
            writeOut('pct-bar', null, Math.max(0, Math.min(100, pctProt)) + '%');
            var ring = root.querySelector('[data-sim-ring]');
            if (ring) {
                var arco = Math.max(0, Math.min(100, pctProt));
                ring.style.background = 'conic-gradient(var(--kss-green) 0 ' + arco + '%, var(--kss-line) ' + arco + '% 100%)';
            }
            catNodes.forEach(function (el) {
                var key = el.dataset.simKey;
                var qtd = valueOf(el);
                var parte = imoveis > 0 ? (qtd / imoveis) * 100 : 0;
                writeOut('cat-pct', key, fmtPct(parte));
                writeOut('cat-bar', key, Math.max(0, Math.min(100, parte)) + '%');
                writeOut('cat-legend', key, fmtInt(qtd));
            });
            var segKeys = window.kssSeguroKeys || catNodes.map(function (el) { return el.dataset.simKey; });
            var segData = segKeys.map(function (key) { return read('cat', key); });
            var segSum = segData.reduce(function (a, b) { return a + b; }, 0);
            segKeys.forEach(function (key, i) {
                var w = segSum > 0 ? (segData[i] / segSum) * 100 : 0;
                writeOut('segbar', key, w + '%');
            });
            paintDoughnut(window.kssChartSeguro, segData, imoveis);
            var semTotal = read('sem-total');
            var semNotif = read('sem-notif');
            writeFormula('sem-pend', null, Math.max(0, semTotal - semNotif), 'int');

            var ag = read('assist-ag');
            var ok = read('assist-ok');
            var assistDenom = ag + ok;
            writeOut('assist-pct-ag', null, fmtPct(assistDenom > 0 ? (ag / assistDenom) * 100 : 0));
            writeOut('assist-pct-ok', null, fmtPct(assistDenom > 0 ? (ok / assistDenom) * 100 : 0));
            writeOut('assist-qtd', null, fmtInt(assistDenom));
            var unitAssist = nodes('data-sim', 'assist-unit').length ? read('assist-unit') : 200;
            writeFormula('assist-mo', null, assistDenom * unitAssist, 'money');
            paintDoughnut(window.kssChartAssist, [ag, ok], assistDenom);

            var funilQtd = {};
            var funilVal = {};
            nodes('data-sim', 'funil-qtd').forEach(function (el) { funilQtd[el.dataset.simKey] = valueOf(el); });
            nodes('data-sim', 'funil-val').forEach(function (el) { funilVal[el.dataset.simKey] = valueOf(el); });
            var baseQtd = funilQtd.cotacoes || 0;
            var baseVal = funilVal.cotacoes || 0;
            var pctQtd = {};
            var pctVal = {};
            Object.keys(funilQtd).forEach(function (key) {
                pctQtd[key] = baseQtd > 0 ? (funilQtd[key] / baseQtd) * 100 : 0;
            });
            Object.keys(funilVal).forEach(function (key) {
                pctVal[key] = baseVal > 0 ? (funilVal[key] / baseVal) * 100 : 0;
            });
            if (baseQtd > 0 && (funilQtd.pre_aprovados || 0) + (funilQtd.recusados || 0) === baseQtd) {
                pctQtd.recusados = 100 - pctQtd.pre_aprovados;
            }
            if (baseVal > 0 && Math.abs(((funilVal.pre_aprovados || 0) + (funilVal.recusados || 0)) - baseVal) < 0.02) {
                pctVal.recusados = 100 - pctVal.pre_aprovados;
            }
            var baseApolice = funilVal.pre_aprovados || 0;
            pctVal.apolices_emitidas = baseApolice > 0 ? ((funilVal.apolices_emitidas || 0) / baseApolice) * 100 : 0;
            Object.keys(pctQtd).forEach(function (key) {
                writeOut('funil-pct-qtd', key, fmtPct(pctQtd[key]));
            });
            Object.keys(pctVal).forEach(function (key) {
                writeOut('funil-pct-val', key, fmtPct(pctVal[key]));
            });
            var pre = funilQtd.pre_aprovados || 0;
            var apo = funilQtd.apolices_emitidas || 0;
            writeOut('conversao', null, fmtPct(pre > 0 ? (apo / pre) * 100 : 0));
            nodes('data-sim', 'rank-pre').forEach(function (el) {
                var row = el.dataset.simKey;
                var base = valueOf(el);
                var apolices = read('rank-apo', row);
                writeOut('rank-conv', row, fmtPct(base > 0 ? (apolices / base) * 100 : 0));
            });

            var garKeys = window.kssGarantiaKeys || nodes('data-sim', 'gar').map(function (el) { return el.dataset.simKey; });
            var garData = garKeys.map(function (key) { return read('gar', key); });
            var garTotal = garData.reduce(function (a, b) { return a + b; }, 0);
            writeOut('gar-total', null, fmtInt(garTotal));
            writeOut('gar-pct', null, fmtPct(imoveis > 0 ? (garTotal / imoveis) * 100 : 0));
            if (window.kssChartGarantias) {
                window.kssChartGarantias.data.datasets[0].data = garData;
                window.kssChartGarantias.update();
            }
        }
        function guardarSaida() {
            saidaBackup = [];
            root.querySelectorAll('[data-sim-out]').forEach(function (el) {
                saidaBackup.push({ el: el, html: el.innerHTML, width: el.style.width, className: el.className });
            });
            function snap(chart) {
                if (!chart) return null;
                var center = chart.options.plugins && chart.options.plugins.centerText
                    ? chart.options.plugins.centerText.value
                    : null;
                return { data: chart.data.datasets[0].data.slice(), center: center };
            }
            chartBackup = {
                seguro: snap(window.kssChartSeguro),
                assist: snap(window.kssChartAssist),
                gar: snap(window.kssChartGarantias)
            };
        }
        function restaurarSaida() {
            saidaBackup.forEach(function (item) {
                item.el.innerHTML = item.html;
                item.el.style.width = item.width;
                item.el.className = item.className;
            });
            var ring = root.querySelector('[data-sim-ring]');
            if (ring) ring.style.background = '';
            function restore(chart, snap) {
                if (!chart || !snap) return;
                chart.data.datasets[0].data = snap.data.slice();
                if (snap.center != null && chart.options.plugins && chart.options.plugins.centerText) {
                    chart.options.plugins.centerText.value = snap.center;
                }
                chart.update();
            }
            if (chartBackup) {
                restore(window.kssChartSeguro, chartBackup.seguro);
                restore(window.kssChartAssist, chartBackup.assist);
                restore(window.kssChartGarantias, chartBackup.gar);
            }
        }
        function ativar() {
            guardarSaida();
            root.classList.add('kss-simulando');
            abrir.innerHTML = '<i class="fas fa-calculator"></i> Sair da simulação';
            root.querySelectorAll('[data-sim]').forEach(function (el) {
                if (el.dataset.simOn === '1') return;
                el.dataset.simOn = '1';
                if (el.tagName === 'INPUT') {
                    el.dataset.simBackup = el.value;
                    el.classList.add('kss-sim-input');
                    if (el.dataset.simFormula === '1' && String(el.value || '').trim() !== '') el.dataset.simTouched = '1';
                    return;
                }
                el.dataset.simBackup = el.innerHTML;
            });
            recalc();
        }
        function desativar() {
            restaurarSaida();
            root.classList.remove('kss-simulando');
            abrir.innerHTML = rotuloBtn;
            root.querySelectorAll('[data-sim]').forEach(function (el) {
                delete el.dataset.simOn;
                delete el.dataset.simTouched;
                if (el.tagName === 'INPUT') {
                    el.classList.remove('kss-sim-input');
                    return;
                }
                if (el.dataset.simBackup != null) el.innerHTML = el.dataset.simBackup;
            });
        }
        if (abrir && abrir.tagName !== 'A') {
            abrir.addEventListener('click', function () {
                if (root.classList.contains('kss-simulando')) desativar();
                else ativar();
            });
        }
        root.querySelectorAll('form[action*="/admin/bi"]').forEach(function (form) {
            form.addEventListener('submit', function (ev) {
                if (root.classList.contains('kss-simulando')) ev.preventDefault();
            });
        });
        root.addEventListener('click', function (ev) {
            var alvo = ev.target.closest('[data-sim]');
            if (!alvo || ev.target.tagName === 'INPUT' || alvo.dataset.simFormula === '1') return;
            var comissao = alvo.dataset.sim === 'pct-potencial' || alvo.dataset.sim === 'pct-repasse';
            if (!comissao && !root.classList.contains('kss-simulando')) return;
            if (ev.target.closest('a')) ev.preventDefault();
            openEditor(alvo);
        });
        root.addEventListener('input', function (ev) {
            if (!root.classList.contains('kss-simulando')) return;
            var el = ev.target.closest('[data-sim]');
            if (!el || !ev.isTrusted) return;
            el.dataset.simTouched = '1';
            recalc();
        });
    })();
    </script>
</section>
