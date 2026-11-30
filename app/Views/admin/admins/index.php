<?php
$pageTitle = 'Administradores';
$currentPage = 'admin-admins';
ob_start();
?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-stone-600">Logado como <span class="font-semibold text-stone-800"><?= e((string) ($authUser['login'] ?? '')) ?></span></p>
        <a href="/admin/admins/create" class="inline-flex items-center gap-2 rounded-xl bg-lime-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-lime-700">
            <i class="fas fa-plus"></i> Novo administrador
        </a>
    </div>

    <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4 text-amber-800 text-sm">
        Administradores têm acesso total (Portal, Assist 360 e Certificados) e não ficam vinculados a uma imobiliária.
    </div>

    <section class="rounded-lg bg-white border border-stone-200 shadow-sm p-5 md:p-6">
        <form method="get" action="/admin/admins" class="grid md:grid-cols-[1fr_auto] gap-3">
            <input
                type="text"
                name="q"
                value="<?= e((string) $search) ?>"
                placeholder="Buscar por nome ou e-mail"
                class="rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500"
            >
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
                        <th class="text-left px-5 py-4">Status</th>
                        <th class="text-right px-5 py-4">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    <?php if ($admins === []): ?>
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-stone-500">Nenhum administrador encontrado com os filtros informados.</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($admins as $item): ?>
                        <tr class="hover:bg-lime-50/40">
                            <td class="px-5 py-4 font-semibold text-stone-800"><?= e((string) ($item['name'] ?: '-')) ?></td>
                            <td class="px-5 py-4 text-stone-700"><?= e((string) $item['email']) ?></td>
                            <td class="px-5 py-4 text-stone-700"><?= e((string) ($item['status'] ?: '-')) ?></td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end items-center gap-2">
                                    <a href="/admin/admins/edit?id=<?= (int) $item['id'] ?>" class="rounded-lg border border-cyan-200 bg-cyan-50 px-3 py-1.5 text-cyan-700 text-xs font-bold hover:bg-cyan-100">Editar</a>
                                    <form method="post" action="/admin/admins/delete" onsubmit="return confirm('Deseja realmente excluir este administrador?');">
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
