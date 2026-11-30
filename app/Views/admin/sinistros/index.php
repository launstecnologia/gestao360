<?php
$pageTitle = 'Sinistros';
$currentPage = 'admin-sinistros';
$produto = $produto ?? 'incendio';
$modulo = $modulo ?? null;
$modulos = $modulos ?? [];
$pagina = $pagina ?? ['intro' => ''];
$sinistros = $sinistros ?? [];
$titulos = $titulos ?? [];
$orientacoes = $orientacoes ?? [];
$publicos = is_array($modulo) ? ($modulo['publicos'] ?? []) : [];
$layout = (string) ($modulo['layout'] ?? 'sinistro');
$icones = \App\Models\SinistroModel::ICONES;
$cores = \App\Models\SinistroModel::CORES;
$corLabel = ['rose' => 'Rosa', 'violet' => 'Violeta', 'amber' => 'Âmbar', 'sky' => 'Azul', 'emerald' => 'Verde', 'slate' => 'Cinza'];
$corDot = [
    'rose' => 'bg-rose-500',
    'violet' => 'bg-violet-500',
    'amber' => 'bg-amber-500',
    'sky' => 'bg-sky-500',
    'emerald' => 'bg-emerald-500',
    'slate' => 'bg-slate-400',
];
$field = 'mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#7c9e30]/30 focus:border-[#7c9e30]';
$label = 'block text-xs font-semibold uppercase tracking-wide text-slate-500';
$statusCls = static fn (string $s): string => match ($s) {
    'indenizado', 'resgatado' => 'bg-emerald-50 text-emerald-700',
    'cancelado' => 'bg-slate-100 text-slate-600',
    default => 'bg-amber-50 text-amber-800',
};
ob_start();
?>
<style>
    .kss-sin-admin summary { list-style: none; }
    .kss-sin-admin summary::-webkit-details-marker { display: none; }
