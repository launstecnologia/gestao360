<?php
$pageTitle = 'Indicadores por Imobiliária';
$currentPage = 'admin-bi';
ob_start();
?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-stone-600">Logado como <span class="font-semibold text-stone-800"><?= e((string) ($authUser['login'] ?? '')) ?></span></p>
        <a href="/admin/bi/importar" class="inline-flex items-center gap-2 rounded-xl bg-lime-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-lime-700">
            <i class="fas fa-file-excel"></i> Importar planilha
        </a>
    </div>

    <section class="rounded-lg bg-white border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-stone-50 text-stone-600 uppercase tracking-[0.08em] text-xs">
                    <tr>
                        <th class="text-left px-5 py-4">Imobiliária</th>
                        <th class="text-left px-5 py-4">Imóveis ativos</th>
                        <th class="text-left px-5 py-4">Assist360 (mês)</th>
                        <th class="text-left px-5 py-4">Status</th>
                        <th class="text-left px-5 py-4">Atualizado em</th>
                        <th class="text-right px-5 py-4">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    <?php if ($imobiliarias === []): ?>
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-stone-500">Nenhuma imobiliária cadastrada.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($imobiliarias as $imobiliaria): ?>
                            <tr>
                                <td class="px-5 py-4 font-semibold text-stone-900"><?= e((string) $imobiliaria['name']) ?></td>
                                <td class="px-5 py-4">
                                    <?= $imobiliaria['has_kpi'] ? number_format((int) $imobiliaria['imoveis_ativos'], 0, ',', '.') : '—' ?>
                                    <?php if (!empty($imobiliaria['bi_ref_month'])): ?>
                                        <span class="block text-xs text-stone-400"><?= e(mes_ref_label((string) $imobiliaria['bi_ref_month'])) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-4">
                                    <?= $imobiliaria['has_kpi'] && $imobiliaria['solicitacoes_total'] !== null ? number_format((int) $imobiliaria['solicitacoes_total'], 0, ',', '.') : '—' ?>
                                </td>
                                <td class="px-5 py-4">
                                    <?php if ($imobiliaria['has_kpi']): ?>
                                        <span class="px-2.5 py-1 rounded-full bg-lime-100 text-lime-700 text-xs font-bold">Com dados</span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-bold">Pendente</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-4 text-stone-600">
                                    <?= !empty($imobiliaria['updated_at']) ? e(date('d/m/Y H:i', strtotime((string) $imobiliaria['updated_at']))) : '—' ?>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <a href="/admin/bi/edit?imobiliaria_id=<?= (int) $imobiliaria['id'] ?>" class="inline-flex rounded-xl bg-lime-600 px-4 py-2 text-xs font-bold text-white hover:bg-lime-700">
                                        <?= $imobiliaria['has_kpi'] ? 'Editar Dashboard' : 'Cadastrar Dashboard' ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
