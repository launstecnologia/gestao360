<?php
$pageTitle = $mode === 'create' ? 'Cadastrar Usuário' : 'Editar Usuário';
$currentPage = 'admin-users';
ob_start();
?>
<div class="max-w-4xl space-y-6">
    <div>
        <a href="/admin/users" class="inline-flex items-center gap-2 text-sm font-semibold text-stone-600 hover:text-stone-900">
            <i class="fas fa-arrow-left"></i> Voltar para listagem
        </a>
    </div>

    <section class="rounded-lg bg-white border border-stone-200 shadow-sm p-6 md:p-8">
        <form method="post" action="<?= $mode === 'create' ? '/admin/users/create' : '/admin/users/edit' ?>" class="space-y-5">
            <input type="hidden" name="_csrf" value="<?= e((string) $_SESSION['_csrf']) ?>">
            <?php if ($mode === 'edit'): ?>
                <input type="hidden" name="id" value="<?= (int) ($record['id'] ?? 0) ?>">
            <?php endif; ?>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1.5">Nome</label>
                <input
                    type="text"
                    name="name"
                    value="<?= e((string) ($record['name'] ?? '')) ?>"
                    placeholder="Nome do usuário"
                    class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500"
                >
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1.5">E-mail</label>
                <input
                    type="email"
                    name="email"
                    value="<?= e((string) ($record['email'] ?? '')) ?>"
                    placeholder="email@dominio.com"
                    required
                    class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500"
                >
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1.5">Imobiliária</label>
                <select name="imobiliaria_id" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                    <option value="">Selecione</option>
                    <?php foreach ($imobiliarias as $imobiliaria): ?>
                        <option value="<?= (int) $imobiliaria['id'] ?>" <?= ((int) ($record['imobiliaria_id'] ?? 0) === (int) $imobiliaria['id']) ? 'selected' : '' ?>>
                            <?= e((string) $imobiliaria['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php if ($mode === 'create'): ?>
                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-1.5">Senha</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Mínimo 6 caracteres"
                        required
                        class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500"
                    >
                </div>
            <?php endif; ?>

            <button class="rounded-xl bg-lime-600 px-5 py-3 text-sm font-bold text-white hover:bg-lime-700">
                <?= $mode === 'create' ? 'Cadastrar usuário' : 'Salvar alterações' ?>
            </button>
        </form>
    </section>

    <?php if ($mode === 'edit'): ?>
        <section class="rounded-lg bg-white border border-stone-200 shadow-sm p-6 md:p-8">
            <h2 class="text-xl font-black text-stone-900">Trocar senha</h2>
            <p class="text-sm text-stone-600 mt-1">Defina uma nova senha para este usuário.</p>

            <form method="post" action="/admin/users/password" class="space-y-4 mt-5">
                <input type="hidden" name="_csrf" value="<?= e((string) $_SESSION['_csrf']) ?>">
                <input type="hidden" name="id" value="<?= (int) ($record['id'] ?? 0) ?>">

                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-1.5">Nova senha</label>
                    <input type="password" name="password" required class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-1.5">Confirmação da senha</label>
                    <input type="password" name="password_confirmation" required class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                </div>

                <button class="rounded-xl bg-cyan-600 px-5 py-3 text-sm font-bold text-white hover:bg-cyan-700">Atualizar senha</button>
            </form>
        </section>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
