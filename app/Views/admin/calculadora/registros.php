<?php
$pageTitle = 'Registros da calculadora';
$currentPage = 'admin-calculadora';
$links = $links ?? [];
$registros = $registros ?? [];
$linkSel = (int) ($linkSel ?? -1);
$baseUrl = rtrim((string) env('APP_URL', ''), '/');
$geralToken = trim((string) env('CALCULADORA_PUBLIC_TOKEN', ''));
$input = 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-lime-600 focus:outline-none focus:ring-2 focus:ring-lime-600/20';

$urlDoLink = static function (string $token) use ($baseUrl): string {
    return $baseUrl . '/calculadora/publica?token=' . $token;
};

$campos = [
    'agency' => 'Imobiliária', 'responsible' => 'Responsável', 'phone' => 'Telefone', 'email' => 'E-mail',
    'units' => 'Unidades', 'rent' => 'Aluguel', 'sale' => 'Venda', 'invoice' => 'Fatura',
    'currentRate' => 'Taxa atual', 'rate' => 'Taxa proposta', 'wages' => 'Salários', 'minimum' => 'Mínimo',
];

ob_start();
?>
<div class="space-y-6">
    <?php if (!empty($erro)): ?>
        <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><?= e($erro) ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"><?= e((string) $success) ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><?= e((string) $error) ?></div>
    <?php endif; ?>

    <section class="rounded-lg bg-white border border-stone-200 shadow-sm p-5 space-y-4">
        <div>
            <h2 class="text-base font-semibold text-stone-900">Links da calculadora</h2>
            <p class="text-sm text-stone-500">Cada imobiliária recebe o próprio link. Quem abre o link não precisa de login e só vê a calculadora.</p>
        </div>

        <form method="post" action="/admin/calculadora/links/criar" class="flex flex-col sm:flex-row gap-3">
            <input type="hidden" name="_csrf" value="<?= e((string) $csrf) ?>">
            <input type="text" name="nome" maxlength="160" required placeholder="Nome da imobiliária" class="<?= $input ?> sm:max-w-sm">
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-lime-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-lime-700">
                <i class="fas fa-link"></i> Criar link
            </button>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-stone-50 text-stone-600 uppercase tracking-[0.08em] text-xs">
                    <tr>
                        <th class="text-left px-4 py-3">Nome</th>
                        <th class="text-left px-4 py-3">Link</th>
                        <th class="text-left px-4 py-3">Simulações</th>
                        <th class="text-left px-4 py-3">Situação</th>
                        <th class="text-right px-4 py-3">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    <?php if ($geralToken !== ''): ?>
                        <tr>
                            <td class="px-4 py-3 font-semibold text-stone-800">Link geral (.env)</td>
                            <td class="px-4 py-3"><input readonly value="<?= e($urlDoLink($geralToken)) ?>" onclick="this.select()" class="<?= $input ?> font-mono text-xs"></td>
                            <td class="px-4 py-3 text-stone-700">—</td>
                            <td class="px-4 py-3 text-stone-600">Ativo</td>
                            <td class="px-4 py-3 text-right"><a href="/admin/calculadora/registros?link=0" class="font-semibold text-lime-700 hover:underline">Ver registros</a></td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($links as $l): ?>
                        <tr>
                            <td class="px-4 py-3 font-semibold text-stone-800"><?= e((string) $l['nome']) ?></td>
                            <td class="px-4 py-3"><input readonly value="<?= e($urlDoLink((string) $l['token'])) ?>" onclick="this.select()" class="<?= $input ?> font-mono text-xs"></td>
                            <td class="px-4 py-3 text-stone-700"><?= (int) $l['registros'] ?></td>
                            <td class="px-4 py-3">
                                <?php if ((int) $l['ativo'] === 1): ?>
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Ativo</span>
                                <?php else: ?>
                                    <span class="rounded-full bg-stone-100 px-2.5 py-1 text-xs font-semibold text-stone-600">Desativado</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="/admin/calculadora/registros?link=<?= (int) $l['id'] ?>" class="font-semibold text-lime-700 hover:underline">Ver registros</a>
                                <form method="post" action="/admin/calculadora/links/ativo" class="inline ml-3">
                                    <input type="hidden" name="_csrf" value="<?= e((string) $csrf) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $l['id'] ?>">
                                    <input type="hidden" name="ativo" value="<?= (int) $l['ativo'] === 1 ? '0' : '1' ?>">
                                    <button type="submit" class="font-semibold text-stone-600 hover:underline">
                                        <?= (int) $l['ativo'] === 1 ? 'Desativar' : 'Ativar' ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($geralToken === '' && $links === []): ?>
                        <tr><td colspan="5" class="px-4 py-6 text-center text-stone-500">Nenhum link criado ainda.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php if ($linkSel >= 0): ?>
        <section class="rounded-lg bg-white border border-stone-200 shadow-sm p-5 space-y-4">
            <div>
                <h2 class="text-base font-semibold text-stone-900">Simulações recebidas</h2>
                <p class="text-sm text-stone-500">Atualizado a cada vez que a imobiliária salva ou gera o PDF. Clique em "Ver campos" para os dados completos.</p>
            </div>

            <?php if ($registros === []): ?>
                <p class="text-sm text-stone-500">Nenhuma simulação recebida por este link ainda.</p>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($registros as $r): ?>
                        <?php
                        $payload = json_decode((string) $r['payload'], true);
                        $fields = is_array($payload['fields'] ?? null) ? $payload['fields'] : [];
                        ?>
                        <details class="rounded-xl border border-stone-200 bg-stone-50/60 p-4">
                            <summary class="cursor-pointer flex flex-wrap items-center gap-x-4 gap-y-1 text-sm">
                                <span class="font-semibold text-stone-900"><?= e((string) ($r['imobiliaria'] ?? 'Sem nome')) ?></span>
                                <span class="text-stone-600">Atualizado: <?= e(date('d/m/Y H:i', strtotime((string) $r['atualizado_em']))) ?></span>
                                <span class="text-stone-500">IP: <?= e((string) ($r['ip'] ?? '—')) ?></span>
                            </summary>
                            <dl class="mt-4 grid gap-x-6 gap-y-2 sm:grid-cols-2 text-sm">
                                <?php foreach ($campos as $chave => $rotulo): ?>
                                    <?php if (isset($fields[$chave]) && (string) $fields[$chave] !== ''): ?>
                                        <div class="flex justify-between gap-3 border-b border-stone-100 py-1">
                                            <dt class="text-stone-500"><?= e($rotulo) ?></dt>
                                            <dd class="font-medium text-stone-800 text-right"><?= e((string) $fields[$chave]) ?></dd>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </dl>
                            <details class="mt-3">
                                <summary class="cursor-pointer text-xs font-semibold text-stone-600">Ver todos os campos (JSON)</summary>
                                <pre class="mt-2 max-h-96 overflow-auto rounded-lg bg-white p-3 text-xs text-stone-700 border border-stone-200"><?= e((string) json_encode($fields, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?></pre>
                            </details>
                        </details>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
