<?php
$pageTitle = 'Simulação';
$currentPage = 'admin-simulacao';
ob_start();
?>
<style>
    .kss-sim .num { font-variant-numeric: tabular-nums; letter-spacing: -0.03em; }
    .kss-sim .kss-panel {
        background: var(--kss-paper);
        border: 1px solid var(--kss-line);
        border-radius: 14px;
    }
    .kss-sim .kss-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.15rem 1.25rem 1rem;
        border-bottom: 1px solid var(--kss-line);
    }
    .kss-sim .kss-kicker { display: flex; align-items: center; gap: 0.65rem; }
    .kss-sim .kss-kicker::before {
        content: "";
        width: 4px;
        height: 1.15rem;
        border-radius: 99px;
        background: var(--kss-green);
        flex-shrink: 0;
    }
    .kss-sim .kss-title {
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--kss-green);
    }
    .kss-sim .kss-sub { color: var(--kss-muted); font-size: 0.8rem; margin-top: 0.2rem; }
    .kss-sim .kss-card {
        position: relative;
        background: var(--kss-paper);
        border: 1px solid var(--kss-line);
        border-radius: 14px;
        padding: 1.15rem 1.15rem 1.05rem 1.25rem;
        min-height: 148px;
        display: flex;
        flex-direction: column;
    }
    .kss-sim .kss-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background: var(--accent, #7c9e30);
        border-radius: inherit;
        clip-path: inset(0 calc(100% - 4px) 0 0 round 14px);
        pointer-events: none;
    }
    .kss-sim .kss-card.dark {
        background: var(--kss-hero);
        border-color: var(--kss-hero);
        color: #fff;
    }
    .kss-sim .kss-card.dark::before { background: #7c9e30; }
    .kss-sim .kss-ico {
        width: 2.35rem;
        height: 2.35rem;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .kss-sim .kss-topo {
        display: grid;
        gap: 1rem;
        grid-template-columns: minmax(0, 1fr);
    }
    @media (min-width: 1280px) {
        .kss-sim .kss-topo {
            grid-template-columns: minmax(10.5rem, 0.85fr) minmax(0, 2.15fr) minmax(11.5rem, 0.95fr);
        }
    }
    .kss-sim .kss-split {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        min-height: 0;
        min-width: 0;
        padding: 0;
        overflow: hidden;
    }
    .kss-sim .kss-split-side {
        padding: 1.15rem 1.15rem 1.05rem 1.25rem;
        min-width: 0;
        overflow: hidden;
        container-type: inline-size;
    }
    .kss-sim .kss-split-side p { max-width: 100%; overflow-wrap: anywhere; }
    .kss-sim .kss-split-side .num {
        font-size: clamp(1rem, 8.4cqi, 1.65rem);
        line-height: 1.2;
        letter-spacing: -0.03em;
    }
    .kss-sim .kss-split-line { background: var(--kss-line); }
    @media (min-width: 640px) {
        .kss-sim .kss-split { grid-template-columns: minmax(0, 1fr) 1px minmax(0, 1fr); }
        .kss-sim .kss-split-line { min-height: 100%; }
    }
    @media (max-width: 639px) {
        .kss-sim .kss-split-line { height: 1px; }
    }
    .kss-sim .kss-ring {
        width: 5.25rem;
        height: 5.25rem;
        border-radius: 999px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        background: conic-gradient(#7c9e30 0 var(--pct), var(--kss-line) var(--pct) 100%);
    }
    .kss-sim .kss-ring > span {
        width: 3.85rem;
        height: 3.85rem;
        border-radius: 999px;
        background: var(--kss-paper);
        display: grid;
        place-items: center;
        font-weight: 800;
        font-size: 0.95rem;
        color: var(--kss-ink);
    }
    .kss-sim .kss-seguro {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.75rem;
    }
    @media (min-width: 640px) {
        .kss-sim .kss-seguro { grid-template-columns: 1fr 1fr; }
    }
    @media (min-width: 1024px) {
        .kss-sim .kss-seguro { grid-template-columns: repeat(6, minmax(0, 1fr)); }
        .kss-sim .kss-seguro .kss-seg-hi { grid-column: span 3; }
        .kss-sim .kss-seguro .kss-seg-lo { grid-column: span 2; }
    }
    .kss-sim .kss-seguro-layout {
        display: grid;
        gap: 1.15rem;
        align-items: stretch;
    }
    @media (min-width: 1280px) {
        .kss-sim .kss-seguro-layout { grid-template-columns: minmax(0, 1.25fr) minmax(280px, 0.75fr); }
    }
    .kss-sim .kss-chart-well {
        background: var(--kss-canvas);
        border: 1px solid var(--kss-line);
        border-radius: 14px;
        padding: 1rem 1.1rem 0.85rem;
        min-height: 280px;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .kss-sim .kss-legend { display: flex; flex-direction: column; gap: 0.45rem; margin-top: 0.75rem; }
    .kss-sim .kss-legend-row { display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; color: #5e6774; }
    .kss-sim .kss-legend-dot { width: 0.55rem; height: 0.55rem; border-radius: 99px; flex-shrink: 0; }
    .kss-sim .kss-assist {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.85rem;
        align-items: stretch;
    }
    @media (min-width: 1024px) {
        .kss-sim .kss-assist { grid-template-columns: repeat(3, minmax(0, 1fr)) minmax(168px, 0.92fr); }
    }
    .kss-sim .kss-assist .kss-card { min-height: 0; }
    .kss-sim .kss-assist-chart {
        background: var(--kss-canvas);
        border: 1px solid var(--kss-line);
        border-radius: 14px;
        padding: 0.85rem 0.95rem 0.8rem;
        display: flex;
        flex-direction: column;
        min-height: 168px;
    }
    .kss-sim .kss-assist-canvas { position: relative; height: 124px; flex: 0 0 auto; }
    .kss-sim-pdf { width: 1180px; background: #f3f4f6; padding: 16px; box-sizing: border-box; }
    .kss-sim-pdf > * { margin-top: 0 !important; }
    .kss-sim-pdf .kss-topo { grid-template-columns: minmax(10.5rem, 0.85fr) minmax(0, 2.15fr) minmax(11.5rem, 0.95fr) !important; }
    .kss-sim-pdf .kss-split { grid-template-columns: minmax(0, 1fr) 1px minmax(0, 1fr) !important; overflow: visible !important; }
    .kss-sim-pdf .kss-split-line { min-height: 100% !important; height: auto !important; }
    .kss-sim-pdf .kss-split-side { overflow: visible !important; }
    .kss-sim-pdf .kss-split-side .num { font-size: 1.35rem !important; overflow-wrap: normal !important; }
    .kss-sim-pdf .kss-seguro-layout { grid-template-columns: minmax(0, 1.25fr) minmax(280px, 0.75fr) !important; }
    .kss-sim-pdf .kss-seguro { grid-template-columns: repeat(6, minmax(0, 1fr)) !important; }
    .kss-sim-pdf .kss-seguro .kss-seg-hi { grid-column: span 3 !important; }
    .kss-sim-pdf .kss-seguro .kss-seg-lo { grid-column: span 2 !important; }
    .kss-sim-pdf .kss-assist { grid-template-columns: repeat(3, minmax(0, 1fr)) minmax(168px, 0.92fr) !important; }
    .kss-sim-pdf .kss-funil { grid-template-columns: repeat(3, minmax(0, 1fr)) !important; }
    .kss-sim-pdf .kss-fatura { grid-template-columns: repeat(3, minmax(0, 1fr)) !important; }
    .kss-sim-pdf .kss-gar-layout { grid-template-columns: minmax(0, 2fr) minmax(240px, 0.85fr) !important; }
    .kss-sim-pdf .kss-chart-well { height: auto !important; }
    .kss-sim-pdf .kss-pdf-bloco { margin: 0 0 12px; }
    .kss-sim-pdf .kss-card::before,
    .kss-sim-pdf .kss-card.dark::before { content: none !important; display: none !important; }
    .kss-sim-pdf .kss-card { border-left: 4px solid var(--accent, #7c9e30) !important; }
    .kss-sim-pdf .kss-cash-grid,
    .kss-sim-pdf .kss-cash-split { display: grid !important; grid-template-columns: 1fr 1fr !important; }
    .kss-sim-pdf .kss-cash-grid { gap: 1rem !important; }
    .kss-sim-pdf .kss-cash-split { gap: 2rem !important; }
    .kss-sim .kss-drop > summary { cursor: pointer; list-style: none; }
    .kss-sim .kss-drop > summary::-webkit-details-marker { display: none; }
    .kss-sim .kss-drop > summary::after {
        content: "";
        width: 0.45rem;
        height: 0.45rem;
        border-right: 2px solid #64748b;
        border-bottom: 2px solid #64748b;
        transform: rotate(45deg);
        margin: 0 0.15rem 0.35rem 0;
        flex-shrink: 0;
    }
    .kss-sim .kss-drop[open] > summary::after { transform: rotate(-135deg); margin-bottom: 0.1rem; }
    .kss-sim .kss-drop:not([open]) > summary { border-bottom: 0; }
    .kss-sim .kss-tabelas h3 { font-size: 16px; margin: 18px 0 9px; font-weight: 700; color: #17210d; }
    .kss-sim .kss-tabelas h3:first-child { margin-top: 0; }
    .kss-sim .kss-tabela-scroll { overflow: auto; }
    .kss-sim .kss-tabelas table { width: 100%; border-collapse: collapse; font-size: 12px; min-width: 730px; }
    .kss-sim .kss-tabelas th { background: #8fad20; color: #102009; text-align: right; padding: 8px 5px; white-space: normal; font-weight: 700; }
    .kss-sim .kss-tabelas td { padding: 7px 5px; text-align: right; border-bottom: 1px solid #e3e9da; white-space: nowrap; }
    .kss-sim .kss-tabelas th:first-child,
    .kss-sim .kss-tabelas td:first-child { text-align: left; }
    .kss-sim .kss-tabelas td.original { background: #efffae; font-weight: 650; }
    .kss-sim .kss-tabelas td.adjusted { background: #e0efc9; font-weight: 700; }
    .kss-sim .kss-tabelas tr.ativa td:first-child { box-shadow: inset 3px 0 0 #466c14; font-weight: 700; }
    .kss-sim .kss-tabelas-manut { margin-top: 22px; }
    .kss-sim .kss-tabelas-manut table { min-width: 0; }
    .kss-sim .kss-tabelas-manut td { white-space: normal; vertical-align: top; }
    .kss-sim-pdf .kss-tabela-scroll { overflow: visible !important; }
    .kss-sim-pdf .kss-tabelas table { min-width: 0 !important; font-size: 10px; }
    .kss-sim-pdf .kss-tabelas th,
    .kss-sim-pdf .kss-tabelas td { white-space: normal !important; }
    .kss-sim-modal[hidden] { display: none; }
</style>

<section class="kss-sim kss-bi space-y-5">
    <div class="kss-panel">
        <div class="flex flex-col gap-4 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 sm:py-5">
            <div class="min-w-0">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#7c9e30]">Carteira</p>
                <h3 class="mt-1 text-xl sm:text-2xl font-semibold text-slate-900">Simulação</h3>
                <p class="mt-1 text-sm text-slate-500">O mesmo padrão do B.I., inclusive garantias e garantidoras. Seguro, sem aceitação e Assist 360 entram sozinhos, com cerca de 95% da carteira protegida. Nada aqui grava no banco.</p>
            </div>
            <div class="flex w-full shrink-0 flex-col gap-2 sm:w-auto sm:flex-row">
                <button type="button" id="baixar-pdf" class="inline-flex w-full sm:w-auto items-center justify-center gap-2 whitespace-nowrap rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    <i class="fas fa-file-pdf"></i> Baixar PDF
                </button>
                <button type="button" id="abrir-nova-imobiliaria" class="inline-flex w-full sm:w-auto items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-[#7c9e30] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#6d8b28]">
                    <i class="fas fa-plus"></i> Nova imobiliária
                </button>
            </div>
        </div>
    </div>

    <div class="kss-topo">
        <article class="kss-card dark" style="--accent:#7c9e30">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Qtd imóveis ADM</p>
                <span class="kss-ico bg-white/10 text-sky-300"><i class="fas fa-building"></i></span>
            </div>
            <p id="sim-qtd" class="num mt-auto pt-6 text-4xl font-semibold tracking-tight">—</p>
            <p class="mt-2 text-sm text-slate-400">Imóveis sob administração</p>
        </article>

        <article class="kss-card kss-split" style="--accent:#0a0e16">
            <div class="kss-split-side">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Valor imóvel administrado</p>
                    <span class="kss-ico bg-blue-50 text-blue-600"><i class="fas fa-coins"></i></span>
                </div>
                <p id="sim-patrimonio" class="num mt-4 text-[1.7rem] sm:text-3xl font-semibold tracking-tight text-slate-900">—</p>
                <p id="sim-patrimonio-conta" class="mt-2 text-sm text-slate-400">Quantidade × valor de cada imóvel</p>
            </div>
            <div class="kss-split-line" aria-hidden="true"></div>
            <div class="kss-split-side">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Ticket médio de locação</p>
                    <span class="kss-ico bg-lime-50 text-lime-800"><i class="fas fa-ticket"></i></span>
                </div>
                <p id="sim-ticket" class="num mt-4 text-[1.7rem] sm:text-3xl font-semibold tracking-tight text-slate-900">—</p>
                <p id="sim-ticket-conta" class="mt-2 text-sm text-slate-500 leading-relaxed">Tabela de prêmio KSS, entre R$ 800 e R$ 10.000</p>
            </div>
        </article>

        <article class="kss-card" style="--accent:#7c9e30">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Carteira protegida</p>
                    <p class="mt-1 text-sm font-medium text-emerald-700">com seguro incêndio</p>
                </div>
                <div id="sim-anel" class="kss-ring" style="--pct:0%">
                    <span id="sim-pct-protecao">—</span>
                </div>
            </div>
            <p id="sim-protegidos-txt" class="mt-auto pt-3 text-sm text-slate-500">Perto de 95%, calculado sozinho</p>
            <div class="mt-2 h-1.5 rounded-full bg-emerald-50 overflow-hidden">
                <div id="sim-protecao-bar" class="h-full rounded-full bg-emerald-500" style="width:0%"></div>
            </div>
        </article>
    </div>

    <div class="kss-panel">
        <div class="kss-head">
            <div>
                <div class="kss-kicker"><span class="kss-title">Fatura e comissão</span></div>
                <p class="kss-sub">Potencial sai da tabela de prêmio KSS. O repasse atual desconta o IOF; a proposta reajusta a fatura quando a comissão passa de 30%.</p>
            </div>
        </div>
        <div class="p-4 sm:p-6 space-y-4">
            <div class="kss-fatura grid grid-cols-1 sm:grid-cols-3 gap-3">
                <article class="kss-card" style="--accent:#5e6774; background:var(--kss-canvas); min-height:132px;">
                    <span class="kss-ico bg-slate-200 text-slate-600"><i class="fas fa-file-invoice-dollar"></i></span>
                    <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-slate-500">Valor potencial da fatura</p>
                    <p id="sim-potencial" class="num mt-1 text-3xl font-semibold text-slate-900">—</p>
                    <p class="mt-1 text-[11px] text-slate-400">Repasse potencial <strong id="sim-repasse-potencial" class="font-semibold text-slate-700">—</strong></p>
                    <p class="mt-0.5 text-[11px] text-slate-400">Comissão KSS <strong id="sim-pct-potencial" class="font-semibold text-slate-900">—</strong></p>
                </article>
                <article class="kss-card" style="--accent:#7c9e30; background:var(--kss-soft); min-height:132px;">
                    <span class="kss-ico bg-blue-100 text-blue-600"><i class="fas fa-receipt"></i></span>
                    <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-slate-500">Valor atual da fatura</p>
                    <p id="sim-fatura" class="num mt-1 text-3xl font-semibold text-slate-900">—</p>
                    <p class="mt-1 text-[11px] text-slate-400">Soma do que cada imobiliária informou</p>
                </article>
                <article class="kss-card" style="--accent:#58701f; background:var(--kss-soft); min-height:132px;">
                    <span class="kss-ico bg-emerald-100 text-emerald-600"><i class="fas fa-dollar-sign"></i></span>
                    <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-slate-500">Repasse atual</p>
                    <p id="sim-repasse" class="num mt-1 text-3xl font-semibold text-slate-900">—</p>
                    <p id="sim-repasse-conta" class="mt-1 text-[11px] text-slate-400">Sobre o líquido, descontando 7% de IOF</p>
                    <p class="mt-0.5 text-[11px] text-slate-400">Repasse atual <strong id="sim-pct-repasse" class="font-semibold text-slate-900">—</strong></p>
                </article>
            </div>
            <div class="kss-fatura grid grid-cols-1 sm:grid-cols-3 gap-3">
                <article class="kss-card" style="--accent:#0a0e16; background:var(--kss-canvas); min-height:120px;">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Fatura reajustada KSS</p>
                    <p id="sim-fatura-kss" class="num mt-1 text-3xl font-semibold text-slate-900">—</p>
                    <p class="mt-1 text-[11px] text-slate-400">Sobe quando a comissão passa de 30%</p>
                </article>
                <article class="kss-card" style="--accent:#7c9e30; background:var(--kss-soft); min-height:120px;">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Repasse KSS</p>
                    <p id="sim-repasse-kss" class="num mt-1 text-3xl font-semibold text-slate-900">—</p>
                    <p class="mt-1 text-[11px] text-slate-400">Fatura reajustada × comissão KSS</p>
                </article>
                <article class="kss-card" style="--accent:#58701f; background:var(--kss-soft); min-height:120px;">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Ganho mensal</p>
                    <p id="sim-ganho" class="num mt-1 text-3xl font-semibold text-slate-900">—</p>
                    <p class="mt-1 text-[11px] text-slate-400">Repasse KSS menos o repasse atual</p>
                </article>
            </div>
            <div id="sim-comissoes" class="hidden rounded-xl border border-slate-100 bg-slate-50/80 px-4 py-3">
                <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-slate-400">Comissão por imobiliária</p>
                <div id="sim-comissoes-lista" class="mt-2 grid gap-x-4 gap-y-1 sm:grid-cols-2 text-[12px] text-slate-600"></div>
            </div>
        </div>
    </div>

    <div class="kss-panel">
        <details class="kss-drop">
        <summary class="kss-head">
            <div>
                <div class="kss-kicker"><span class="kss-title">Tabela de valores mensal KSS</span></div>
                <p id="sim-tabelas-sub" class="kss-sub">Tabela original com todas as coberturas e a coluna de prêmio reajustado, calculada conforme a comissão KSS.</p>
            </div>
        </summary>
        <div class="p-4 sm:p-6">
            <div id="sim-tabelas" class="kss-tabelas"></div>
            <div class="kss-tabelas kss-tabelas-manut">
                <h3>Manutenções exclusivas KSS</h3>
                <div class="kss-tabela-scroll">
                    <table>
                        <thead>
                            <tr><th>Serviço</th><th>Situação de acionamento</th><th>Limite</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>Chaveiro</td><td>Perda, quebra, emperramento de chaves e arrombamento em portas externas</td><td>R$ 250 por evento; 2 intervenções em 12 meses</td></tr>
                            <tr><td>Encanador</td><td>Vazamentos em tubulações aparentes, torneiras, sifões, chuveiros e registros</td><td>R$ 150 por evento; 2 em 12 meses</td></tr>
                            <tr><td>Desentupimento</td><td>Pias, sifões, ralos, vasos, esgoto e caixas de gordura</td><td>R$ 200 por evento; 2 em 12 meses</td></tr>
                            <tr><td>Eletricista</td><td>Tomadas, chuveiros, disjuntores e torneiras elétricas</td><td>R$ 150 por evento; 2 em 12 meses</td></tr>
                            <tr><td>Vidraceiro</td><td>Ruptura de vidros e cristais externos</td><td>R$ 150 por evento; 2 em 12 meses</td></tr>
                            <tr><td>Telhados</td><td>Lona provisória e substituição de até 20 telhas de cerâmica</td><td>R$ 250 por evento; 2 em 12 meses</td></tr>
                            <tr><td>Manutenção e prevenção</td><td>Limpeza de caixas, calhas, ralos e sifões; instalação e substituição de ventilador, ar-condicionado, antenas, lâmpadas e luminárias; tomadas, caçamba e rejuntamento</td><td>1 intervenção de até R$ 300; escolha de até 3 serviços no mesmo dia</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        </details>
    </div>

    <div class="kss-panel">
        <div class="kss-head">
            <div>
                <div class="kss-kicker"><span class="kss-title">Seguro incêndio</span></div>
                <p class="kss-sub">Distribuição automática. KSS, provisório, convencional KSS e particular formam a carteira protegida. A isenção fica de fora.</p>
            </div>
        </div>
        <div class="p-4 sm:p-6">
            <div class="kss-seguro-layout">
            <div class="kss-seguro">
                <article class="kss-card kss-seg-hi" style="--accent:#7c9e30; background:#f3f6ea;">
                    <div class="flex items-center justify-between"><span class="kss-ico bg-lime-100 text-lime-800"><i class="fas fa-shield-halved"></i></span><span id="sim-kss-pct" class="text-xs font-bold text-lime-800">—</span></div>
                    <p class="mt-3 text-[11px] font-bold uppercase tracking-wide text-slate-500">Seguro KSS</p>
                    <p id="sim-kss" class="num mt-1 text-3xl font-semibold text-slate-900">—</p>
                    <div class="mt-auto pt-3 h-1.5 rounded-full bg-white/80 overflow-hidden"><div id="sim-kss-bar" class="h-full rounded-full" style="width:0%;background:#7c9e30"></div></div>
                </article>
                <article class="kss-card kss-seg-hi" style="--accent:#8a5a12; background:#f8f3e8;">
                    <div class="flex items-center justify-between"><span class="kss-ico bg-amber-100 text-amber-700"><i class="fas fa-clock"></i></span><span id="sim-prov-pct" class="text-xs font-bold text-amber-800">—</span></div>
                    <p class="mt-3 text-[11px] font-bold uppercase tracking-wide text-slate-500">Provisório KSS</p>
                    <p id="sim-prov" class="num mt-1 text-3xl font-semibold text-slate-900">—</p>
                    <div class="mt-auto pt-3 h-1.5 rounded-full bg-white/80 overflow-hidden"><div id="sim-prov-bar" class="h-full rounded-full" style="width:0%;background:#8a5a12"></div></div>
                </article>
                <article class="kss-card kss-seg-lo" style="--accent:#5e6774;">
                    <div class="flex items-center justify-between"><span class="kss-ico bg-slate-100 text-slate-600"><i class="fas fa-file-contract"></i></span><span id="sim-conv-pct" class="text-xs font-bold text-slate-600">—</span></div>
                    <p class="mt-3 text-[11px] font-bold uppercase tracking-wide text-slate-500">Convencional KSS</p>
                    <p id="sim-conv" class="num mt-1 text-2xl font-semibold text-slate-900">—</p>
                </article>
                <article class="kss-card kss-seg-lo" style="--accent:#334155;">
                    <div class="flex items-center justify-between"><span class="kss-ico bg-blue-50 text-blue-700"><i class="fas fa-house"></i></span><span id="sim-part-pct" class="text-xs font-bold text-slate-600">—</span></div>
                    <p class="mt-3 text-[11px] font-bold uppercase tracking-wide text-slate-500">Particular</p>
                    <p id="sim-part" class="num mt-1 text-2xl font-semibold text-slate-900">—</p>
                </article>
                <article class="kss-card kss-seg-lo" style="--accent:#8e2f2f;">
                    <div class="flex items-center justify-between"><span class="kss-ico bg-rose-50 text-rose-700"><i class="fas fa-ban"></i></span><span id="sim-isen-pct" class="text-xs font-bold text-rose-700">—</span></div>
                    <p class="mt-3 text-[11px] font-bold uppercase tracking-wide text-slate-500">Isenção especial</p>
                    <p id="sim-isen" class="num mt-1 text-2xl font-semibold text-slate-900">—</p>
                </article>
            </div>
            <div class="kss-chart-well">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-400 mb-1">Distribuição</p>
                <div class="relative flex-1" style="min-height:200px;">
                    <canvas id="sim-chart-seguro"></canvas>
                </div>
                <div class="kss-legend">
                    <div class="kss-legend-row"><i class="kss-legend-dot" style="background:#7c9e30"></i><span class="flex-1 truncate">Seguro KSS</span><strong id="sim-leg-kss" class="num text-slate-800">—</strong></div>
                    <div class="kss-legend-row"><i class="kss-legend-dot" style="background:#8a5a12"></i><span class="flex-1 truncate">Provisório KSS</span><strong id="sim-leg-prov" class="num text-slate-800">—</strong></div>
                    <div class="kss-legend-row"><i class="kss-legend-dot" style="background:#5e6774"></i><span class="flex-1 truncate">Convencional KSS</span><strong id="sim-leg-conv" class="num text-slate-800">—</strong></div>
                    <div class="kss-legend-row"><i class="kss-legend-dot" style="background:#0a0e16"></i><span class="flex-1 truncate">Particular</span><strong id="sim-leg-part" class="num text-slate-800">—</strong></div>
                    <div class="kss-legend-row"><i class="kss-legend-dot" style="background:#8e2f2f"></i><span class="flex-1 truncate">Isenção especial</span><strong id="sim-leg-isen" class="num text-slate-800">—</strong></div>
                </div>
            </div>
            </div>
        </div>
    </div>

    <div class="kss-panel">
        <div class="kss-head">
            <div>
                <div class="kss-kicker"><span class="kss-title">Sem aceitação</span></div>
                <p class="kss-sub">O que ficou de fora da proteção, repartido por tipo e por notificação.</p>
            </div>
        </div>
        <div class="p-4 sm:p-6">
            <div class="mb-4 flex items-end justify-between gap-3">
                <p class="text-sm text-slate-500">Total sem aceitação</p>
                <p id="sim-sem-total" class="num text-3xl font-semibold text-slate-900">—</p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <div>
                    <p class="mb-2 text-[11px] font-bold uppercase tracking-[0.14em] text-slate-400">Por tipo</p>
                    <div class="grid grid-cols-2 gap-3">
                        <article class="kss-card" style="--accent:#64748b; min-height:108px;"><p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Residencial</p><p id="sim-sem-res" class="num mt-2 text-2xl font-semibold text-slate-900">—</p></article>
                        <article class="kss-card" style="--accent:#334155; min-height:108px;"><p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Comercial</p><p id="sim-sem-com" class="num mt-2 text-2xl font-semibold text-slate-900">—</p></article>
                    </div>
                </div>
                <div>
                    <p class="mb-2 text-[11px] font-bold uppercase tracking-[0.14em] text-slate-400">Por notificação</p>
                    <div class="grid grid-cols-2 gap-3">
                        <article class="kss-card" style="--accent:#ea580c; min-height:108px;"><p class="text-[11px] font-bold uppercase tracking-wide text-orange-600">Com notificação</p><p id="sim-sem-notif" class="num mt-2 text-2xl font-semibold text-orange-800">—</p></article>
                        <article class="kss-card" style="--accent:#8e2f2f; min-height:108px;"><p class="text-[11px] font-bold uppercase tracking-wide text-rose-700">Sem notificação</p><p id="sim-sem-pend" class="num mt-2 text-2xl font-semibold text-rose-800">—</p></article>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="kss-panel">
        <div class="kss-head">
            <div>
                <div class="kss-kicker"><span class="kss-title">Assist 360 · manutenções</span></div>
                <p class="kss-sub">Estimativa em cima do Seguro KSS e do provisório. Mão de obra a R$ 200 por manutenção.</p>
            </div>
        </div>
        <div class="p-4 sm:p-6">
            <div class="kss-assist">
                <article class="kss-card" style="--accent:#8a5a12; min-height:0;">
                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-orange-700">Agendado</p>
                    <p id="sim-ag" class="num mt-3 text-3xl font-semibold text-slate-900">—</p>
                    <p id="sim-ag-pct" class="mt-1 text-xs text-slate-400">do total</p>
                </article>
                <article class="kss-card" style="--accent:#7c9e30; min-height:0;">
                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-emerald-700">Concluído</p>
                    <p id="sim-ok" class="num mt-3 text-3xl font-semibold text-slate-900">—</p>
                    <p id="sim-ok-pct" class="mt-1 text-xs text-slate-400">do total</p>
                </article>
                <article class="kss-card" style="--accent:#0a0e16; min-height:0;">
                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-slate-500">Valor M.O. KSS</p>
                    <p id="sim-mo" class="num mt-3 text-2xl font-semibold text-slate-900">—</p>
                    <p id="sim-mo-conta" class="mt-1 text-xs text-slate-400">(agendado + concluído) × R$ 200,00</p>
                </article>
                <div class="kss-assist-chart">
                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-slate-500">Status</p>
                    <div class="kss-assist-canvas">
                        <canvas id="sim-chart-assist"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="kss-panel">
        <div class="kss-head">
            <div>
                <div class="kss-kicker"><span class="kss-title">Garantias</span></div>
                <p class="kss-sub">Funil, ranking e garantidoras calculados sozinhos. Aprovação e conversão ficam altas, e o total das garantidoras cabe na carteira.</p>
            </div>
        </div>
        <div class="kss-funil p-4 sm:p-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <article class="kss-card" style="--accent:#7c9e30; min-height:0;">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Cotações gerais</p>
                <p id="sim-fun-cot" class="num mt-3 text-3xl font-semibold text-slate-900">—</p>
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Quantidade</p>
                <div class="mt-3 space-y-1.5 text-xs text-slate-400">
                    <div class="flex items-center justify-between gap-2"><span>Valor da parcela</span><strong id="sim-fun-cot-val" class="text-sm text-slate-800">—</strong></div>
                    <div class="flex items-center justify-between gap-2"><span>% qtd.</span><span id="sim-fun-cot-pq" class="rounded-full bg-slate-50 px-2 py-0.5 text-xs font-bold text-slate-700">—</span></div>
                    <div class="flex items-center justify-between gap-2"><span>% valor</span><span id="sim-fun-cot-pv" class="rounded-full px-2 py-0.5 text-xs font-bold" style="background:#7c9e3014;color:#7c9e30">—</span></div>
                </div>
            </article>
            <article class="kss-card" style="--accent:#58701f; min-height:0;">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Pré-aprovados</p>
                <p id="sim-fun-pre" class="num mt-3 text-3xl font-semibold text-slate-900">—</p>
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Quantidade</p>
                <div class="mt-3 space-y-1.5 text-xs text-slate-400">
                    <div class="flex items-center justify-between gap-2"><span>Valor da parcela</span><strong id="sim-fun-pre-val" class="text-sm text-slate-800">—</strong></div>
                    <div class="flex items-center justify-between gap-2"><span>% qtd.</span><span id="sim-fun-pre-pq" class="rounded-full bg-slate-50 px-2 py-0.5 text-xs font-bold text-slate-700">—</span></div>
                    <div class="flex items-center justify-between gap-2"><span>% valor</span><span id="sim-fun-pre-pv" class="rounded-full px-2 py-0.5 text-xs font-bold" style="background:#58701f14;color:#58701f">—</span></div>
                </div>
            </article>
            <article class="kss-card" style="--accent:#8e2f2f; min-height:0;">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Recusados</p>
                <p id="sim-fun-rec" class="num mt-3 text-3xl font-semibold text-slate-900">—</p>
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Quantidade</p>
                <div class="mt-3 space-y-1.5 text-xs text-slate-400">
                    <div class="flex items-center justify-between gap-2"><span>Valor da parcela</span><strong id="sim-fun-rec-val" class="text-sm text-slate-800">—</strong></div>
                    <div class="flex items-center justify-between gap-2"><span>% qtd.</span><span id="sim-fun-rec-pq" class="rounded-full bg-slate-50 px-2 py-0.5 text-xs font-bold text-slate-700">—</span></div>
                    <div class="flex items-center justify-between gap-2"><span>% valor</span><span id="sim-fun-rec-pv" class="rounded-full px-2 py-0.5 text-xs font-bold" style="background:#8e2f2f14;color:#8e2f2f">—</span></div>
                </div>
            </article>
            <article class="kss-card" style="--accent:#0a0e16; min-height:0;">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Apólices emitidas</p>
                <p id="sim-fun-apo" class="num mt-3 text-3xl font-semibold text-slate-900">—</p>
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Quantidade</p>
                <div class="mt-3 space-y-1.5 text-xs text-slate-400">
                    <div class="flex items-center justify-between gap-2"><span>Valor da parcela</span><strong id="sim-fun-apo-val" class="text-sm text-slate-800">—</strong></div>
                    <div class="flex items-center justify-between gap-2"><span>% qtd.</span><span id="sim-fun-apo-pq" class="rounded-full bg-slate-50 px-2 py-0.5 text-xs font-bold text-slate-700">—</span></div>
                    <div class="flex items-center justify-between gap-2"><span>% valor</span><span id="sim-fun-apo-pv" class="rounded-full px-2 py-0.5 text-xs font-bold" style="background:#0a0e1614;color:#0a0e16">—</span></div>
                </div>
            </article>
            <article class="kss-card" style="--accent:#8a5a12; min-height:0;">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Títulos CAP</p>
                <p id="sim-fun-tit" class="num mt-3 text-3xl font-semibold text-slate-900">—</p>
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Quantidade</p>
                <div class="mt-3 space-y-1.5 text-xs text-slate-400">
                    <div class="flex items-center justify-between gap-2"><span>Valor dos títulos</span><strong id="sim-fun-tit-val" class="text-sm text-slate-800">—</strong></div>
                </div>
            </article>
        </div>
        <p class="px-4 pb-4 sm:px-6 text-sm text-slate-500">Conversão (apólices ÷ pré-aprovados): <strong id="sim-fun-conv" class="text-slate-800">—</strong></p>
        <div class="px-4 pb-6 sm:px-6">
            <div class="overflow-hidden rounded-2xl border border-slate-100">
                <div class="px-5 py-4 border-b border-slate-100">
                    <h4 class="text-sm font-semibold text-slate-900">Ranking de consultores</h4>
                    <p class="mt-0.5 text-xs text-slate-500">Conversão = apólices ÷ pré-aprovados.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-slate-400 uppercase text-[11px] tracking-wide">
                            <tr>
                                <th class="text-left px-5 py-3 font-semibold">#</th>
                                <th class="text-left px-5 py-3 font-semibold">Consultor</th>
                                <th class="text-left px-5 py-3 font-semibold">Cotações individuais</th>
                                <th class="text-left px-5 py-3 font-semibold">Pré-aprovados</th>
                                <th class="text-left px-5 py-3 font-semibold">Apólices</th>
                                <th class="text-left px-5 py-3 font-semibold">Conversão</th>
                            </tr>
                        </thead>
                        <tbody id="sim-rank-body" class="divide-y divide-slate-100">
                            <tr><td colspan="6" class="px-5 py-8 text-center text-slate-400">Adicione uma imobiliária para ver o ranking.</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="kss-gar-layout px-4 pb-6 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-5">
            <div class="lg:col-span-8 kss-chart-well" style="min-height:300px;">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-400 mb-2">Garantias onerosas por garantidora</p>
                <div class="relative flex-1" style="min-height:240px;">
                    <canvas id="sim-chart-garantias"></canvas>
                </div>
                <div class="mt-3 grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs text-slate-500">
                    <p>Porto <strong id="sim-gar-porto" class="block text-sm text-slate-800">—</strong></p>
                    <p>Pottencial <strong id="sim-gar-pottencial" class="block text-sm text-slate-800">—</strong></p>
                    <p>TOO <strong id="sim-gar-too" class="block text-sm text-slate-800">—</strong></p>
                    <p>Credaluga <strong id="sim-gar-credaluga" class="block text-sm text-slate-800">—</strong></p>
                    <p>Capitalização <strong id="sim-gar-cap" class="block text-sm text-slate-800">—</strong></p>
                </div>
            </div>
            <article class="lg:col-span-4 kss-card dark" style="--accent:#7c9e30; min-height:280px;">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Total</p>
                <p id="sim-gar-total" class="num mt-3 text-5xl font-semibold">—</p>
                <p class="mt-2 text-sm text-slate-400">imóveis com garantia onerosa</p>
                <div class="mt-auto pt-6 border-t border-white/10">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Da carteira</p>
                    <p id="sim-gar-pct" class="num mt-1 text-4xl font-semibold text-sky-300">—</p>
                </div>
            </article>
        </div>
    </div>

    <div id="sim-lista-wrap" class="hidden kss-panel">
        <div class="kss-head">
            <div>
                <div class="kss-kicker"><span class="kss-title">Imobiliárias desta simulação</span></div>
                <p id="sim-lista-sub" class="kss-sub"></p>
            </div>
        </div>
        <div id="sim-lista" class="divide-y divide-slate-100"></div>
    </div>

    <div id="sim-cashback" class="hidden" aria-hidden="true">
        <?php require __DIR__ . '/../../dashboard/partials/cashback-conteudo.php'; ?>
    </div>
</section>

<div id="sim-modal" class="kss-sim-modal fixed inset-0 z-[80] hidden" role="dialog" aria-modal="true" aria-labelledby="sim-modal-titulo">
    <div class="absolute inset-0 bg-black/50" data-fechar-modal></div>
    <div class="relative flex min-h-full items-end sm:items-center justify-center p-0 sm:p-4">
        <form id="sim-form" class="w-full sm:max-w-lg max-h-[92vh] overflow-y-auto rounded-t-2xl sm:rounded-2xl bg-white border border-slate-200 shadow-xl">
            <div class="sticky top-0 z-10 flex items-center justify-between gap-3 border-b border-slate-100 bg-white px-5 py-4">
                <h3 id="sim-modal-titulo" class="text-lg font-semibold text-slate-900">Nova imobiliária</h3>
                <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100" data-fechar-modal aria-label="Fechar">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="space-y-4 px-5 py-4">
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Nome
                    <input name="nome" required maxlength="120" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-medium normal-case tracking-normal text-slate-800" placeholder="Imobiliária">
                </label>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Qtd imóveis
                    <input name="qtd" required inputmode="numeric" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-medium normal-case tracking-normal text-slate-800" placeholder="0">
                </label>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Valor do imóvel administrado
                    <input name="valor_imovel" required inputmode="decimal" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-medium normal-case tracking-normal text-slate-800" placeholder="500.000,00">
                    <span class="mt-1 block text-[11px] font-medium normal-case tracking-normal text-slate-400">Entra na conta: quantidade × este valor.</span>
                </label>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Ticket médio de locação
                    <input name="ticket" required inputmode="decimal" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-medium normal-case tracking-normal text-slate-800" placeholder="2.000,00">
                    <span class="mt-1 block text-[11px] font-medium normal-case tracking-normal text-slate-400">Entre R$ 800 e R$ 10.000. O potencial usa a tabela de prêmio KSS.</span>
                </label>

                <div class="border-t border-slate-100 pt-4">
                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#7c9e30]">Fatura e comissão</p>
                </div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Valor atual da fatura
                    <input name="fatura_atual" required inputmode="decimal" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-medium normal-case tracking-normal text-slate-800" placeholder="0,00">
                </label>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Repasse atual (%)
                    <input name="pct_repasse" required inputmode="decimal" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-medium normal-case tracking-normal text-slate-800" placeholder="55,00">
                </label>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Base do repasse atual
                    <select name="base_repasse" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-medium normal-case tracking-normal text-slate-800">
                        <option value="liquido" selected>Sobre o líquido (descontar 7% de IOF)</option>
                        <option value="bruto">Sobre o bruto</option>
                    </select>
                </label>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Comissão KSS (%)
                    <select name="pct_potencial" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-medium normal-case tracking-normal text-slate-800">
                        <option>25</option>
                        <option>30</option>
                        <option>35</option>
                        <option selected>40</option>
                        <option>45</option>
                        <option>50</option>
                    </select>
                    <span class="mt-1 block text-[11px] font-medium normal-case tracking-normal text-slate-400">Acima de 30% a fatura é reajustada e o prêmio da tabela também.</span>
                </label>
                <div id="sim-preview" class="rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-600 leading-relaxed"></div>
            </div>
            <div class="sticky bottom-0 flex flex-col-reverse sm:flex-row sm:justify-end gap-2 border-t border-slate-100 bg-white px-5 py-4">
                <button type="button" class="w-full sm:w-auto rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600" data-fechar-modal>Cancelar</button>
                <button type="submit" class="w-full sm:w-auto rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Adicionar</button>
            </div>
        </form>
    </div>
</div>

<div id="pdf-modal" class="kss-sim-modal fixed inset-0 z-[80] hidden" role="dialog" aria-modal="true" aria-labelledby="pdf-modal-titulo">
    <div class="absolute inset-0 bg-black/50" data-fechar-pdf></div>
    <div class="relative flex min-h-full items-end sm:items-center justify-center p-0 sm:p-4">
        <div class="w-full sm:max-w-md rounded-t-2xl sm:rounded-2xl bg-white border border-slate-200 shadow-xl">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                <h3 id="pdf-modal-titulo" class="text-lg font-semibold text-slate-900">Baixar PDF</h3>
                <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100" data-fechar-pdf aria-label="Fechar">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="space-y-3 px-5 py-4">
                <p class="text-sm text-slate-500">Escolha o que entra no arquivo.</p>
                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 px-4 py-3 has-[:checked]:border-[#7c9e30] has-[:checked]:bg-[#f4f8ea]">
                    <input type="radio" name="pdf-conteudo" value="simulacao" checked class="mt-1 accent-[#7c9e30]">
                    <span>
                        <span class="block text-sm font-semibold text-slate-800">Só simulação</span>
                        <span class="block text-xs font-medium normal-case tracking-normal text-slate-500">A carteira, os gráficos e as garantidoras.</span>
                    </span>
                </label>
                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 px-4 py-3 has-[:checked]:border-[#7c9e30] has-[:checked]:bg-[#f4f8ea]">
                    <input type="radio" name="pdf-conteudo" value="completo" class="mt-1 accent-[#7c9e30]">
                    <span>
                        <span class="block text-sm font-semibold text-slate-800">Simulação e cashback</span>
                        <span class="block text-xs font-medium normal-case tracking-normal text-slate-500">Inclui a área de cashback e benefícios KSS.</span>
                    </span>
                </label>
            </div>
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 border-t border-slate-100 px-5 py-4">
                <button type="button" class="w-full sm:w-auto rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600" data-fechar-pdf>Cancelar</button>
                <button type="button" id="confirmar-pdf" class="w-full sm:w-auto rounded-xl bg-[#7c9e30] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#6d8b28]">Baixar</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.2/dist/jspdf.umd.min.js"></script>
<script>
(function () {
    var KEY = 'kss-simulacao-carteira';
    var itens = [];
    var modal = document.getElementById('sim-modal');
    var form = document.getElementById('sim-form');
    var preview = document.getElementById('sim-preview');

    function money(valor) {
        var texto = String(valor || '').trim().replace(/R\$\s?/g, '').replace(/\s/g, '');
        if (texto.indexOf(',') >= 0) texto = texto.replace(/\./g, '').replace(',', '.');
        var n = parseFloat(texto);
        return isFinite(n) ? n : 0;
    }
    function pct(valor) {
        return Math.min(100, Math.max(0, money(valor)));
    }
    function fmtMoney(n) {
        return (Number(n) || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    }
    function fmtDollar(n) {
        return '$ ' + (Number(n) || 0).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    function fmtInt(n) {
        return Math.round(Number(n) || 0).toLocaleString('pt-BR');
    }
    function fmtPct(n) {
        return (Number(n) || 0).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%';
    }
    var SEGURO_ROTULOS = ['Seguro KSS', 'Provisório KSS', 'Convencional KSS', 'Particular', 'Isenção especial'];
    var SEGURO_CORES = ['#7c9e30', '#8a5a12', '#5e6774', '#0a0e16', '#8e2f2f'];
    var ASSIST_ROTULOS = ['Agendado', 'Concluído'];
    var ASSIST_CORES = ['#8a5a12', '#7c9e30'];
    var centerText = {
        id: 'centerText',
        afterDraw: function (chart, _args, opts) {
            var ctx = chart.ctx;
            var area = chart.chartArea;
            if (!area || !opts || !opts.value) return;
            var x = (area.left + area.right) / 2;
            var y = (area.top + area.bottom) / 2;
            ctx.save();
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillStyle = '#0a0e16';
            ctx.font = '700 ' + (opts.size || 22) + 'px Manrope, ui-sans-serif, system-ui, sans-serif';
            ctx.fillText(opts.value, x, y - 7);
            ctx.fillStyle = '#94a3b8';
            ctx.font = '600 ' + (opts.labelSize || 11) + 'px Manrope, ui-sans-serif, system-ui, sans-serif';
            ctx.fillText(opts.label || '', x, y + 11);
            ctx.restore();
        }
    };
    function opcoesRosca(corte, tamanho) {
        return {
            responsive: true,
            maintainAspectRatio: false,
            cutout: corte,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function (ctx) {
                            if (ctx.label === 'Sem dados') return ' Sem dados';
                            return ' ' + ctx.label + ': ' + fmtInt(ctx.parsed);
                        }
                    }
                },
                centerText: { value: '—', label: '', size: tamanho || 22, labelSize: tamanho ? 10 : 11 }
            },
            animation: { duration: 500 }
        };
    }
    function criarRosca(id, corte, tamanho, borda) {
        var el = document.getElementById(id);
        if (!el || typeof Chart === 'undefined') return null;
        return new Chart(el, {
            type: 'doughnut',
            data: {
                labels: ['Sem dados'],
                datasets: [{
                    data: [1],
                    backgroundColor: ['#e7e5e0'],
                    borderWidth: borda,
                    borderColor: '#fff',
                    hoverOffset: 6,
                    borderRadius: 8
                }]
            },
            options: opcoesRosca(corte, tamanho),
            plugins: [centerText]
        });
    }
    function pintarRosca(chart, rotulos, cores, valores, centro, rotuloCentro, tamanho) {
        if (!chart) return;
        var soma = valores.reduce(function (acc, n) { return acc + n; }, 0);
        var semDados = soma <= 0;
        chart.data.labels = semDados ? ['Sem dados'] : rotulos;
        chart.data.datasets[0].data = semDados ? [1] : valores;
        chart.data.datasets[0].backgroundColor = semDados ? ['#e7e5e0'] : cores;
        chart.options.plugins.centerText.value = semDados ? '—' : fmtInt(centro);
        chart.options.plugins.centerText.label = semDados ? '' : rotuloCentro;
        chart.options.plugins.centerText.size = tamanho || 22;
        chart.update();
    }
    if (typeof Chart !== 'undefined') {
        Chart.defaults.font.family = 'Manrope, Segoe UI, sans-serif';
        Chart.defaults.color = '#5e6774';
        Chart.defaults.plugins.tooltip.backgroundColor = '#0a0e16';
        Chart.defaults.plugins.tooltip.titleColor = '#fff';
        Chart.defaults.plugins.tooltip.bodyColor = '#e2e8f0';
        Chart.defaults.plugins.tooltip.padding = 12;
        Chart.defaults.plugins.tooltip.cornerRadius = 10;
        Chart.defaults.plugins.tooltip.displayColors = true;
        Chart.defaults.plugins.legend.display = false;
    }
    var chartSeguro = criarRosca('sim-chart-seguro', '72%', 22, 4);
    var chartAssist = criarRosca('sim-chart-assist', '68%', 18, 3);
    var GAR_ROTULOS = ['Porto', 'Pottencial', 'TOO', 'Credaluga', 'Capitalização'];
    var GAR_CORES = ['#0a0e16', '#7c9e30', '#8a5a12', '#5e6774', '#58701f'];
    var barValueLabels = {
        id: 'barValueLabels',
        afterDatasetsDraw: function (chart) {
            var ctx = chart.ctx;
            var meta = chart.getDatasetMeta(0);
            ctx.save();
            ctx.font = '600 12px Manrope, ui-sans-serif, system-ui, sans-serif';
            ctx.fillStyle = '#0a0e16';
            ctx.textBaseline = 'middle';
            meta.data.forEach(function (bar, i) {
                ctx.fillText(fmtInt(chart.data.datasets[0].data[i]), bar.x + 8, bar.y);
            });
            ctx.restore();
        }
    };
    var chartGarantias = (function () {
        var el = document.getElementById('sim-chart-garantias');
        if (!el || typeof Chart === 'undefined') return null;
        return new Chart(el, {
            type: 'bar',
            data: {
                labels: GAR_ROTULOS,
                datasets: [{
                    data: [0, 0, 0, 0, 0],
                    backgroundColor: GAR_CORES,
                    borderRadius: 10,
                    borderSkipped: false,
                    barThickness: 18
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: { right: 48 } },
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: function (ctx) { return ' ' + fmtInt(ctx.parsed.x); } } }
                },
                scales: {
                    x: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { display: false }, border: { display: false } },
                    y: { grid: { display: false }, ticks: { color: '#334155', font: { weight: '600', size: 12 } }, border: { display: false } }
                },
                animation: { duration: 500 }
            },
            plugins: [barValueLabels]
        });
    })();
    function aleatorio(semente) {
        var h = 2166136261;
        var texto = String(semente || '');
        for (var i = 0; i < texto.length; i++) {
            h ^= texto.charCodeAt(i);
            h = Math.imul(h, 16777619);
        }
        return function () {
            h = Math.imul(h, 1664525) + 1013904223;
            return ((h >>> 0) % 10000) / 10000;
        };
    }
    function partir(total, pesos) {
        var soma = 0;
        pesos.forEach(function (peso) { soma += peso; });
        if (soma <= 0 || total <= 0) return pesos.map(function () { return 0; });
        var valores = pesos.map(function (peso) { return Math.floor(total * peso / soma); });
        var usado = valores.reduce(function (acc, n) { return acc + n; }, 0);
        var sobra = total - usado;
        var ordem = pesos.map(function (peso, indice) {
            return { indice: indice, fracao: (total * peso / soma) - valores[indice] };
        }).sort(function (a, b) { return b.fracao - a.fracao; });
        for (var n = 0; n < sobra; n++) valores[ordem[n % ordem.length].indice] += 1;
        return valores;
    }
    function carteiraAuto(item) {
        var qtd = Math.max(0, item.qtd || 0);
        var vazio = {
            protegidos: 0, kss: 0, prov: 0, conv: 0, part: 0, isencao: 0,
            sem: 0, res: 0, com: 0, notif: 0, pend: 0, ag: 0, ok: 0, mo: 0
        };
        if (qtd <= 0) return vazio;
        var rnd = aleatorio(item.nome + ':' + qtd);
        var minimo = Math.ceil(qtd * 0.93);
        var maximo = Math.floor(qtd * 0.97);
        var protegidos = minimo <= maximo
            ? minimo + Math.floor(rnd() * (maximo - minimo + 1))
            : Math.round(qtd * 0.95);
        var partes = partir(protegidos, [0.68, 0.14, 0.12, 0.06]);
        var fora = qtd - protegidos;
        var isencao = Math.round(fora * (0.3 + rnd() * 0.2));
        var sem = fora - isencao;
        var tipos = partir(sem, [0.78, 0.22]);
        var avisos = partir(sem, [0.6, 0.4]);
        var baseAssist = partes[0] + partes[1];
        var ag = Math.round(baseAssist * (0.012 + rnd() * 0.012));
        var ok = Math.round(baseAssist * (0.035 + rnd() * 0.02));
        return {
            protegidos: protegidos,
            kss: partes[0], prov: partes[1], conv: partes[2], part: partes[3],
            isencao: isencao, sem: sem, res: tipos[0], com: tipos[1],
            notif: avisos[0], pend: avisos[1], ag: ag, ok: ok, mo: (ag + ok) * 200
        };
    }
    var CONSULTORES = ['Marina Alves', 'Ricardo Nunes', 'Camila Rocha'];
    function garantiasAuto(item) {
        var qtd = Math.max(0, item.qtd || 0);
        var vazio = {
            porto: 0, pottencial: 0, too: 0, credaluga: 0, cap: 0,
            cot: 0, pre: 0, rec: 0, apo: 0, tit: 0,
            vCot: 0, vPre: 0, vRec: 0, vApo: 0, vTit: 0,
            ranking: []
        };
        if (qtd <= 0) return vazio;
        var rnd = aleatorio(item.nome + ':gar:' + qtd);
        var faixa = Math.ceil(qtd * 0.42);
        var teto = Math.floor(qtd * 0.58);
        var cobertura = faixa <= teto
            ? faixa + Math.floor(rnd() * (teto - faixa + 1))
            : Math.round(qtd * 0.5);
        cobertura = Math.max(0, Math.min(qtd, cobertura));
        var empresas = partir(cobertura, [0.32, 0.24, 0.18, 0.16, 0.10]);
        var cot = Math.max(6, Math.round(qtd * (0.06 + rnd() * 0.04)));
        var pre = Math.round(cot * (0.74 + rnd() * 0.08));
        pre = Math.max(1, Math.min(cot - 1, pre));
        var rec = cot - pre;
        var apo = Math.round(pre * (0.78 + rnd() * 0.10));
        apo = Math.max(1, Math.min(pre, apo));
        var tit = Math.round(cot * (0.16 + rnd() * 0.08));
        tit = Math.max(1, Math.min(cot, tit));
        var parcela = 180 + Math.round(rnd() * 120);
        var pesos = [0.42, 0.34, 0.24];
        var cotLinha = partir(cot, pesos);
        var preLinha = partir(pre, pesos);
        var apoLinha = partir(apo, pesos);
        var ranking = CONSULTORES.map(function (nome, i) {
            var preItem = preLinha[i];
            var apoItem = Math.min(apoLinha[i], preItem);
            return { nome: nome, ind: cotLinha[i], pre: preItem, apo: apoItem };
        });
        var somaApo = ranking.reduce(function (acc, linha) { return acc + linha.apo; }, 0);
        var falta = apo - somaApo;
        for (var i = 0; falta > 0 && i < ranking.length; i++) {
            var espaco = ranking[i].pre - ranking[i].apo;
            var ganho = Math.min(espaco, falta);
            ranking[i].apo += ganho;
            falta -= ganho;
        }
        return {
            porto: empresas[0], pottencial: empresas[1], too: empresas[2], credaluga: empresas[3], cap: empresas[4],
            cot: cot, pre: pre, rec: rec, apo: apo, tit: tit,
            vCot: cot * parcela, vPre: pre * parcela, vRec: rec * parcela, vApo: apo * parcela, vTit: tit * Math.round(parcela * 1.15),
            ranking: ranking
        };
    }
    function conta(item) {
        var comissao = Number(item.pctPotencial) || 0;
        var fator = comissao <= 30 ? 1 : (0.372 / (0.372 - (comissao - 30) * 0.005));
        var fatura = item.faturaAtual;
        var faturaKss = Math.ceil((fatura * fator - 1e-8) * 100) / 100;
        var base = item.baseRepasse === 'bruto' ? fatura : fatura * 0.93;
        var repasseAtual = base * (Number(item.pctRepasse) || 0) / 100;
        var repasseKss = faturaKss * comissao / 100;
        var tabela = potencialTabela(item.qtd, item.ticket, comissao);
        return {
            patrimonio: item.qtd * item.valorImovel,
            potencial: tabela == null ? 0 : tabela,
            potencialValido: tabela != null,
            repassePotencial: tabela == null ? 0 : tabela * comissao / 100,
            repasse: repasseAtual,
            repasseKss: repasseKss,
            faturaKss: faturaKss,
            ganho: repasseKss - repasseAtual,
            base: base
        };
    }
    function premioAjustado(premio, cents, comissao) {
        if (comissao <= 30) return premio;
        var fator = 0.372 / (0.372 - (comissao - 30) * 0.005);
        return Math.ceil(premio * fator - cents / 100 - 1e-9) + cents / 100;
    }
    var TABELAS_KSS = [{"name": "Residencial: Apartamento", "cents": 96, "share": 0.45, "rows": [["1.500", "19,96", "225.000", "20.000", "6.750", "9.000", "3.000", "9.000"], ["2.000", "25,96", "300.000", "20.000", "9.000", "12.000", "3.000", "12.000"], ["2.500", "30,96", "375.000", "20.000", "11.250", "15.000", "3.000", "15.000"], ["3.000", "35,96", "450.000", "20.000", "13.500", "18.000", "3.000", "18.000"], ["4.000", "46,96", "600.000", "20.000", "18.000", "24.000", "3.000", "24.000"], ["5.000", "57,96", "750.000", "20.000", "22.500", "30.000", "3.000", "30.000"], ["6.000", "67,96", "900.000", "20.000", "27.000", "36.000", "3.000", "36.000"], ["7.000", "78,96", "1050.000", "20.000", "31.500", "42.000", "3.000", "42.000"], ["8.000", "89,96", "1.200.000", "20.000", "36.500", "48.000", "3.000", "48.000"], ["9.000", "100,96", "1.350.000", "20.000", "40.500", "54.000", "3.000", "54.000"], ["10.000", "110,96", "1.500.000", "20.000", "45.000", "60.000", "3.000", "60.000"]]}, {"name": "Residencial: Casa", "cents": 97, "share": 0.3, "rows": [["800", "22,97", "125.000", "20.000", "3.750", "4.800", "3.000", "3.750"], ["1.000", "26,97", "200.000", "20.000", "6.000", "6.000", "3.000", "6.000"], ["1.500", "36,97", "250.000", "20.000", "7.500", "9.000", "3.000", "7.500"], ["2.000", "39,97", "325.000", "20.000", "9.750", "12.000", "3.000", "9.750"], ["2.500", "47,97", "375.000", "20.000", "11.250", "15.000", "3.000", "11.250"], ["3.000", "56,97", "450.000", "20.000", "13.500", "18.000", "3.000", "13.500"], ["4.000", "73,97", "500.000", "20.000", "15.000", "24.000", "3.000", "15.000"], ["5.000", "84,97", "625.000", "20.000", "18.750", "30.000", "3.000", "18.750"], ["6.000", "100,97", "750.000", "20.000", "22.500", "36.000", "3.000", "22.500"], ["7.000", "116,97", "875.000", "20.000", "26.250", "42.000", "3.000", "26.250"], ["8.000", "132,97", "1.000.000", "20.000", "30.000", "48.000", "3.000", "30.000"], ["9.000", "148,97", "1.125.000", "20.000", "33.750", "54.000", "3.000", "33.750"], ["10.000", "164,97", "1.250.000", "20.000", "37.500", "60.000", "3.000", "37.500"], ["15.000", "170,97", "1.500.000", "20.000", "45.000", "90.000", "3.000", "45.000"], ["20.000", "185,97", "1.750.000", "20.000", "52.500", "120.000", "3.000", "52.500"]]}, {"name": "Comercial: Escritório e Consultório", "cents": 98, "share": 0.125, "rows": [["800", "22,98", "125.000", "20.000", "3.750", "4.800", "3.000", "3.750"], ["1.000", "26,98", "200.000", "20.000", "6.000", "6.000", "3.000", "6.000"], ["1.500", "36,98", "250.000", "20.000", "7.500", "9.000", "3.000", "7.500"], ["2.000", "39,98", "325.000", "20.000", "9.750", "12.000", "3.000", "9.750"], ["2.500", "47,98", "375.000", "20.000", "11.250", "15.000", "3.000", "11.250"], ["3.000", "56,98", "450.000", "20.000", "13.500", "18.000", "3.000", "13.500"], ["4.000", "73,98", "500.000", "20.000", "15.000", "24.000", "3.000", "15.000"], ["5.000", "84,98", "625.000", "20.000", "18.750", "30.000", "3.000", "18.750"], ["6.000", "100,98", "750.000", "20.000", "22.500", "36.000", "3.000", "22.500"], ["7.000", "116,98", "875.000", "20.000", "26.250", "42.000", "3.000", "26.250"], ["8.000", "132,98", "1.000.000", "20.000", "30.000", "48.000", "3.000", "30.000"], ["9.000", "148,98", "1.125.000", "20.000", "33.750", "54.000", "3.000", "33.750"], ["10.000", "164,98", "1.250.000", "20.000", "37.500", "60.000", "3.000", "37.500"], ["15.000", "170,98", "1.500.000", "20.000", "45.000", "90.000", "3.000", "45.000"], ["20.000", "185,98", "1.750.000", "20.000", "52.500", "120.000", "3.000", "52.500"]]}, {"name": "Comercial: Comércio e Serviço", "cents": 99, "share": 0.125, "rows": [["800", "50", "32,99", "125.000", "20.000", "3.750", "4.800"], ["1.000", "80", "49,99", "200.000", "20.000", "6.000", "6.000"], ["1.500", "100", "61,99", "250.000", "20.000", "7.500", "9.000"], ["2.000", "130", "79,99", "325.000", "20.000", "9.750", "12.000"], ["2.500", "150", "91,99", "375.000", "20.000", "11.250", "15.000"], ["3.000", "180", "108,99", "450.000", "20.000", "13.500", "18.000"], ["4.000", "200", "121,99", "500.000", "20.000", "15.000", "24.000"], ["5.000", "250", "151,99", "625.000", "20.000", "18.750", "30.000"], ["6.000", "300", "180,99", "750.000", "20.000", "22.500", "36.000"], ["7.000", "350", "210,99", "875.000", "20.000", "26.250", "42.000"], ["8.000", "400", "240,99", "1.000.000", "20.000", "30.000", "48.000"], ["9.000", "450", "269,99", "1.125.000", "20.000", "33.750", "54.000"], ["10.000", "500", "299,99", "1.250.000", "20.000", "37.500", "60.000"], ["15.000", "600", "363,99", "1.500.000", "20.000", "45.000", "90.000"], ["20.000", "700", "427,99", "1.750.000", "20.000", "52.500", "120.000"]]}];
    function parseTabela(valor) {
        var s = String(valor || '').replace(/[^\d,.-]/g, '');
        if (s.indexOf(',') >= 0) s = s.replace(/\./g, '').replace(',', '.');
        else if (/^\d{1,3}\.\d{3}$/.test(s)) s = s.replace('.', '');
        var n = Number(s);
        return isFinite(n) ? n : 0;
    }
    function faixaDoTicket(cat, ticket) {
        var linha = cat.rows[cat.rows.length - 1];
        for (var i = 0; i < cat.rows.length; i++) {
            if (parseTabela(cat.rows[i][0]) >= ticket) return cat.rows[i];
        }
        return linha;
    }
    function potencialTabela(qtd, ticket, comissao) {
        if (!(qtd > 0 && ticket >= 800 && ticket <= 10000)) return null;
        var total = 0;
        TABELAS_KSS.forEach(function (cat) {
            var comercio = cat.name.indexOf('Comércio') >= 0;
            var linha = faixaDoTicket(cat, ticket);
            total += qtd * cat.share * premioAjustado(parseTabela(linha[comercio ? 2 : 1]), cat.cents, comissao);
        });
        return total;
    }
    function renderTabelas() {
        var host = document.getElementById('sim-tabelas');
        if (!host) return;
        var grupos = [];
        if (!itens.length) {
            grupos.push({ comissao: 40, tickets: [] });
        } else {
            var mapa = {};
            itens.forEach(function (item) {
                var chave = String(item.pctPotencial);
                if (!mapa[chave]) mapa[chave] = { comissao: Number(item.pctPotencial) || 0, tickets: [] };
                if (item.ticket >= 800 && item.ticket <= 10000) mapa[chave].tickets.push(item.ticket);
            });
            grupos = Object.keys(mapa).map(function (chave) { return mapa[chave]; });
        }
        var colunas = ['Valor do aluguel', 'Prêmio mensal original', 'Prêmio reajustado', 'Incêndio prédio', 'Incêndio conteúdo', 'Vendaval (prédio e conteúdo)', 'Perda de aluguel', 'Danos elétricos (prédio)', 'Responsabilidade civil'];
        var colunasComercio = ['Valor do aluguel', 'Área construída m²', 'Prêmio mensal original', 'Prêmio reajustado', 'Incêndio prédio', 'Incêndio conteúdo', 'Vendaval (prédio e conteúdo)', 'Perda de aluguel'];
        function esc(valor) {
            return String(valor).replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
            });
        }
        var html = '';
        grupos.forEach(function (grupo) {
            html += '<div class="kss-tabelas-grupo">';
            if (grupos.length > 1) html += '<h3>Comissão KSS ' + esc(fmtPct(grupo.comissao)) + '</h3>';
            TABELAS_KSS.forEach(function (cat) {
                var comercio = cat.name.indexOf('Comércio') >= 0;
                var headers = comercio ? colunasComercio : colunas;
                var ix = comercio ? 2 : 1;
                var usadas = {};
                grupo.tickets.forEach(function (ticket) { usadas[faixaDoTicket(cat, ticket).join('|')] = 1; });
                html += '<h3>' + esc(cat.name) + '</h3><div class="kss-tabela-scroll"><table><thead><tr>';
                headers.forEach(function (h) { html += '<th>' + esc(h) + '</th>'; });
                html += '</tr></thead><tbody>';
                cat.rows.forEach(function (linha) {
                    var ajustado = premioAjustado(parseTabela(linha[ix]), cat.cents, grupo.comissao);
                    var celulas = linha.slice(0, ix + 1).concat([fmtMoney(ajustado)], linha.slice(ix + 1));
                    html += '<tr' + (usadas[linha.join('|')] ? ' class="ativa"' : '') + '>';
                    celulas.forEach(function (valor, i) {
                        var classe = i === ix ? 'original' : (i === ix + 1 ? 'adjusted' : '');
                        html += '<td' + (classe ? ' class="' + classe + '"' : '') + '>' + esc(valor) + '</td>';
                    });
                    html += '</tr>';
                });
                html += '</tbody></table></div>';
            });
            html += '</div>';
        });
        host.innerHTML = html;
        texto('sim-tabelas-sub', itens.length
            ? 'Tabela original com todas as coberturas. O prêmio reajustado segue a comissão KSS, e a linha marcada é a faixa do ticket.'
            : 'Tabela original com todas as coberturas. O prêmio reajustado está na comissão de 40%. A faixa do ticket fica marcada ao adicionar a imobiliária.');
    }
    function lerForm() {
        var dados = new FormData(form);
        return {
            nome: String(dados.get('nome') || '').trim(),
            qtd: Math.max(0, Math.round(money(dados.get('qtd')))),
            valorImovel: Math.max(0, money(dados.get('valor_imovel'))),
            ticket: Math.max(0, money(dados.get('ticket'))),
            faturaAtual: Math.max(0, money(dados.get('fatura_atual'))),
            pctPotencial: pct(dados.get('pct_potencial')),
            pctRepasse: pct(dados.get('pct_repasse')),
            baseRepasse: dados.get('base_repasse') === 'bruto' ? 'bruto' : 'liquido'
        };
    }
    function salvar() {
        try { localStorage.setItem(KEY, JSON.stringify(itens)); } catch (e) {}
    }
    function carregar() {
        try {
            var bruto = JSON.parse(localStorage.getItem(KEY) || '[]');
            itens = Array.isArray(bruto) ? bruto.filter(function (item) { return item && item.nome; }) : [];
        } catch (e) {
            itens = [];
        }
    }
    function texto(id, valor) {
        var el = document.getElementById(id);
        if (el) el.textContent = valor;
    }
    function pintar() {
        var vazio = itens.length === 0;
        var qtd = 0, patrimonio = 0, potencial = 0, potencialOk = 0, fatura = 0, repassePot = 0, repasse = 0, faturaKss = 0, repasseKss = 0, ganho = 0, baseSoma = 0;
        var auto = { protegidos: 0, kss: 0, prov: 0, conv: 0, part: 0, isencao: 0, sem: 0, res: 0, com: 0, notif: 0, pend: 0, ag: 0, ok: 0, mo: 0 };
        var gar = { porto: 0, pottencial: 0, too: 0, credaluga: 0, cap: 0, cot: 0, pre: 0, rec: 0, apo: 0, tit: 0, vCot: 0, vPre: 0, vRec: 0, vApo: 0, vTit: 0 };
        var rankingMap = {};
        itens.forEach(function (item) {
            var c = conta(item);
            var g = carteiraAuto(item);
            var f = garantiasAuto(item);
            qtd += item.qtd;
            patrimonio += c.patrimonio;
            if (c.potencialValido) {
                potencial += c.potencial;
                potencialOk += 1;
            }
            fatura += item.faturaAtual;
            repassePot += c.repassePotencial;
            repasse += c.repasse;
            faturaKss += c.faturaKss;
            repasseKss += c.repasseKss;
            ganho += c.ganho;
            baseSoma += c.base;
            Object.keys(auto).forEach(function (chave) { auto[chave] += g[chave]; });
            Object.keys(gar).forEach(function (chave) { gar[chave] += f[chave]; });
            f.ranking.forEach(function (linha) {
                if (!rankingMap[linha.nome]) rankingMap[linha.nome] = { nome: linha.nome, ind: 0, pre: 0, apo: 0 };
                rankingMap[linha.nome].ind += linha.ind;
                rankingMap[linha.nome].pre += linha.pre;
                rankingMap[linha.nome].apo += linha.apo;
            });
        });

        texto('sim-qtd', vazio ? '—' : fmtInt(qtd));
        texto('sim-patrimonio', vazio ? '—' : fmtMoney(patrimonio));
        texto('sim-patrimonio-conta', vazio ? 'Quantidade × valor de cada imóvel' : fmtInt(qtd) + ' imóveis na soma das carteiras');
        texto('sim-potencial', vazio || potencialOk === 0 ? '—' : fmtMoney(potencial));
        texto('sim-repasse-potencial', vazio || potencialOk === 0 ? '—' : fmtMoney(repassePot));
        texto('sim-fatura', vazio ? '—' : fmtMoney(fatura));
        texto('sim-repasse', vazio ? '—' : fmtMoney(repasse));
        texto('sim-fatura-kss', vazio ? '—' : fmtMoney(faturaKss));
        texto('sim-repasse-kss', vazio ? '—' : fmtMoney(repasseKss));
        texto('sim-ganho', vazio ? '—' : fmtMoney(ganho));
        texto('sim-pct-potencial', vazio || potencialOk === 0 || potencial <= 0 ? '—' : fmtPct(repassePot / potencial * 100));
        texto('sim-pct-repasse', vazio || baseSoma <= 0 ? '—' : fmtPct(repasse / baseSoma * 100));
        var baseLiquida = false;
        var baseBruta = false;
        itens.forEach(function (item) {
            if (item.baseRepasse === 'bruto') baseBruta = true;
            else baseLiquida = true;
        });
        texto('sim-repasse-conta', vazio ? 'Sobre o líquido, descontando 7% de IOF' : (baseBruta && baseLiquida ? 'Bruto e líquido, conforme cada imobiliária' : (baseBruta ? 'Sobre o bruto' : 'Sobre o líquido, descontando 7% de IOF')));

        if (vazio) {
            texto('sim-ticket', '—');
            texto('sim-ticket-conta', 'Tabela de prêmio KSS, entre R$ 800 e R$ 10.000');
        } else if (itens.length === 1) {
            var unico = conta(itens[0]);
            texto('sim-ticket', fmtMoney(itens[0].ticket));
            texto('sim-ticket-conta', unico.potencialValido
                ? '45% apartamento, 30% casa, 12,5% escritório e 12,5% comércio'
                : 'Fora de R$ 800 a R$ 10.000: o potencial não entra na conta');
        } else {
            texto('sim-ticket', potencialOk === 0 ? '—' : fmtMoney(potencial));
            texto('sim-ticket-conta', 'Soma da tabela de prêmio KSS de cada imobiliária');
        }

        var protecao = qtd > 0 ? (auto.protegidos / qtd) * 100 : 0;
        var anel = document.getElementById('sim-anel');
        var barraProtecao = document.getElementById('sim-protecao-bar');
        if (anel) anel.style.setProperty('--pct', (vazio ? 0 : protecao) + '%');
        if (barraProtecao) barraProtecao.style.width = (vazio ? 0 : protecao) + '%';
        texto('sim-pct-protecao', vazio ? '—' : Math.round(protecao) + '%');
        texto('sim-protegidos-txt', vazio ? 'Perto de 95%, calculado sozinho' : fmtInt(auto.protegidos) + ' de ' + fmtInt(qtd) + ' imóveis');

        function parte(idNum, idPct, valor) {
            texto(idNum, vazio ? '—' : fmtInt(valor));
            texto(idPct, vazio || qtd <= 0 ? '—' : fmtPct(valor / qtd * 100));
        }
        parte('sim-kss', 'sim-kss-pct', auto.kss);
        parte('sim-prov', 'sim-prov-pct', auto.prov);
        parte('sim-conv', 'sim-conv-pct', auto.conv);
        parte('sim-part', 'sim-part-pct', auto.part);
        parte('sim-isen', 'sim-isen-pct', auto.isencao);
        function faixa(id, valor) {
            var el = document.getElementById(id);
            if (el) el.style.width = (!vazio && qtd > 0 ? (valor / qtd) * 100 : 0) + '%';
        }
        faixa('sim-kss-bar', auto.kss);
        faixa('sim-prov-bar', auto.prov);
        texto('sim-leg-kss', vazio ? '—' : fmtInt(auto.kss));
        texto('sim-leg-prov', vazio ? '—' : fmtInt(auto.prov));
        texto('sim-leg-conv', vazio ? '—' : fmtInt(auto.conv));
        texto('sim-leg-part', vazio ? '—' : fmtInt(auto.part));
        texto('sim-leg-isen', vazio ? '—' : fmtInt(auto.isencao));
        pintarRosca(chartSeguro, SEGURO_ROTULOS, SEGURO_CORES, [auto.kss, auto.prov, auto.conv, auto.part, auto.isencao], qtd, 'administrados', 22);

        texto('sim-sem-total', vazio ? '—' : fmtInt(auto.sem));
        texto('sim-sem-res', vazio ? '—' : fmtInt(auto.res));
        texto('sim-sem-com', vazio ? '—' : fmtInt(auto.com));
        texto('sim-sem-notif', vazio ? '—' : fmtInt(auto.notif));
        texto('sim-sem-pend', vazio ? '—' : fmtInt(auto.pend));

        var assistTotal = auto.ag + auto.ok;
        texto('sim-ag', vazio ? '—' : fmtInt(auto.ag));
        texto('sim-ok', vazio ? '—' : fmtInt(auto.ok));
        texto('sim-ag-pct', vazio || assistTotal <= 0 ? 'do total' : fmtPct(auto.ag / assistTotal * 100) + ' do total');
        texto('sim-ok-pct', vazio || assistTotal <= 0 ? 'do total' : fmtPct(auto.ok / assistTotal * 100) + ' do total');
        texto('sim-mo', vazio ? '—' : fmtMoney(auto.mo));
        texto('sim-mo-conta', vazio ? '(agendado + concluído) × R$ 200,00' : fmtInt(assistTotal) + ' × R$ 200,00');
        pintarRosca(chartAssist, ASSIST_ROTULOS, ASSIST_CORES, [auto.ag, auto.ok], assistTotal, 'atendimentos', 18);

        function pctBase(parte, base) {
            return base > 0 ? (parte / base) * 100 : 0;
        }
        texto('sim-fun-cot', vazio ? '—' : fmtInt(gar.cot));
        texto('sim-fun-pre', vazio ? '—' : fmtInt(gar.pre));
        texto('sim-fun-rec', vazio ? '—' : fmtInt(gar.rec));
        texto('sim-fun-apo', vazio ? '—' : fmtInt(gar.apo));
        texto('sim-fun-tit', vazio ? '—' : fmtInt(gar.tit));
        texto('sim-fun-cot-val', vazio ? '—' : fmtDollar(gar.vCot));
        texto('sim-fun-pre-val', vazio ? '—' : fmtDollar(gar.vPre));
        texto('sim-fun-rec-val', vazio ? '—' : fmtDollar(gar.vRec));
        texto('sim-fun-apo-val', vazio ? '—' : fmtDollar(gar.vApo));
        texto('sim-fun-tit-val', vazio ? '—' : fmtDollar(gar.vTit));
        texto('sim-fun-cot-pq', vazio ? '—' : fmtPct(100));
        texto('sim-fun-cot-pv', vazio ? '—' : fmtPct(100));
        texto('sim-fun-pre-pq', vazio ? '—' : fmtPct(pctBase(gar.pre, gar.cot)));
        texto('sim-fun-pre-pv', vazio ? '—' : fmtPct(pctBase(gar.vPre, gar.vCot)));
        texto('sim-fun-rec-pq', vazio ? '—' : fmtPct(pctBase(gar.rec, gar.cot)));
        texto('sim-fun-rec-pv', vazio ? '—' : fmtPct(pctBase(gar.vRec, gar.vCot)));
        texto('sim-fun-apo-pq', vazio ? '—' : fmtPct(pctBase(gar.apo, gar.cot)));
        texto('sim-fun-apo-pv', vazio ? '—' : fmtPct(pctBase(gar.vApo, gar.vPre)));
        texto('sim-fun-conv', vazio ? '—' : fmtPct(pctBase(gar.apo, gar.pre)));
        ['porto', 'pottencial', 'too', 'credaluga', 'cap'].forEach(function (chave) {
            texto('sim-gar-' + chave, vazio ? '—' : fmtInt(gar[chave]));
        });
        var garTotal = gar.porto + gar.pottencial + gar.too + gar.credaluga + gar.cap;
        texto('sim-gar-total', vazio ? '—' : fmtInt(garTotal));
        texto('sim-gar-pct', vazio || qtd <= 0 ? '—' : fmtPct(garTotal / qtd * 100));
        if (chartGarantias) {
            chartGarantias.data.datasets[0].data = [gar.porto, gar.pottencial, gar.too, gar.credaluga, gar.cap];
            chartGarantias.update();
        }
        var rankBody = document.getElementById('sim-rank-body');
        if (rankBody) {
            rankBody.innerHTML = '';
            var linhas = Object.keys(rankingMap).map(function (nome) { return rankingMap[nome]; });
            linhas.sort(function (a, b) {
                var convA = a.pre > 0 ? a.apo / a.pre : 0;
                var convB = b.pre > 0 ? b.apo / b.pre : 0;
                return convB - convA;
            });
            if (linhas.length === 0) {
                rankBody.innerHTML = '<tr><td colspan="6" class="px-5 py-8 text-center text-slate-400">Adicione uma imobiliária para ver o ranking.</td></tr>';
            }
            linhas.forEach(function (linha, indice) {
                var tr = document.createElement('tr');
                tr.className = 'hover:bg-slate-50/80';
                var conv = linha.pre > 0 ? (linha.apo / linha.pre) * 100 : 0;
                [String(indice + 1), linha.nome, fmtInt(linha.ind), fmtInt(linha.pre), fmtInt(linha.apo)].forEach(function (valor, coluna) {
                    var td = document.createElement('td');
                    td.className = 'px-5 py-3' + (coluna <= 1 ? ' font-semibold text-slate-900' : '');
                    if (coluna === 0) td.className = 'px-5 py-3 font-semibold text-slate-400';
                    td.textContent = valor;
                    tr.appendChild(td);
                });
                var tdConv = document.createElement('td');
                tdConv.className = 'px-5 py-3';
                var selo = document.createElement('span');
                selo.className = 'inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700';
                selo.textContent = fmtPct(conv);
                tdConv.appendChild(selo);
                tr.appendChild(tdConv);
                rankBody.appendChild(tr);
            });
        }

        var listaWrap = document.getElementById('sim-lista-wrap');
        var lista = document.getElementById('sim-lista');
        var comissoes = document.getElementById('sim-comissoes');
        var comissoesLista = document.getElementById('sim-comissoes-lista');
        lista.innerHTML = '';
        comissoesLista.innerHTML = '';
        listaWrap.classList.toggle('hidden', vazio);
        comissoes.classList.toggle('hidden', itens.length < 2);
        texto('sim-lista-sub', vazio ? '' : itens.length + (itens.length === 1 ? ' imobiliária' : ' imobiliárias'));

        itens.forEach(function (item, indice) {
            var c = conta(item);
            var linha = document.createElement('div');
            linha.className = 'flex flex-col gap-2 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6';
            linha.innerHTML = '<div class="min-w-0"><p class="font-semibold text-slate-900"></p><p class="mt-1 text-xs text-slate-500"></p></div>';
            linha.querySelector('p').textContent = item.nome;
            var g = carteiraAuto(item);
            var protecaoItem = item.qtd > 0 ? (g.protegidos / item.qtd) * 100 : 0;
            linha.querySelector('p + p').textContent = fmtInt(item.qtd) + ' imóveis · proteção ' + fmtPct(protecaoItem) + ' · carteira ' + fmtMoney(c.patrimonio) + ' · potencial ' + (c.potencialValido ? fmtMoney(c.potencial) : '—') + ' · repasse KSS ' + fmtMoney(c.repasseKss) + ' · ganho ' + fmtMoney(c.ganho);
            var botao = document.createElement('button');
            botao.type = 'button';
            botao.className = 'self-start rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-50';
            botao.textContent = 'Remover';
            botao.addEventListener('click', function () {
                itens.splice(indice, 1);
                salvar();
                pintar();
            });
            linha.appendChild(botao);
            lista.appendChild(linha);

            var comissao = document.createElement('div');
            comissao.className = 'flex items-center justify-between gap-2 min-w-0';
            comissao.innerHTML = '<span class="truncate"></span><strong class="shrink-0 font-semibold text-slate-800"></strong>';
            comissao.querySelector('span').textContent = item.nome;
            comissao.querySelector('strong').textContent = 'KSS ' + fmtPct(item.pctPotencial) + ' · atual ' + fmtPct(item.pctRepasse) + (item.baseRepasse === 'bruto' ? ' bruto' : ' líquido');
            comissoesLista.appendChild(comissao);
        });
        renderTabelas();
    }
    function abrir() {
        form.reset();
        atualizarPreview();
        modal.classList.remove('hidden');
        document.body.classList.add('kss-nav-open');
        var nome = form.querySelector('[name="nome"]');
        if (nome) nome.focus();
    }
    function fechar() {
        modal.classList.add('hidden');
        document.body.classList.remove('kss-nav-open');
    }
    function atualizarPreview() {
        var item = lerForm();
        var c = conta(item);
        var g = carteiraAuto(item);
        var protecaoItem = item.qtd > 0 ? (g.protegidos / item.qtd) * 100 : 0;
        preview.textContent = 'Carteira ' + fmtMoney(c.patrimonio) + '. Proteção automática ' + (item.qtd > 0 ? fmtPct(protecaoItem) : '—') + '. Potencial da tabela ' + (c.potencialValido ? fmtMoney(c.potencial) : '— (ticket entre 800 e 10.000)') + '. Repasse potencial ' + fmtMoney(c.repassePotencial) + '. Repasse atual ' + fmtMoney(c.repasse) + '. Repasse KSS ' + fmtMoney(c.repasseKss) + '. Ganho ' + fmtMoney(c.ganho) + '.';
    }
    function desenharAnelPdf(clone) {
        var anel = clone.querySelector('#sim-anel');
        var pctEl = clone.querySelector('#sim-pct-protecao');
        if (!anel) return;
        var bruto = pctEl ? String(pctEl.textContent || '') : '0';
        var n = parseFloat(bruto.replace('%', '').replace(',', '.'));
        if (!isFinite(n)) n = 0;
        n = Math.max(0, Math.min(100, n));
        anel.style.background = 'none';
        anel.style.position = 'relative';
        var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        svg.setAttribute('viewBox', '0 0 36 36');
        svg.setAttribute('aria-hidden', 'true');
        svg.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;';
        function circulo(cor, traco) {
            var c = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
            c.setAttribute('cx', '18');
            c.setAttribute('cy', '18');
            c.setAttribute('r', '15.2');
            c.setAttribute('fill', 'none');
            c.setAttribute('stroke', cor);
            c.setAttribute('stroke-width', '3.2');
            if (traco) {
                var volta = 2 * Math.PI * 15.2;
                c.setAttribute('stroke-linecap', 'round');
                c.setAttribute('stroke-dasharray', (volta * n / 100) + ' ' + volta);
                c.setAttribute('transform', 'rotate(-90 18 18)');
            }
            return c;
        }
        svg.appendChild(circulo('#e6e8e3', false));
        svg.appendChild(circulo('#7c9e30', true));
        anel.insertBefore(svg, anel.firstChild);
    }
    function copiarGraficos(origem, clone) {
        var de = origem.querySelectorAll('canvas');
        var para = clone.querySelectorAll('canvas');
        de.forEach(function (canvas, i) {
            var destino = para[i];
            if (!destino) return;
            destino.width = canvas.width;
            destino.height = canvas.height;
            destino.getContext('2d').drawImage(canvas, 0, 0);
        });
    }
    function colocarNoPdf(pdf, canvas, cursor) {
        var margem = cursor.margem;
        var largura = cursor.largura;
        var limite = cursor.limite;
        var h = canvas.height * largura / canvas.width;
        var img = canvas.toDataURL('image/jpeg', 0.95);
        if (h <= cursor.util) {
            if (cursor.y + h > limite) {
                pdf.addPage();
                cursor.y = margem;
            }
            pdf.addImage(img, 'JPEG', margem, cursor.y, largura, h);
            cursor.y += h + 3;
            return;
        }
        var pxPorMm = canvas.width / largura;
        var fatiaPx = Math.floor(cursor.util * pxPorMm);
        var y = 0;
        while (y < canvas.height) {
            var corte = Math.min(fatiaPx, canvas.height - y);
            var pedaco = document.createElement('canvas');
            pedaco.width = canvas.width;
            pedaco.height = corte;
            pedaco.getContext('2d').fillStyle = '#f3f4f6';
            pedaco.getContext('2d').fillRect(0, 0, pedaco.width, pedaco.height);
            pedaco.getContext('2d').drawImage(canvas, 0, y, canvas.width, corte, 0, 0, canvas.width, corte);
            if (cursor.y > margem) {
                pdf.addPage();
                cursor.y = margem;
            }
            var hMm = corte / pxPorMm;
            pdf.addImage(pedaco.toDataURL('image/jpeg', 0.95), 'JPEG', margem, cursor.y, largura, hMm);
            cursor.y += hMm + 3;
            y += corte;
        }
    }
    function baixarPdf(incluirCashback) {
        var area = document.querySelector('.kss-sim');
        var botao = document.getElementById('baixar-pdf');
        if (!area || !botao) return;
        if (typeof html2canvas !== 'function' || !window.jspdf || !window.jspdf.jsPDF) {
            botao.textContent = 'PDF indisponível';
            return;
        }
        var rotulo = botao.innerHTML;
        botao.disabled = true;
        botao.textContent = 'Gerando PDF...';
        var host = document.createElement('div');
        host.setAttribute('aria-hidden', 'true');
        host.style.cssText = 'position:absolute;left:-14000px;top:0;width:1180px;background:#f3f4f6;';
        var clone = area.cloneNode(true);
        clone.classList.add('kss-sim-pdf');
        host.appendChild(clone);
        document.body.appendChild(host);
        copiarGraficos(area, clone);
        desenharAnelPdf(clone);
        var textos = document.createTreeWalker(clone, NodeFilter.SHOW_TEXT);
        var no;
        while ((no = textos.nextNode())) {
            if (no.nodeValue.indexOf('÷') >= 0) no.nodeValue = no.nodeValue.replace(/÷/g, '/');
        }
        clone.querySelectorAll('button').forEach(function (el) { el.style.display = 'none'; });
        clone.querySelectorAll('details').forEach(function (el) { el.open = true; });
        var blocos = [];
        Array.prototype.forEach.call(clone.children, function (filho) {
            if (filho.id === 'sim-cashback' || filho.classList.contains('hidden')) return;
            filho.classList.add('kss-pdf-bloco');
            blocos.push(filho);
        });
        if (incluirCashback) {
            var cash = clone.querySelector('#sim-cashback');
            if (cash) {
                cash.classList.remove('hidden');
                cash.querySelectorAll('.kss-cash-bloco').forEach(function (bloco) {
                    bloco.classList.add('kss-pdf-bloco');
                    blocos.push(bloco);
                });
            }
        }
        var Pdf = window.jspdf.jsPDF;
        var pdf = new Pdf('p', 'mm', 'a4');
        var cursor = { margem: 8, y: 8, largura: pdf.internal.pageSize.getWidth() - 16, limite: pdf.internal.pageSize.getHeight() - 8, util: pdf.internal.pageSize.getHeight() - 16 };
        var cadeia = Promise.resolve();
        blocos.forEach(function (bloco) {
            cadeia = cadeia.then(function () {
                return html2canvas(bloco, {
                    scale: 2,
                    backgroundColor: '#f3f4f6',
                    useCORS: true,
                    windowWidth: 1440
                }).then(function (canvas) {
                    colocarNoPdf(pdf, canvas, cursor);
                });
            });
        });
        cadeia.then(function () {
            var hoje = new Date();
            var data = hoje.getFullYear() + '-' + String(hoje.getMonth() + 1).padStart(2, '0') + '-' + String(hoje.getDate()).padStart(2, '0');
            pdf.save('simulacao-carteira-' + data + '.pdf');
            botao.disabled = false;
            botao.innerHTML = rotulo;
        }).catch(function () {
            botao.disabled = false;
            botao.innerHTML = '<i class="fas fa-file-pdf"></i> Tentar de novo';
        }).then(function () {
            if (host.parentNode) host.parentNode.removeChild(host);
        });
    }

    var pdfModal = document.getElementById('pdf-modal');
    function abrirPdf() {
        pdfModal.classList.remove('hidden');
        document.body.classList.add('kss-nav-open');
    }
    function fecharPdf() {
        pdfModal.classList.add('hidden');
        if (modal.classList.contains('hidden')) document.body.classList.remove('kss-nav-open');
    }
    document.getElementById('abrir-nova-imobiliaria').addEventListener('click', abrir);
    document.getElementById('baixar-pdf').addEventListener('click', abrirPdf);
    document.getElementById('confirmar-pdf').addEventListener('click', function () {
        var escolhido = pdfModal.querySelector('input[name="pdf-conteudo"]:checked');
        fecharPdf();
        baixarPdf(!!escolhido && escolhido.value === 'completo');
    });
    pdfModal.querySelectorAll('[data-fechar-pdf]').forEach(function (el) {
        el.addEventListener('click', fecharPdf);
    });
    modal.querySelectorAll('[data-fechar-modal]').forEach(function (el) {
        el.addEventListener('click', fechar);
    });
    document.addEventListener('keydown', function (ev) {
        if (ev.key !== 'Escape') return;
        if (!pdfModal.classList.contains('hidden')) fecharPdf();
        else if (!modal.classList.contains('hidden')) fechar();
    });
    form.addEventListener('input', atualizarPreview);
    form.addEventListener('change', atualizarPreview);
    form.addEventListener('submit', function (ev) {
        ev.preventDefault();
        var item = lerForm();
        if (!item.nome) return;
        item.id = Date.now().toString(36);
        itens.push(item);
        salvar();
        pintar();
        fechar();
    });

    carregar();
    pintar();
})();
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
