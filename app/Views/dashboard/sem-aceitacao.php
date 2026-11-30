<?php
$pageTitle = 'Contratos sem aceitação';
$currentPage = 'relatorios';
$contratos = $contratos ?? [];
$selectedImobiliariaId = isset($selectedImobiliariaId) ? (int) $selectedImobiliariaId : 0;
$selectedTipo = $selectedTipo ?? null;
$selectedNotificado = $selectedNotificado ?? null;
$searchQ = (string) ($searchQ ?? '');
$showImobiliariaColumn = !empty($showImobiliariaColumn);
$colspan = $showImobiliariaColumn ? 7 : 6;

$biBack = '/dashboard/bi' . ($selectedImobiliariaId > 0 ? '?imobiliaria_id=' . $selectedImobiliariaId : '');

$baseQuery = [];
if ($selectedImobiliariaId > 0) {
    $baseQuery['imobiliaria_id'] = $selectedImobiliariaId;
}
if ($searchQ !== '') {
    $baseQuery['q'] = $searchQ;
}

$filterUrl = static function (array $extra) use ($baseQuery): string {
    $query = $baseQuery;
    foreach ($extra as $key => $value) {
        if ($value === null || $value === '') {
            unset($query[$key]);
            continue;
        }
        $query[$key] = $value;
    }
    $qs = http_build_query($query);

    return '/dashboard/sem-aceitacao' . ($qs !== '' ? '?' . $qs : '');
};

$chipCls = static function (bool $active): string {
    return $active
        ? 'rounded-full bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white'
        : 'rounded-full bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50';
};

$filtroLabel = 'Todos os contratos';
if ($selectedTipo === 'residencial') {
    $filtroLabel = 'Residencial';
} elseif ($selectedTipo === 'comercial') {
    $filtroLabel = 'Comercial';
} elseif ($selectedNotificado === true) {
    $filtroLabel = 'Com notificação KSS';
} elseif ($selectedNotificado === false) {
    $filtroLabel = 'Sem notificação';
}

ob_start();
?>
<div class="space-y-6">
    <div>
        <a href="<?= e($biBack) ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-slate-900">
            <i class="fas fa-arrow-left"></i> Voltar ao BI
        </a>
        <h3 class="mt-3 text-2xl font-semibold text-gray-900">Contratos sem aceitação</h3>
        <p class="mt-1 text-sm text-gray-500">
            Relação detalhada dos contratos classificados como sem aceitação.
            Filtro atual: <strong class="text-slate-700"><?= e($filtroLabel) ?></strong>
            · <?= count($contratos) ?> contrato<?= count($contratos) === 1 ? '' : 's' ?>.
        </p>
    </div>

    <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?= e($filterUrl(['tipo' => null, 'notificado' => null])) ?>" class="<?= $chipCls($selectedTipo === null && $selectedNotificado === null) ?>">Todos</a>
            <a href="<?= e($filterUrl(['tipo' => 'residencial', 'notificado' => null])) ?>" class="<?= $chipCls($selectedTipo === 'residencial') ?>">Residencial</a>
            <a href="<?= e($filterUrl(['tipo' => 'comercial', 'notificado' => null])) ?>" class="<?= $chipCls($selectedTipo === 'comercial') ?>">Comercial</a>
            <a href="<?= e($filterUrl(['tipo' => null, 'notificado' => '1'])) ?>" class="<?= $chipCls($selectedNotificado === true) ?>">Com notificação KSS</a>
            <a href="<?= e($filterUrl(['tipo' => null, 'notificado' => '0'])) ?>" class="<?= $chipCls($selectedNotificado === false) ?>">Sem notificação</a>
        </div>
        <form method="get" action="/dashboard/sem-aceitacao" class="flex flex-col sm:flex-row sm:items-center gap-2 w-full lg:w-auto">
            <?php if ($selectedImobiliariaId > 0): ?>
                <input type="hidden" name="imobiliaria_id" value="<?= $selectedImobiliariaId ?>">
            <?php endif; ?>
            <?php if (is_string($selectedTipo) && $selectedTipo !== ''): ?>
                <input type="hidden" name="tipo" value="<?= e($selectedTipo) ?>">
            <?php endif; ?>
            <?php if ($selectedNotificado === true): ?>
                <input type="hidden" name="notificado" value="1">
            <?php elseif ($selectedNotificado === false): ?>
                <input type="hidden" name="notificado" value="0">
            <?php endif; ?>
            <label class="sr-only" for="sem-aceitacao-q">Buscar contrato</label>
            <input id="sem-aceitacao-q" type="search" name="q" value="<?= e($searchQ) ?>"
                   placeholder="Buscar contrato, inquilino ou endereço"
                   class="w-full sm:w-64 min-w-0 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 focus:border-rose-300 focus:outline-none focus:ring-2 focus:ring-rose-200">
            <button type="submit" class="w-full sm:w-auto rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Buscar</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[11px] tracking-wide">
                    <tr>
                        <th class="text-left px-5 py-3 font-semibold">Contrato KSI</th>
                        <?php if ($showImobiliariaColumn): ?>
                            <th class="text-left px-5 py-3 font-semibold">Imobiliária</th>
                        <?php endif; ?>
                        <th class="text-left px-5 py-3 font-semibold">Inquilino</th>
                        <th class="text-left px-5 py-3 font-semibold">Endereço</th>
                        <th class="text-left px-5 py-3 font-semibold">Tipo</th>
                        <th class="text-left px-5 py-3 font-semibold">Notificação KSS</th>
                        <th class="text-left px-5 py-3 font-semibold">Observações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if ($contratos === []): ?>
                        <tr>
                            <td colspan="<?= $colspan ?>" class="px-5 py-10 text-center text-slate-400">
                                Nenhum contrato sem aceitação encontrado neste recorte.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($contratos as $row): ?>
                            <tr class="hover:bg-slate-50/80">
                                <td class="px-5 py-3 font-semibold text-slate-900"><?= e((string) $row['contrato_ksi']) ?></td>
                                <?php if ($showImobiliariaColumn): ?>
                                    <td class="px-5 py-3 text-slate-600"><?= e((string) ($row['imobiliaria_nome'] ?? '—')) ?></td>
                                <?php endif; ?>
                                <td class="px-5 py-3"><?= e((string) $row['inquilino']) ?></td>
                                <td class="px-5 py-3 text-slate-500"><?= e((string) $row['endereco']) ?></td>
                                <td class="px-5 py-3"><?= e(ucfirst((string) $row['tipo'])) ?></td>
                                <td class="px-5 py-3">
                                    <?php if (!empty($row['notificado'])): ?>
                                        <span class="px-2.5 py-1 rounded-full bg-orange-50 text-orange-700 text-xs font-semibold">Comunicado</span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">Pendente</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-3 text-slate-500"><?= e((string) ($row['observacoes'] ?? '—')) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
