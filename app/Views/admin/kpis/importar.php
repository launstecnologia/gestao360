<?php
$pageTitle = 'Importar planilha';
$currentPage = 'admin-planilha';
$relatorio = $relatorio ?? null;
$gruposLabel = [
    'bi' => 'BI',
    'garantia' => 'Garantias',
    'contrato' => 'Sem aceitação',
    'sinistro' => 'Sinistros',
];
ob_start();
?>
<div class="max-w-5xl space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <a href="/admin/bi" class="text-sm font-semibold text-stone-600"><i class="fas fa-arrow-left"></i> Voltar ao BI</a>
            <h3 class="mt-2 text-xl font-semibold text-stone-900">Importar planilha</h3>
            <p class="mt-1 text-sm text-stone-500">O arquivo grava o mês de BI, os lançamentos de garantias e os contratos sem aceitação.</p>
        </div>
        <a href="/admin/bi/importar/modelo" class="inline-flex items-center justify-center gap-2 rounded-xl border border-stone-200 bg-white px-4 py-2.5 text-sm font-bold text-stone-700 hover:bg-stone-50">
            <i class="fas fa-download"></i> Baixar modelo
        </a>
    </div>

    <form method="post" action="/admin/bi/importar" enctype="multipart/form-data" class="rounded-2xl bg-white border border-stone-200 p-5">
        <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <label class="block flex-1 text-sm font-semibold text-stone-700">
                Arquivo .xlsx
                <input type="file" name="planilha" accept=".xlsx,.csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required
                       class="mt-1 block w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-white file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-stone-700">
            </label>
            <button class="rounded-xl bg-lime-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-lime-700">Importar</button>
        </div>
    </form>

    <?php if (is_array($relatorio)): ?>
        <section class="rounded-2xl border border-lime-200 bg-lime-50 p-5">
            <h4 class="text-sm font-bold text-lime-900">Última importação</h4>
            <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4">
                <div class="rounded-xl bg-white px-3 py-2">
                    <p class="text-xs font-semibold uppercase tracking-wide text-stone-400">BI</p>
                    <p class="text-lg font-bold text-stone-900"><?= (int) ($relatorio['bi'] ?? 0) ?></p>
                </div>
                <div class="rounded-xl bg-white px-3 py-2">
                    <p class="text-xs font-semibold uppercase tracking-wide text-stone-400">Garantias</p>
                    <p class="text-lg font-bold text-stone-900"><?= (int) ($relatorio['garantias'] ?? 0) ?></p>
                </div>
                <div class="rounded-xl bg-white px-3 py-2">
                    <p class="text-xs font-semibold uppercase tracking-wide text-stone-400">Contratos</p>
                    <p class="text-lg font-bold text-stone-900"><?= (int) ($relatorio['contratos'] ?? 0) ?></p>
                </div>
                <div class="rounded-xl bg-white px-3 py-2">
                    <p class="text-xs font-semibold uppercase tracking-wide text-stone-400">Sinistros</p>
                    <p class="text-lg font-bold text-stone-900"><?= (int) ($relatorio['sinistros'] ?? 0) ?></p>
                </div>
            </div>
            <?php if (!empty($relatorio['imobiliarias'])): ?>
                <p class="mt-3 text-sm text-stone-700">Imobiliárias: <?= e(implode(', ', $relatorio['imobiliarias'])) ?></p>
            <?php endif; ?>
            <?php foreach (($relatorio['avisos'] ?? []) as $aviso): ?>
                <p class="mt-2 text-sm text-amber-800"><?= e((string) $aviso) ?></p>
            <?php endforeach; ?>
            <?php foreach (($relatorio['erros'] ?? []) as $erro): ?>
                <p class="mt-2 text-sm text-red-700"><?= e((string) $erro) ?></p>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <section class="space-y-3">
        <div>
            <h4 class="text-lg font-semibold text-stone-900">Envios</h4>
            <p class="mt-1 text-sm text-stone-500">Cada planilha fica registrada. Reverter desfaz só aquele arquivo.</p>
        </div>

        <?php if (($envios ?? []) === []): ?>
            <p class="rounded-2xl border border-dashed border-stone-200 bg-white px-6 py-10 text-center text-sm text-stone-400">Nenhuma planilha enviada ainda.</p>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($envios as $envio): ?>
                    <?php
                    $revertido = !empty($envio['reverted_at']);
                    $grupos = ['bi' => [], 'garantia' => [], 'contrato' => [], 'sinistro' => []];
                    foreach ($envio['itens'] ?? [] as $item) {
                        $tipo = (string) ($item['tipo'] ?? '');
                        if (!isset($grupos[$tipo])) {
                            continue;
                        }
                        $resumo = trim((string) ($item['resumo'] ?? ''));
                        if ($resumo !== '') {
                            $grupos[$tipo][] = $resumo;
                        }
                    }
                    ?>
                    <article class="overflow-hidden rounded-2xl border bg-white <?= $revertido ? 'border-amber-200' : 'border-stone-200' ?>">
                        <div class="flex flex-col gap-3 border-b px-5 py-4 sm:flex-row sm:items-center sm:justify-between <?= $revertido ? 'border-amber-100 bg-amber-50' : 'border-stone-100' ?>">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="truncate font-semibold text-stone-900"><?= e((string) $envio['arquivo']) ?></p>
                                    <?php if ($revertido): ?>
                                        <span class="rounded-full bg-amber-200 px-2.5 py-0.5 text-xs font-bold uppercase tracking-wide text-amber-900">Revertido</span>
                                    <?php else: ?>
                                        <span class="rounded-full bg-lime-100 px-2.5 py-0.5 text-xs font-bold uppercase tracking-wide text-lime-800">Ativo</span>
                                    <?php endif; ?>
                                </div>
                                <p class="mt-1 text-xs text-stone-500">
                                    Enviado em <?= e(date('d/m/Y H:i', strtotime((string) $envio['created_at']))) ?>
                                    <?php if ($revertido): ?>
                                        · Revertido em <?= e(date('d/m/Y H:i', strtotime((string) $envio['reverted_at']))) ?>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <?php if (!$revertido): ?>
                                <form method="post" action="/admin/bi/importar/reverter" onsubmit="return confirm('Reverter este envio? Os dados desta planilha serão desfeitos.');">
                                    <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $envio['id'] ?>">
                                    <button class="rounded-xl border border-red-200 bg-white px-4 py-2 text-sm font-bold text-red-700 hover:bg-red-50">Reverter</button>
                                </form>
                            <?php endif; ?>
                        </div>

                        <div class="grid gap-px bg-stone-100 sm:grid-cols-2 lg:grid-cols-4">
                            <?php foreach ($gruposLabel as $tipo => $label): ?>
                                <?php $linhas = $grupos[$tipo]; ?>
                                <div class="bg-white px-5 py-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-xs font-bold uppercase tracking-wide text-stone-400"><?= e($label) ?></p>
                                        <span class="text-xs font-semibold text-stone-500"><?= count($linhas) ?></span>
                                    </div>
                                    <?php if ($linhas === []): ?>
                                        <p class="mt-2 text-sm text-stone-300">Nenhum</p>
                                    <?php else: ?>
                                        <ul class="mt-2 space-y-1.5 text-sm <?= $revertido ? 'text-stone-400' : 'text-stone-700' ?>">
                                            <?php foreach ($linhas as $linha): ?>
                                                <li><?= e($linha) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
