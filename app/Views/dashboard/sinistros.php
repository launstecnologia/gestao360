<?php
$pageTitle = 'Sinistros';
$currentPage = 'sinistros';
$isAdmin = !empty($isAdmin);
ob_start();
?>
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-rose-600">KSS</p>
            <h3 class="mt-1 text-2xl font-semibold text-gray-900">Sinistros</h3>
            <p class="mt-1 text-sm text-gray-500">Orientações e acompanhamento por módulo.</p>
        </div>
        <?php if ($isAdmin): ?>
            <a href="/admin/sinistros" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Gerenciar</a>
        <?php endif; ?>
    </div>
    <?php require __DIR__ . '/partials/sinistros-conteudo.php'; ?>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
