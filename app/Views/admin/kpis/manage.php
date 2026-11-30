<?php
$pageTitle = 'Dashboard — ' . (string) ($imobiliaria['name'] ?? '');
$currentPage = 'admin-bi';
$months = $months ?? [];
$imobiliariaId = (int) ($imobiliaria['id'] ?? 0);
ob_start();
?>
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="/admin/bi" class="inline-flex items-center gap-2 text-sm font-semibold text-stone-600 hover:text-stone-900">
            <i class="fas fa-arrow-left"></i> Voltar para listagem
        </a>
        <div class="flex flex-wrap items-center gap-2">
            <a href="/dashboard/bi?imobiliaria_id=<?= $imobiliariaId ?>"
               class="inline-flex rounded-xl border border-stone-300 bg-white px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50">
                Ver nos relatórios
            </a>
            <a href="/admin/bi/importar"
               class="inline-flex items-center gap-2 rounded-xl border border-lime-300 bg-lime-50 px-4 py-2 text-sm font-bold text-lime-800 hover:bg-lime-100">
                <i class="fas fa-file-excel"></i>
                Importar planilha
            </a>
            <a href="/admin/bi/edit?imobiliaria_id=<?= $imobiliariaId ?>&month=new"
               class="inline-flex items-center gap-2 rounded-xl bg-lime-600 px-4 py-2 text-sm font-bold text-white hover:bg-lime-700">
                <i class="fas fa-plus"></i>
                Adicionar mês
            </a>
        </div>
    </div>

    <?php if (!empty($error)): ?>
        <div class="rounded-xl bg-red-50 border border-red-200 p-4 text-red-800 text-sm font-semibold"><?= e((string) $error) ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="rounded-xl bg-lime-50 border border-lime-200 p-4 text-lime-800 text-sm font-semibold"><?= e((string) $success) ?></div>
    <?php endif; ?>

    <section class="rounded-lg bg-white border border-stone-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-stone-100">
            <h2 class="text-lg font-black text-stone-900">Meses do relatório</h2>
            <p class="text-sm text-stone-500 mt-0.5">
                Gerencie os meses cadastrados para <?= e((string) ($imobiliaria['name'] ?? '')) ?>.
            </p>
        </div>

        <?php if ($months === []): ?>
            <div class="px-5 py-12 text-center text-stone-500">
                <i class="fas fa-calendar-alt text-3xl text-stone-300 mb-3 block"></i>
                <p class="font-semibold text-stone-700">Nenhum mês cadastrado</p>
                <p class="text-sm mt-1">Clique em <strong>Adicionar mês</strong> para criar o primeiro relatório.</p>
            </div>
        <?php else: ?>
            <ul class="divide-y divide-stone-100">
                <?php foreach ($months as $month): ?>
                    <?php
                    $ref = (string) ($month['ref_month'] ?? '');
                    $label = (string) ($month['label'] ?? $ref);
                    $imoveis = (int) ($month['imoveis_ativos'] ?? 0);
                    $totalSol = (int) ($month['solicitacoes_total'] ?? 0);
                    ?>
                    <li class="px-5 py-4 flex flex-wrap items-center justify-between gap-3 hover:bg-stone-50">
                        <div class="min-w-0">
                            <p class="font-semibold text-stone-900"><?= e($label) ?></p>
                            <p class="text-xs text-stone-500 mt-0.5">
                                <?= number_format($imoveis, 0, ',', '.') ?> imóveis ·
                                <?= number_format($totalSol, 0, ',', '.') ?> solicitações
                                <span class="text-stone-400">(<?= e($ref) ?>)</span>
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="/admin/bi/edit?imobiliaria_id=<?= $imobiliariaId ?>&month=<?= e(urlencode($ref)) ?>"
                               class="inline-flex items-center gap-1.5 rounded-xl border border-stone-300 bg-white px-3 py-2 text-xs font-bold text-stone-700 hover:bg-stone-50">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <form method="post" action="/admin/bi/delete-month"
                                  onsubmit="return confirm('Excluir o relatório de <?= e($label) ?>? Esta ação não pode ser desfeita.');">
                                <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">
                                <input type="hidden" name="imobiliaria_id" value="<?= $imobiliariaId ?>">
                                <input type="hidden" name="ref_month" value="<?= e($ref) ?>">
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-bold text-red-700 hover:bg-red-100">
                                    <i class="fas fa-trash"></i> Excluir
                                </button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
