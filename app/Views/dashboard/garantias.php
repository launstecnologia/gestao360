<?php
$pageTitle = 'Garantias';
$currentPage = 'garantias';
ob_start();
?>
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-blue-600">KSS Indicadores</p>
            <h3 class="mt-1 text-2xl font-semibold text-gray-900">Dashboard de garantias</h3>
        </div>
        <?php if (!empty($isAdmin)): ?>
            <a href="/admin/garantias" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Lançamentos já gravados</a>
        <?php endif; ?>
    </div>
    <?php require __DIR__ . '/partials/garantias-em-desenvolvimento.php'; ?>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
