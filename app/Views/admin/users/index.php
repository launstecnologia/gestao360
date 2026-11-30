<?php
$pageTitle = 'Usuários de Imobiliárias';
$currentPage = 'admin-users';
ob_start();
?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-stone-600">Logado como <span class="font-semibold text-stone-800"><?= e((string) ($authUser['login'] ?? '')) ?></span></p>
        <a href="/admin/users/create" class="inline-flex items-center gap-2 rounded-xl bg-lime-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-lime-700">
            <i class="fas fa-plus"></i> Novo usuário
        </a>
    </div>

    <section class="rounded-lg bg-white border border-stone-200 shadow-sm p-5 md:p-6">
        <form method="get" action="/admin/users" class="grid md:grid-cols-[1fr_280px_auto] gap-3">
            <input
                type="text"
                name="q"
                value="<?= e((string) $search) ?>"
                placeholder="Buscar por nome ou e-mail"
                class="rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500"
            >
            <select name="imobiliaria_id" class="rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                <option value="">Todas as imobiliárias</option>
                <?php foreach ($imobiliarias as $imobiliaria): ?>
                    <option value="<?= (int) $imobiliaria['id'] ?>" <?= ((int) ($imobiliariaId ?? 0) === (int) $imobiliaria['id']) ? 'selected' : '' ?>>
                        <?= e((string) $imobiliaria['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button class="rounded-xl bg-stone-900 px-4 py-2.5 text-sm font-bold text-white hover:bg-black">Filtrar</button>
        </form>
    </section>

    <section class="rounded-lg bg-white border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-stone-50 text-stone-600 uppercase tracking-[0.08em] text-xs">
                    <tr>
                        <th class="text-left px-5 py-4">Nome</th>
                        <th class="text-left px-5 py-4">E-mail</th>
                        <th class="text-left px-5 py-4">Imobiliária</th>
                        <th class="text-left px-5 py-4">Status</th>
                        <th class="text-right px-5 py-4">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    <?php if ($users === []): ?>
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-stone-500">Nenhum usuário encontrado com os filtros informados.</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($users as $item): ?>
                        <tr class="hover:bg-lime-50/40">
                            <td class="px-5 py-4 font-semibold text-stone-800"><?= e((string) ($item['name'] ?: '-')) ?></td>
                            <td class="px-5 py-4 text-stone-700"><?= e((string) $item['email']) ?></td>
                            <td class="px-5 py-4 text-stone-700"><?= e((string) $item['imobiliaria_name']) ?></td>
                            <td class="px-5 py-4 text-stone-700"><?= e((string) ($item['status'] ?: '-')) ?></td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end items-center gap-2">
                                    <a href="/admin/users/edit?id=<?= (int) $item['id'] ?>" class="rounded-lg border border-cyan-200 bg-cyan-50 px-3 py-1.5 text-cyan-700 text-xs font-bold hover:bg-cyan-100">Editar</a>
                                    <form method="post" action="/admin/users/delete" onsubmit="return confirm('Deseja realmente excluir este usuário?');">
                                        <input type="hidden" name="_csrf" value="<?= e((string) $_SESSION['_csrf']) ?>">
                                        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                        <button class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-red-700 text-xs font-bold hover:bg-red-100">Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
