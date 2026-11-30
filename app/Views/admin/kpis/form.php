<?php
$apiOk = !empty($apiOk);
$apiConfigured = !empty($apiConfigured);
$isNew = !empty($isNew);
$refMonth = (string) ($refMonth ?? ($kpi['solicitacoes_ref_month'] ?? $currentMonth ?? date('Y-m')));
$monthEntry = $monthEntry ?? [];
$monthLabel = (string) ($monthLabel ?? $refMonth);

$variacaoDisplay = isset($kpi['variacao_mes_anterior']) && $kpi['variacao_mes_anterior'] !== null
    ? number_format((float) $kpi['variacao_mes_anterior'], 1, '.', '')
    : '';

$pageTitle = ($isNew ? 'Adicionar mês' : 'Editar mês') . ' — ' . (string) $imobiliaria['name'];
$currentPage = 'admin-bi';
$imobiliariaId = (int) $imobiliaria['id'];
ob_start();
?>
<div class="max-w-4xl space-y-6">
    <div class="flex flex-wrap gap-3 items-center">
        <a href="/admin/bi/edit?imobiliaria_id=<?= $imobiliariaId ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-stone-600 hover:text-stone-900">
            <i class="fas fa-arrow-left"></i> Voltar para meses
        </a>
        <a href="/dashboard/bi?imobiliaria_id=<?= $imobiliariaId ?>" class="inline-flex rounded-xl border border-lime-300 bg-lime-50 px-4 py-2 text-sm font-semibold text-lime-800 hover:bg-lime-100">Ver nos relatórios</a>
        <?php if ($apiOk): ?>
            <span class="inline-flex items-center rounded-full bg-violet-100 text-violet-800 text-xs font-bold px-3 py-1.5">Fonte: Assist360</span>
        <?php elseif ($apiConfigured): ?>
            <span class="inline-flex items-center rounded-full bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1.5">API configurada (offline)</span>
        <?php endif; ?>
    </div>

    <?php if (!empty($error)): ?>
        <div class="rounded-xl bg-red-50 border border-red-200 p-4 text-red-800 text-sm font-semibold"><?= e((string) $error) ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="rounded-xl bg-lime-50 border border-lime-200 p-4 text-lime-800 text-sm font-semibold"><?= e((string) $success) ?></div>
    <?php endif; ?>
    <?php if (!empty($apiWarning)): ?>
        <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 text-amber-800 text-sm font-semibold"><?= e((string) $apiWarning) ?></div>
    <?php endif; ?>

    <?php if ($apiConfigured): ?>
        <form method="post" action="/admin/bi/sync-solicitacoes" class="rounded-lg bg-white border border-violet-100 shadow-sm p-4 md:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <p class="text-sm font-bold text-violet-900">Sincronizar solicitações do Assist360</p>
                <p class="text-xs text-stone-500 mt-1">Atualiza agendadas e concluídas de todo o período a partir da API.</p>
            </div>
            <input type="hidden" name="_csrf" value="<?= e((string) $_SESSION['_csrf']) ?>">
            <input type="hidden" name="imobiliaria_id" value="<?= $imobiliariaId ?>">
            <input type="hidden" name="solicitacoes_ref_month" value="<?= e($refMonth) ?>">
            <button type="submit" class="rounded-xl border border-violet-300 bg-violet-50 px-4 py-2.5 text-sm font-bold text-violet-800 hover:bg-violet-100 shrink-0">
                Sincronizar da API
            </button>
        </form>
    <?php endif; ?>

    <section class="rounded-lg bg-white border border-stone-200 shadow-sm p-6 md:p-8">
        <form method="post" action="/admin/bi/edit" class="space-y-6" id="kpi-form">
            <input type="hidden" name="_csrf" value="<?= e((string) $_SESSION['_csrf']) ?>">
            <input type="hidden" name="imobiliaria_id" value="<?= $imobiliariaId ?>">
            <input type="hidden" name="mode" value="month">

            <div>
                <h2 class="text-lg font-black text-stone-900"><?= $isNew ? 'Novo mês do relatório' : 'Relatório — ' . e($monthLabel) ?></h2>
                <p class="text-sm text-stone-600 mt-1">Preencha os indicadores deste mês e salve.</p>
            </div>

            <div class="grid md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-1.5">Mês de referência <span class="text-red-500">*</span></label>
                    <input type="month" name="ref_month" value="<?= e($refMonth) ?>" required
                           class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                    <?php if (!$isNew): ?>
                        <input type="hidden" name="original_ref_month" value="<?= e($refMonth) ?>">
                        <p class="mt-1.5 text-xs text-stone-500">Ao trocar o mês, o registro é movido para o novo mês.</p>
                    <?php endif; ?>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-1.5">Imóveis ativos</label>
                    <input type="number" min="0" name="imoveis_ativos" id="imoveis_ativos"
                           value="<?= (int) ($monthEntry['imoveis_ativos'] ?? $kpi['imoveis_ativos'] ?? 0) ?>" required
                           class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                </div>
            </div>

            <div class="border-t border-stone-200 pt-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-black text-stone-900">Assist360</h2>
                        <p class="text-sm text-stone-600 mt-1">
                            Preencha à mão os números que aparecem no BI. Em branco no valor de M.O., o sistema calcula (agendado + concluído) × R$ 200.
                        </p>
                    </div>
                </div>
                <div class="grid md:grid-cols-2 gap-5 mt-4">
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Agendado</label>
                        <input type="number" min="0" name="solicitacoes_em_aberto"
                               value="<?= (int) ($monthEntry['solicitacoes_em_aberto'] ?? $kpi['solicitacoes_em_aberto'] ?? 0) ?>"
                               class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-violet-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Concluído</label>
                        <input type="number" min="0" name="solicitacoes_concluidas"
                               value="<?= (int) ($monthEntry['solicitacoes_concluidas'] ?? $kpi['solicitacoes_concluidas'] ?? 0) ?>"
                               class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-violet-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Valor M.O. custeado pelo seguro KSS (R$)</label>
                        <input type="text" inputmode="decimal" name="valor_mo_custeado"
                               value="<?= isset($kpi['valor_mo_custeado']) && $kpi['valor_mo_custeado'] !== null ? e(number_format((float) $kpi['valor_mo_custeado'], 2, ',', '.')) : '' ?>"
                               placeholder="Automático: qtd × R$ 200"
                               class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-violet-500">
                        <p class="mt-1.5 text-xs text-stone-500">Ex.: 9.000,00. Deixe vazio para calcular automaticamente.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Canceladas</label>
                        <input type="number" min="0" name="solicitacoes_canceladas"
                               value="<?= (int) ($monthEntry['solicitacoes_canceladas'] ?? $kpi['solicitacoes_canceladas'] ?? 0) ?>"
                               class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-violet-500">
                    </div>
                </div>
            </div>

            <div class="border-t border-stone-200 pt-6">
                <h2 class="text-lg font-black text-stone-900">Seguro Incêndio (carteira atual)</h2>
                <p class="text-sm text-stone-600 mt-1">Valores gerais da imobiliária — atualizados junto com o mês. O potencial da fatura no BI é (imóveis ativos × R$ 500,00) ÷ 12.</p>
                <div class="grid md:grid-cols-2 gap-5 mt-4">
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Seguro particular</label>
                        <input type="number" min="0" name="apolice_particular" value="<?= (int) ($kpi['apolice_particular'] ?? 0) ?>" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Seguro KSS</label>
                        <input type="number" min="0" name="seguro_kss" value="<?= (int) ($kpi['seguro_kss'] ?? 0) ?>" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Seguro convencional KSS</label>
                        <input type="number" min="0" name="seguros_convencionais" value="<?= (int) ($kpi['seguros_convencionais'] ?? 0) ?>" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Seguro provisório KSS</label>
                        <input type="number" min="0" name="cobertura_especial_temporaria" value="<?= (int) ($kpi['cobertura_especial_temporaria'] ?? 0) ?>" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                        <p class="mt-1.5 text-xs text-stone-500">Imóveis protegidos provisoriamente pela KSS.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Isenção especial</label>
                        <input type="number" min="0" name="isencao_especial" value="<?= (int) ($kpi['isencao_especial'] ?? 0) ?>" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                        <p class="mt-1.5 text-xs text-stone-500">Imóveis com isenção especial no seguro incêndio.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Variação vs. mês anterior (%)</label>
                        <input type="number" step="0.1" name="variacao_mes_anterior" value="<?= e($variacaoDisplay) ?>" placeholder="—" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                        <p class="mt-1.5 text-xs text-stone-500">Deixe em branco para calcular automaticamente ao salvar.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Valor atual da fatura (R$)</label>
                        <input type="text" inputmode="decimal" name="valor_fatura_atual"
                               value="<?= isset($kpi['valor_fatura_atual']) && $kpi['valor_fatura_atual'] !== null ? e(number_format((float) $kpi['valor_fatura_atual'], 2, ',', '.')) : '' ?>"
                               placeholder="0,00"
                               class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                        <p class="mt-1.5 text-xs text-stone-500">Valor que a imobiliária pagou no último mês para a seguradora.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">% combinada de repasse</label>
                        <input type="text" inputmode="decimal" name="percentual_repasse"
                               value="<?= isset($kpi['percentual_repasse']) && $kpi['percentual_repasse'] !== null ? e(number_format((float) $kpi['percentual_repasse'], 2, ',', '.')) : '' ?>"
                               placeholder="0,00"
                               class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                        <p class="mt-1.5 text-xs text-stone-500">Percentual combinado aplicado sobre o valor atual da fatura.</p>
                    </div>
                </div>
            </div>

            <div class="border-t border-stone-200 pt-6">
                <h2 class="text-lg font-black text-stone-900">Imóveis com restrições</h2>
                <p class="text-sm text-stone-600 mt-1">Indicadores de aceitação e contratos KSI.</p>
                <div class="grid md:grid-cols-2 gap-5 mt-4">
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Sem aceitação pelas seguradoras (total)</label>
                        <input type="number" min="0" name="sem_aceitacao_total" value="<?= (int) ($kpi['sem_aceitacao_total'] ?? 50) ?>" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Sem aceitação — Comercial</label>
                        <input type="number" min="0" name="sem_aceitacao_comercial" value="<?= (int) ($kpi['sem_aceitacao_comercial'] ?? 40) ?>" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Sem aceitação — Residencial</label>
                        <input type="number" min="0" name="sem_aceitacao_residencial" value="<?= (int) ($kpi['sem_aceitacao_residencial'] ?? 10) ?>" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Com notificação KSS</label>
                        <input type="number" min="0" name="comunicacao_alto_risco" value="<?= (int) ($kpi['comunicacao_alto_risco'] ?? 50) ?>" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                        <p class="mt-1.5 text-xs text-stone-500">Quantidade já comunicada (base: sem aceitação).</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Sem notificação KSS</label>
                        <input type="number" min="0" name="contratos_ksi_sem_amparo" value="<?= (int) ($kpi['contratos_ksi_sem_amparo'] ?? 0) ?>" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Contratos KSI com cobertura definitiva</label>
                        <input type="number" min="0" name="contratos_ksi_cobertura_definitiva" value="<?= (int) ($kpi['contratos_ksi_cobertura_definitiva'] ?? 0) ?>" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                    </div>
                </div>
            </div>

            <div class="border-t border-stone-200 pt-6">
                <h2 class="text-lg font-black text-stone-900">Garantias onerosas</h2>
                <p class="text-sm text-stone-600 mt-1">Base dos dados: fatura das garantidoras das imobiliárias.</p>
                <div class="grid md:grid-cols-2 gap-5 mt-4">
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Porto</label>
                        <input type="number" min="0" name="garantia_porto" value="<?= (int) ($kpi['garantia_porto'] ?? 0) ?>" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Pottencial</label>
                        <input type="number" min="0" name="garantia_pottencial" value="<?= (int) ($kpi['garantia_pottencial'] ?? 0) ?>" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">TOO</label>
                        <input type="number" min="0" name="garantia_too" value="<?= (int) ($kpi['garantia_too'] ?? 0) ?>" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Credaluga</label>
                        <input type="number" min="0" name="garantia_credaluga" value="<?= (int) ($kpi['garantia_credaluga'] ?? 0) ?>" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Capitalização</label>
                        <input type="number" min="0" name="garantia_capitalizacao" value="<?= (int) ($kpi['garantia_capitalizacao'] ?? 0) ?>" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-lime-600 px-5 py-3 text-sm font-bold text-white hover:bg-lime-700">
                    <?= $isNew ? 'Salvar mês' : 'Salvar alterações' ?>
                </button>
                <a href="/admin/bi/edit?imobiliaria_id=<?= $imobiliariaId ?>"
                   class="rounded-xl border border-stone-300 bg-white px-5 py-3 text-sm font-bold text-stone-700 hover:bg-stone-50">
                    Cancelar
                </a>
            </div>
        </form>
    </section>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
