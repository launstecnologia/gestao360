<?php
$pageTitle = 'Soluções e Benefícios';
$currentPage = 'admin-solucoes';
$itens = $itens ?? [];
$imobiliarias = $imobiliarias ?? [];
ob_start();
?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h3 class="text-xl font-semibold text-stone-900">Soluções e Benefícios</h3>
            <p class="mt-1 text-sm text-stone-500">Cadastre produtos para a carteira. Novos itens podem ser incluídos a qualquer momento.</p>
        </div>
        <div class="flex flex-col sm:flex-row sm:flex-wrap gap-2">
            <a href="/dashboard/solucoes" class="rounded-xl border border-stone-200 bg-white px-4 py-2.5 text-sm font-bold text-stone-700">Ver como a imobiliária</a>
            <a href="/admin/solucoes/create" class="rounded-xl bg-lime-600 px-4 py-2.5 text-sm font-bold text-white">Novo produto</a>
        </div>
    </div>
    <?php if (!empty($success)): ?>
        <p class="rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-800"><?= e((string) $success) ?></p>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <p class="rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-800"><?= e((string) $error) ?></p>
    <?php endif; ?>
    <section class="rounded-2xl bg-white border border-stone-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-stone-50 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="text-left px-5 py-3">Produto</th>
                        <th class="text-left px-5 py-3">Categoria</th>
                        <th class="text-left px-5 py-3">Alcance</th>
                        <th class="text-left px-5 py-3">Status</th>
                        <th class="text-left px-5 py-3">Ordem</th>
                        <th class="text-right px-5 py-3">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if ($itens === []): ?>
                        <tr><td colspan="6" class="px-5 py-8 text-center text-stone-400">Nenhum produto.</td></tr>
                    <?php else: ?>
                        <?php foreach ($itens as $item): ?>
                            <?php
                            $imobId = $item['imobiliaria_id'] ?? null;
                            $alcance = $imobId ? ((string) ($imobiliarias[(int) $imobId] ?? ('Imobiliária #' . $imobId))) : 'Todas';
                            ?>
                            <tr>
                                <td class="px-5 py-3 font-semibold">
                                    <span class="inline-flex items-center gap-3">
                                        <?php $capa = $item['imagens'][0]['path'] ?? null; ?>
                                        <?php if ($capa): ?>
                                            <img src="/dashboard/solucoes/imagem?id=<?= (int) $item['id'] ?>&file=<?= e(rawurlencode((string) $capa)) ?>" alt="" class="h-10 w-10 rounded-lg object-cover bg-stone-100">
                                        <?php endif; ?>
                                        <?= e((string) $item['titulo']) ?>
                                    </span>
                                </td>
                                <td class="px-5 py-3"><?= e((string) ($item['categoria'] ?? 'Outro')) ?></td>
                                <td class="px-5 py-3 text-stone-600"><?= e($alcance) ?></td>
                                <td class="px-5 py-3"><?= !empty($item['publicado']) ? 'Publicado' : 'Rascunho' ?></td>
                                <td class="px-5 py-3"><?= (int) $item['ordem'] ?></td>
                                <td class="px-5 py-3 text-right">
                                    <a href="/admin/solucoes/edit?id=<?= (int) $item['id'] ?>" class="text-xs font-bold text-cyan-700">Editar</a>
                                    <form method="post" action="/admin/solucoes/delete" class="inline" onsubmit="return confirm('Excluir?');">
                                        <input type="hidden" name="_csrf" value="<?= e((string) $_SESSION['_csrf']) ?>">
                                        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                        <button class="text-xs font-bold text-red-700">Excluir</button>
                                    </form>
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
