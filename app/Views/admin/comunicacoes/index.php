<?php
$pageTitle = 'Comunicados para inquilinos';
$currentPage = 'admin-comunicacoes';
$itens = $itens ?? [];
ob_start();
?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-stone-600">Logado como <span class="font-semibold text-stone-800"><?= e((string) ($authUser['login'] ?? '')) ?></span></p>
        <div class="flex flex-col sm:flex-row sm:flex-wrap gap-2">
            <a href="/dashboard/comunicacoes" class="inline-flex items-center gap-2 rounded-xl border border-stone-200 bg-white px-4 py-2.5 text-sm font-bold text-stone-700 hover:bg-stone-50">
                Ver como a imobiliária
            </a>
            <a href="/admin/comunicacoes/lote" class="inline-flex items-center gap-2 rounded-xl border border-lime-200 bg-lime-50 px-4 py-2.5 text-sm font-bold text-lime-800 hover:bg-lime-100">
                <i class="fas fa-layer-group"></i> Publicar vários
            </a>
            <a href="/admin/comunicacoes/create" class="inline-flex items-center gap-2 rounded-xl bg-lime-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-lime-700">
                <i class="fas fa-plus"></i> Nova comunicação
            </a>
        </div>
    </div>

    <section class="rounded-lg bg-white border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-stone-50 text-stone-600 uppercase tracking-[0.08em] text-xs">
                    <tr>
                        <th class="text-left px-5 py-4">Título</th>
                        <th class="text-left px-5 py-4">Tipo</th>
                        <th class="text-left px-5 py-4">Status</th>
                        <th class="text-left px-5 py-4">Ordem</th>
                        <th class="text-left px-5 py-4">Atualizado</th>
                        <th class="text-right px-5 py-4">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    <?php if ($itens === []): ?>
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-stone-500">Nenhuma comunicação cadastrada.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($itens as $item): ?>
                            <tr class="hover:bg-lime-50/40">
                                <td class="px-5 py-4 font-semibold text-stone-900">
                                    <?= e((string) $item['titulo']) ?>
                                    <?php if (!empty($item['destaque'])): ?>
                                        <span class="ml-2 px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold uppercase">Destaque</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-4"><?= ($item['tipo'] ?? '') === 'pdf' ? 'PDF' : 'Texto' ?></td>
                                <td class="px-5 py-4">
                                    <?php if (!empty($item['publicado'])): ?>
                                        <span class="px-2.5 py-1 rounded-full bg-lime-100 text-lime-700 text-xs font-bold">Publicado</span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-bold">Rascunho</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-4"><?= (int) ($item['ordem'] ?? 0) ?></td>
                                <td class="px-5 py-4 text-stone-600">
                                    <?= !empty($item['updated_at']) ? e(date('d/m/Y H:i', strtotime((string) $item['updated_at']))) : '—' ?>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex justify-end items-center gap-2">
                                        <a href="/admin/comunicacoes/edit?id=<?= (int) $item['id'] ?>" class="rounded-lg border border-cyan-200 bg-cyan-50 px-3 py-1.5 text-cyan-700 text-xs font-bold hover:bg-cyan-100">Editar</a>
                                        <form method="post" action="/admin/comunicacoes/delete" onsubmit="return confirm('Excluir esta comunicação?');">
                                            <input type="hidden" name="_csrf" value="<?= e((string) $_SESSION['_csrf']) ?>">
                                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                            <button class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-red-700 text-xs font-bold hover:bg-red-100">Excluir</button>
                                        </form>
                                    </div>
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