</style>
<div class="kss-sin-admin space-y-5">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#7c9e30]">Administração</p>
            <h3 class="mt-1 text-2xl font-semibold text-slate-900">Sinistros</h3>
            <p class="mt-1 text-sm text-slate-500">Módulos, orientações e registros que a imobiliária vê no portal.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="/dashboard/sinistros<?= $produto !== '' ? '?produto=' . e($produto) : '' ?>" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                <i class="fas fa-eye text-slate-400"></i> Ver no portal
            </a>
            <?php if ($layout === 'titulo'): ?>
                <a href="/admin/sinistros/form?tipo=titulo" class="inline-flex items-center gap-2 rounded-xl bg-[#7c9e30] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#6d8b28]">
                    <i class="fas fa-plus"></i> Novo título
                </a>
            <?php else: ?>
                <a href="/admin/sinistros/form?produto=<?= e($produto) ?>" class="inline-flex items-center gap-2 rounded-xl bg-[#7c9e30] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#6d8b28]">
                    <i class="fas fa-plus"></i> Novo sinistro
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="flex gap-2 overflow-x-auto pb-1">
        <?php foreach ($modulos as $item): ?>
            <?php $ativo = $produto === $item['slug']; ?>
            <a href="/admin/sinistros?produto=<?= e((string) $item['slug']) ?>"
               class="inline-flex shrink-0 items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition <?= $ativo ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300' ?>">
                <i class="fas <?= e((string) ($item['icone'] ?? 'fa-folder')) ?> text-xs <?= $ativo ? 'text-[#c5d98a]' : 'text-slate-400' ?>"></i>
                <?= e((string) $item['nome']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="grid gap-3 lg:grid-cols-3">
        <details class="rounded-2xl border border-slate-200 bg-white">
            <summary class="flex cursor-pointer items-center justify-between gap-3 px-5 py-4">
                <span>
                    <span class="block text-sm font-semibold text-slate-900">Texto de abertura</span>
                    <span class="block text-xs text-slate-500">O parágrafo antes dos cards</span>
                </span>
                <i class="fas fa-chevron-down text-xs text-slate-400"></i>
            </summary>
            <form method="post" action="/admin/sinistros/pagina" class="space-y-3 border-t border-slate-100 px-5 py-4">
                <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">
                <input type="hidden" name="produto" value="<?= e($produto) ?>">
                <textarea name="intro" rows="7" class="kss-editor <?= e($field) ?>" data-editor-height="220"><?= e((string) ($pagina['intro'] ?? '')) ?></textarea>
                <p class="text-xs text-slate-400">Negrito, listas e fotos pelo botão de imagem.</p>
                <button class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Salvar texto</button>
            </form>
        </details>

        <?php if ($modulo): ?>
        <details class="rounded-2xl border border-slate-200 bg-white">
            <summary class="flex cursor-pointer items-center justify-between gap-3 px-5 py-4">
                <span class="min-w-0">
                    <span class="flex items-center gap-2 text-sm font-semibold text-slate-900">
                        <span class="h-2 w-2 rounded-full <?= e($corDot[$modulo['cor'] ?? ''] ?? 'bg-slate-400') ?>"></span>
                        Este módulo
                    </span>
                    <span class="block truncate text-xs text-slate-500"><?= e((string) $modulo['nome']) ?></span>
                </span>
                <i class="fas fa-chevron-down text-xs text-slate-400"></i>
            </summary>
            <form method="post" action="/admin/sinistros/modulo" class="space-y-3 border-t border-slate-100 px-5 py-4">
                <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">
                <input type="hidden" name="id" value="<?= (int) $modulo['id'] ?>">
                <input type="hidden" name="produto" value="<?= e($produto) ?>">
                <label class="<?= e($label) ?>">Nome<input name="nome" required value="<?= e((string) $modulo['nome']) ?>" class="<?= e($field) ?>"></label>
                <label class="<?= e($label) ?>">Resumo do card<input name="resumo" value="<?= e((string) $modulo['resumo']) ?>" class="<?= e($field) ?>"></label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="<?= e($label) ?>">Ícone
                        <select name="icone" class="<?= e($field) ?>">
                            <?php foreach ($icones as $icone => $rotulo): ?>
                                <option value="<?= e($icone) ?>" <?= ($modulo['icone'] ?? '') === $icone ? 'selected' : '' ?>><?= e($rotulo) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label class="<?= e($label) ?>">Cor
                        <select name="cor" class="<?= e($field) ?>">
                            <?php foreach ($cores as $cor): ?>
                                <option value="<?= e($cor) ?>" <?= ($modulo['cor'] ?? '') === $cor ? 'selected' : '' ?>><?= e($corLabel[$cor] ?? $cor) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                </div>
                <div class="space-y-2">
                    <p class="<?= e($label) ?>">Públicos</p>
                    <?php foreach ($publicos as $publico): ?>
                        <div class="flex gap-2">
                            <input type="hidden" name="publico_slug[]" value="<?= e((string) ($publico['slug'] ?? '')) ?>">
                            <input name="publico_label[]" value="<?= e((string) ($publico['label'] ?? '')) ?>" class="<?= e($field) ?> mt-0" placeholder="Nome do público">
                        </div>
                    <?php endforeach; ?>
                    <textarea name="publico_novo" rows="2" class="<?= e($field) ?>" placeholder="Novo público, um por linha"></textarea>
                </div>
                <div class="flex items-center justify-between gap-3 pt-1">
                    <button class="rounded-xl bg-[#7c9e30] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#6d8b28]">Salvar módulo</button>
                    <?php if (empty($modulo['protegido'])): ?>
                        <button form="excluir-modulo" class="text-xs font-semibold text-rose-700">Excluir</button>
                    <?php endif; ?>
                </div>
            </form>
            <?php if (empty($modulo['protegido'])): ?>
                <form id="excluir-modulo" method="post" action="/admin/sinistros/modulo/delete" class="hidden" onsubmit="return confirm('Excluir este módulo e os registros dele?');">
                    <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">
                    <input type="hidden" name="id" value="<?= (int) $modulo['id'] ?>">
                </form>
            <?php endif; ?>
        </details>
        <?php endif; ?>

        <details class="rounded-2xl border border-slate-200 bg-white">
            <summary class="flex cursor-pointer items-center justify-between gap-3 px-5 py-4">
                <span>
                    <span class="block text-sm font-semibold text-slate-900">Novo módulo</span>
                    <span class="block text-xs text-slate-500">Orientações e acompanhamento</span>
                </span>
                <i class="fas fa-chevron-down text-xs text-slate-400"></i>
            </summary>
            <form method="post" action="/admin/sinistros/modulo" class="space-y-3 border-t border-slate-100 px-5 py-4">
                <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">
                <input type="hidden" name="produto" value="<?= e($produto) ?>">
                <label class="<?= e($label) ?>">Nome<input name="nome" required class="<?= e($field) ?>" placeholder="Ex.: Seguro fiança"></label>
                <label class="<?= e($label) ?>">Resumo do card<input name="resumo" class="<?= e($field) ?>" placeholder="Texto curto do card"></label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="<?= e($label) ?>">Ícone
                        <select name="icone" class="<?= e($field) ?>">
                            <?php foreach ($icones as $icone => $rotulo): ?>
                                <option value="<?= e($icone) ?>"><?= e($rotulo) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label class="<?= e($label) ?>">Cor
                        <select name="cor" class="<?= e($field) ?>">
                            <?php foreach ($cores as $cor): ?>
                                <option value="<?= e($cor) ?>"><?= e($corLabel[$cor] ?? $cor) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                </div>
                <label class="<?= e($label) ?>">Públicos
                    <textarea name="publico_novo" rows="3" class="<?= e($field) ?>">Imobiliária
Inquilinos</textarea>
                </label>
                <button class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Criar módulo</button>
            </form>
        </details>
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
        <div class="mb-4">
            <h4 class="text-base font-semibold text-slate-900">Orientações</h4>
            <p class="mt-0.5 text-sm text-slate-500">Um texto por público, e outras orientações avulsas. O PDF continua opcional; fotos entram pelo editor.</p>
        </div>
        <?php
        $slugsPublico = array_map(static fn ($publico): string => (string) ($publico['slug'] ?? ''), $publicos);
        $extras = [];
        foreach ($orientacoes[$produto] ?? [] as $slug => $item) {
            if (!in_array((string) $slug, $slugsPublico, true)) {
                $extras[] = $item;
            }
        }
        ?>
        <?php if ($publicos === []): ?>
            <p class="rounded-xl bg-slate-50 px-4 py-6 text-center text-sm text-slate-400">Este módulo ainda não tem públicos.</p>
        <?php else: ?>
            <div class="grid gap-4 xl:grid-cols-<?= min(3, max(1, count($publicos))) ?>">
                <?php foreach ($publicos as $publico): ?>
                    <?php
                    $publicoSlug = (string) ($publico['slug'] ?? '');
                    $atual = $orientacoes[$produto][$publicoSlug] ?? [];
                    ?>
                    <form method="post" action="/admin/sinistros/orientacao" enctype="multipart/form-data" class="flex flex-col gap-3 rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                        <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">
                        <input type="hidden" name="produto" value="<?= e($produto) ?>">
                        <input type="hidden" name="publico" value="<?= e($publicoSlug) ?>">
                        <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-slate-400"><?= e((string) ($publico['label'] ?? $publicoSlug)) ?></p>
                        <input type="text" name="titulo" value="<?= e((string) ($atual['titulo'] ?? 'Orientações')) ?>" class="<?= e($field) ?> mt-0 bg-white" placeholder="Título">
                        <textarea name="corpo" rows="8" class="kss-editor <?= e($field) ?> mt-0 min-h-[10rem] bg-white" data-editor-height="280" placeholder="Texto da orientação"><?= e((string) ($atual['corpo'] ?? '')) ?></textarea>
                        <label class="block text-xs text-slate-500">
                            PDF
                            <input type="file" name="arquivo" accept="application/pdf,.pdf" class="mt-1 block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-white file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-slate-700">
                        </label>
                        <?php if (!empty($atual['arquivo_nome'])): ?>
                            <a href="/dashboard/sinistros/arquivo?produto=<?= e($produto) ?>&publico=<?= e($publicoSlug) ?>" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#5e7a22]">
                                <i class="fas fa-file-pdf"></i> <?= e((string) $atual['arquivo_nome']) ?>
                            </a>
                        <?php endif; ?>
                        <button class="mt-auto rounded-xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800">Salvar orientação</button>
                    </form>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($extras !== []): ?>
            <div class="mt-4 grid gap-4 xl:grid-cols-2">
                <?php foreach ($extras as $atual): ?>
                    <form method="post" action="/admin/sinistros/orientacao" enctype="multipart/form-data" class="flex flex-col gap-3 rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                        <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">
                        <input type="hidden" name="produto" value="<?= e($produto) ?>">
                        <input type="hidden" name="publico" value="<?= e((string) ($atual['publico'] ?? '')) ?>">
                        <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-slate-400">Orientação extra</p>
                        <input type="text" name="titulo" value="<?= e((string) ($atual['titulo'] ?? 'Orientações')) ?>" class="<?= e($field) ?> mt-0 bg-white" placeholder="Título">
                        <textarea name="corpo" rows="6" class="kss-editor <?= e($field) ?> mt-0 min-h-[8rem] bg-white" data-editor-height="220" placeholder="Texto da orientação"><?= e((string) ($atual['corpo'] ?? '')) ?></textarea>
                        <label class="block text-xs text-slate-500">
                            PDF
                            <input type="file" name="arquivo" accept="application/pdf,.pdf" class="mt-1 block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-white file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-slate-700">
                        </label>
                        <?php if (!empty($atual['arquivo_nome'])): ?>
                            <a href="/dashboard/sinistros/arquivo?produto=<?= e($produto) ?>&publico=<?= e((string) ($atual['publico'] ?? '')) ?>" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#5e7a22]">
                                <i class="fas fa-file-pdf"></i> <?= e((string) $atual['arquivo_nome']) ?>
                            </a>
                        <?php endif; ?>
                        <div class="mt-auto flex items-center justify-between gap-2">
                            <button class="rounded-xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800">Salvar</button>
                            <button type="submit" form="excluir-orientacao-<?= (int) ($atual['id'] ?? 0) ?>" class="text-xs font-semibold text-rose-700 hover:text-rose-900">Excluir</button>
                        </div>
                    </form>
                    <form id="excluir-orientacao-<?= (int) ($atual['id'] ?? 0) ?>" method="post" action="/admin/sinistros/orientacao/delete" class="hidden" onsubmit="return confirm('Excluir esta orientação?');">
                        <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">
                        <input type="hidden" name="produto" value="<?= e($produto) ?>">
                        <input type="hidden" name="id" value="<?= (int) ($atual['id'] ?? 0) ?>">
                    </form>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="/admin/sinistros/orientacao/nova" enctype="multipart/form-data" class="mt-4 grid gap-3 rounded-2xl border border-dashed border-slate-200 bg-white p-4 sm:grid-cols-2">
            <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">
            <input type="hidden" name="produto" value="<?= e($produto) ?>">
            <p class="sm:col-span-2 text-sm font-semibold text-slate-800">Nova orientação</p>
            <input type="text" name="titulo" class="<?= e($field) ?> mt-0" placeholder="Título">
            <label class="block text-xs text-slate-500">
                PDF
                <input type="file" name="arquivo" accept="application/pdf,.pdf" class="mt-1 block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-slate-700">
            </label>
            <textarea name="corpo" rows="4" class="kss-editor <?= e($field) ?> mt-0 sm:col-span-2" data-editor-height="200" placeholder="Texto da orientação"></textarea>
            <button class="sm:col-span-2 w-fit rounded-xl bg-[#7c9e30] px-4 py-2 text-sm font-semibold text-white hover:bg-[#6b8a28]">Adicionar orientação</button>
        </form>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="border-b border-slate-100 px-5 py-4">
            <h4 class="text-base font-semibold text-slate-900"><?= $layout === 'titulo' ? 'Títulos' : 'Acompanhamento' ?></h4>
            <p class="mt-0.5 text-sm text-slate-500"><?= $layout === 'titulo' ? 'Cancelados e resgatados deste módulo.' : 'Sinistros lançados neste módulo.' ?></p>
        </div>
        <div class="overflow-x-auto">
            <?php if ($layout === 'titulo'): ?>
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-400">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Status</th>
                            <th class="px-5 py-3 text-left font-semibold">Contrato</th>
                            <th class="px-5 py-3 text-left font-semibold">Valor</th>
                            <th class="px-5 py-3 text-left font-semibold">Beneficiário</th>
                            <th class="px-5 py-3 text-right font-semibold">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if ($titulos === []): ?>
                            <tr><td colspan="5" class="px-5 py-10 text-center text-slate-400">Nenhum título cadastrado.</td></tr>
                        <?php else: ?>
                            <?php foreach ($titulos as $row): ?>
                                <tr class="hover:bg-slate-50/80">
                                    <td class="px-5 py-3"><span class="rounded-full px-2.5 py-1 text-xs font-semibold <?= e($statusCls((string) $row['status'])) ?>"><?= e(ucfirst((string) $row['status'])) ?></span></td>
                                    <td class="px-5 py-3 font-semibold text-slate-900"><?= e((string) $row['contrato_ksi']) ?></td>
                                    <td class="px-5 py-3">R$ <?= e(number_format((float) $row['valor'], 2, ',', '.')) ?></td>
                                    <td class="px-5 py-3 text-slate-600"><?= e((string) $row['beneficiario']) ?></td>
                                    <td class="px-5 py-3 text-right">
                                        <a href="/admin/sinistros/form?tipo=titulo&id=<?= (int) $row['id'] ?>" class="text-xs font-semibold text-slate-700 hover:text-slate-900">Editar</a>
                                        <form method="post" action="/admin/sinistros/delete" class="inline" onsubmit="return confirm('Excluir?');">
                                            <input type="hidden" name="_csrf" value="<?= e((string) $_SESSION['_csrf']) ?>">
                                            <input type="hidden" name="tipo" value="titulo">
                                            <input type="hidden" name="produto" value="<?= e($produto) ?>">
                                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                            <button class="ml-3 text-xs font-semibold text-rose-700">Excluir</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-400">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Status</th>
                            <th class="px-5 py-3 text-left font-semibold">Contrato</th>
                            <th class="px-5 py-3 text-left font-semibold">Inquilino</th>
                            <th class="px-5 py-3 text-left font-semibold">Cobertura</th>
                            <th class="px-5 py-3 text-right font-semibold">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if ($sinistros === []): ?>
                            <tr><td colspan="5" class="px-5 py-10 text-center text-slate-400">Nenhum sinistro cadastrado.</td></tr>
                        <?php else: ?>
                            <?php foreach ($sinistros as $row): ?>
                                <tr class="hover:bg-slate-50/80">
                                    <td class="px-5 py-3"><span class="rounded-full px-2.5 py-1 text-xs font-semibold <?= e($statusCls((string) $row['status'])) ?>"><?= e(ucfirst((string) $row['status'])) ?></span></td>
                                    <td class="px-5 py-3 font-semibold text-slate-900"><?= e((string) $row['contrato_ksi']) ?></td>
                                    <td class="px-5 py-3 text-slate-600"><?= e((string) $row['inquilino']) ?></td>
                                    <td class="px-5 py-3 text-slate-600"><?= e((string) $row['cobertura']) ?></td>
                                    <td class="px-5 py-3 text-right">
                                        <a href="/admin/sinistros/form?id=<?= (int) $row['id'] ?>" class="text-xs font-semibold text-slate-700 hover:text-slate-900">Editar</a>
                                        <form method="post" action="/admin/sinistros/delete" class="inline" onsubmit="return confirm('Excluir?');">
                                            <input type="hidden" name="_csrf" value="<?= e((string) $_SESSION['_csrf']) ?>">
                                            <input type="hidden" name="tipo" value="sinistro">
                                            <input type="hidden" name="produto" value="<?= e($produto) ?>">
                                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                            <button class="ml-3 text-xs font-semibold text-rose-700">Excluir</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </section>
</div>
<?php require __DIR__ . '/../../partials/rich-editor.php'; ?>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
