<?php
/** @var array $funilCards */
/** @var array $funilTotais */
/** @var array $funilPcts */
/** @var array $funilPctsValor */
/** @var callable $fmtInt */
/** @var callable $fmtPct */
/** @var callable $fmtDollar */
/** @var callable $infoIcon */
/** @var string $funilDashQuery */
/** @var string $funilClearQuery */
$garantiaFilters = $garantiaFilters ?? [];
$garantiaConsultores = $garantiaConsultores ?? [];
$garantiaRanking = $garantiaRanking ?? [];
$funilHasActiveFilters = !empty($funilHasActiveFilters);
$consultorAtual = trim((string) ($garantiaFilters['consultor'] ?? ''));
?>
        <div class="kss-panel">
            <div class="kss-head">
                <div>
                    <div class="kss-kicker">
                        <span class="kss-title inline-flex items-center">
                            Garantias
                            <?= $infoIcon('Funil operacional: quantidade, valor da parcela ($) e percentual (%) de cotações, pré-aprovados, recusas, apólices emitidas e títulos CAP. O valor é sempre o da parcela; o total é a soma dessas parcelas. Os percentuais usam as cotações como base, exceto o valor das apólices emitidas, que usa os pré-aprovados. Consultor e período recalculam os indicadores.') ?>
                        </span>
                    </div>
                    <p class="kss-sub">Quantidade, valor da parcela ($) e percentual (%) do funil</p>
                </div>
                <a href="/dashboard/garantias<?= e($funilDashQuery) ?>" class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                    Ver ranking completo <i class="fas fa-arrow-right ml-1 text-xs"></i>
                </a>
            </div>
            <form method="get" action="/dashboard/bi" class="px-6 pt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                <?php if (!empty($selectedImobiliariaId)): ?>
                    <input type="hidden" name="imobiliaria_id" value="<?= (int) $selectedImobiliariaId ?>">
                <?php endif; ?>
                <label class="text-xs font-semibold text-slate-500">
                    Consultor
                    <select name="consultor" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                        <option value="">Todos</option>
                        <?php foreach ($garantiaConsultores as $nome): ?>
                            <option value="<?= e($nome) ?>" <?= $consultorAtual === $nome ? 'selected' : '' ?>><?= e($nome) ?></option>
                        <?php endforeach; ?>
                        <?php if ($consultorAtual !== '' && !in_array($consultorAtual, $garantiaConsultores, true)): ?>
                            <option value="<?= e($consultorAtual) ?>" selected><?= e($consultorAtual) ?></option>
                        <?php endif; ?>
                    </select>
                </label>
                <label class="text-xs font-semibold text-slate-500">
                    Data inicial
                    <input type="date" name="data_de" value="<?= e((string) ($garantiaFilters['data_de'] ?? '')) ?>" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                </label>
                <label class="text-xs font-semibold text-slate-500">
                    Data final
                    <input type="date" name="data_ate" value="<?= e((string) ($garantiaFilters['data_ate'] ?? '')) ?>" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                </label>
                <div class="flex items-end gap-2">
                    <button class="flex-1 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Filtrar</button>
                    <?php if ($funilHasActiveFilters): ?>
                        <a href="/dashboard/bi<?= e($funilClearQuery) ?>" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Limpar</a>
                    <?php endif; ?>
                </div>
            </form>
            <div class="p-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <?php foreach ($funilCards as $card): ?>
                    <?php
                    $qtd = (int) ($funilTotais[$card['key']] ?? 0);
                    $valor = (float) ($funilTotais[$card['valor']] ?? 0);
                    $pctQtd = (float) ($funilPcts[$card['key']] ?? 0);
                    $pctVal = (float) ($funilPctsValor[$card['key']] ?? 0);
                    $ehTitulo = $card['key'] === 'titulos_capitalizacao';
                    ?>
                    <article class="kss-card" style="--accent: <?= e($card['accent']) ?>; min-height: 0;">
                        <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400 inline-flex items-center">
                            <?= e($card['label']) ?>
                            <?= $infoIcon($card['hint']) ?>
                        </p>
                        <p class="num mt-3 text-3xl font-semibold text-slate-900" data-sim="funil-qtd" data-sim-key="<?= e((string) $card['key']) ?>" data-sim-kind="int" data-sim-raw="<?= $qtd ?>"><?= e($fmtInt($qtd)) ?></p>
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Quantidade</p>
                        <div class="mt-3 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs text-slate-400"><?= $ehTitulo ? 'Valor dos títulos' : 'Valor da parcela' ?></span>
                                <strong class="text-sm font-semibold text-slate-800" data-sim="funil-val" data-sim-key="<?= e((string) $card['key']) ?>" data-sim-kind="money" data-sim-raw="<?= e((string) (float) $valor) ?>"><?= e($fmtDollar($valor)) ?></strong>
                            </div>
                            <?php if (!$ehTitulo): ?>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs text-slate-400">% qtd.</span>
                                <span class="inline-flex items-center rounded-full bg-slate-50 px-2 py-0.5 text-xs font-bold text-slate-700" data-sim-out="funil-pct-qtd" data-sim-key="<?= e((string) $card['key']) ?>"><?= e($fmtPct($pctQtd)) ?></span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs text-slate-400">% valor</span>
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-bold" style="background: <?= e($card['accent']) ?>14; color: <?= e($card['accent']) ?>" data-sim-out="funil-pct-val" data-sim-key="<?= e((string) $card['key']) ?>"><?= e($fmtPct($pctVal)) ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php if (!empty($titulosPorImobiliaria)): ?>
            <div class="px-6 pb-2">
                <?php require __DIR__ . '/titulos-por-imobiliaria.php'; ?>
            </div>
            <?php endif; ?>
            <div class="px-6 pb-5">
                <p class="text-sm text-slate-500">
                    Conversão (apólices ÷ pré-aprovados):
                    <strong class="text-slate-800" data-sim-out="conversao"><?= e($fmtPct((float) ($funilPcts['conversao'] ?? 0))) ?></strong>
                    <?php if ($funilHasActiveFilters): ?>
                        <span class="text-slate-400">· valores filtrados</span>
                    <?php endif; ?>
                </p>
            </div>
            <div class="px-6 pb-6">
                <div class="overflow-hidden rounded-2xl border border-slate-100">
                    <div class="px-5 py-4 border-b border-slate-100">
                        <h4 class="text-sm font-semibold text-slate-900">Ranking de consultores</h4>
                        <p class="mt-0.5 text-xs text-slate-500">Atualizado com o consultor e o período selecionados. Conversão = apólices ÷ pré-aprovados.</p>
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
                            <tbody class="divide-y divide-slate-100">
                                <?php if ($garantiaRanking === []): ?>
                                    <tr><td colspan="6" class="px-5 py-8 text-center text-slate-400">Sem dados no filtro selecionado.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($garantiaRanking as $i => $row): ?>
                                        <tr class="hover:bg-slate-50/80">
                                            <td class="px-5 py-3 font-semibold text-slate-400"><?= $i + 1 ?></td>
                                            <td class="px-5 py-3 font-semibold text-slate-900"><?= e((string) ($row['consultor'] ?? '')) ?></td>
                                            <td class="px-5 py-3" data-sim="rank-ind" data-sim-key="<?= (int) $i ?>" data-sim-kind="int" data-sim-raw="<?= (int) ($row['cotacoes_individuais'] ?? 0) ?>"><?= e($fmtInt((int) ($row['cotacoes_individuais'] ?? 0))) ?></td>
                                            <td class="px-5 py-3" data-sim="rank-pre" data-sim-key="<?= (int) $i ?>" data-sim-kind="int" data-sim-raw="<?= (int) ($row['pre_aprovados'] ?? 0) ?>"><?= e($fmtInt((int) ($row['pre_aprovados'] ?? 0))) ?></td>
                                            <td class="px-5 py-3" data-sim="rank-apo" data-sim-key="<?= (int) $i ?>" data-sim-kind="int" data-sim-raw="<?= (int) ($row['apolices_emitidas'] ?? 0) ?>"><?= e($fmtInt((int) ($row['apolices_emitidas'] ?? 0))) ?></td>
                                            <td class="px-5 py-3">
                                                <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700" data-sim-out="rank-conv" data-sim-key="<?= (int) $i ?>"><?= e($fmtPct((float) ($row['conversao'] ?? 0))) ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php if (!empty($showOnerosasChart) && !empty($kpi['has_carteira'])): ?>
            <div class="px-6 pb-6 grid grid-cols-1 lg:grid-cols-12 gap-5">
                <div class="lg:col-span-8 kss-chart-well" style="min-height: 300px;">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-400 mb-2 inline-flex items-center">
                        Garantias onerosas por garantidora
                        <?= $infoIcon('Quantidade de imóveis com garantia locatícia em cada empresa.') ?>
                    </p>
                    <div class="flex-1 relative" style="min-height: 240px;">
                        <canvas id="chartGarantias"></canvas>
                    </div>
                    <?php if (!empty($garantiaItems)): ?>
                    <div class="mt-3 grid grid-cols-2 sm:grid-cols-3 gap-2">
                        <?php foreach ($garantiaItems as $gItem): ?>
                            <p class="text-xs text-slate-500">
                                <?= e((string) ($gItem['label'] ?? '')) ?>
                                <strong class="block text-sm text-slate-800" data-sim="gar" data-sim-key="<?= e((string) ($gItem['key'] ?? '')) ?>" data-sim-kind="int" data-sim-raw="<?= (int) ($gItem['value'] ?? 0) ?>"><?= e($fmtInt((int) ($gItem['value'] ?? 0))) ?></strong>
                            </p>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <article class="lg:col-span-4 kss-card dark" style="--accent:#7c9e30; min-height: 280px;">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400 inline-flex items-center">
                        Total
                        <?= $infoIcon('Soma dos imóveis com garantia locatícia onerosa.') ?>
                    </p>
                    <p class="num mt-3 text-5xl font-semibold" data-sim-out="gar-total"><?= e($fmtInt((int) ($garantias['total'] ?? 0))) ?></p>
                    <p class="mt-2 text-sm text-slate-400">imóveis com garantia onerosa</p>
                    <div class="mt-auto pt-6 border-t border-white/10">
                        <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400 inline-flex items-center">
                            Da carteira
                            <?= $infoIcon('Percentual da carteira de imóveis que possui garantia onerosa.') ?>
                        </p>
                        <p class="num mt-1 text-4xl font-semibold text-sky-300" data-sim-out="gar-pct"><?= e($fmtPct((float) ($garantias['percent_carteira'] ?? 0))) ?></p>
                    </div>
                </article>
            </div>
            <?php endif; ?>
        </div>
