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

// Todos os campos que a calculadora grava (mesmas chaves do HIST_MAP da tela).
$campos = [
    'agency' => 'Imobiliária', 'responsible' => 'Responsável', 'phone' => 'Telefone', 'email' => 'E-mail',
    'units' => 'Unidades', 'mixApto' => 'Apartamentos (%)', 'mixCasa' => 'Casas (%)',
    'mixComercio' => 'Comércio (%)', 'mixEscritorio' => 'Escritórios / consultórios (%)',
    'rent' => 'Aluguel', 'sale' => 'Venda', 'invoice' => 'Fatura', 'currentRate' => 'Taxa atual',
    'basis' => 'Base', 'rate' => 'Taxa proposta', 'wages' => 'Salários', 'minimum' => 'Mínimo',
];

// Colunas resumidas da tabela (o resto aparece no modal).
$colunasResumo = ['responsible' => 'Responsável', 'rent' => 'Aluguel', 'invoice' => 'Fatura', 'rate' => 'Taxa proposta'];

// QR code do link, gerado no navegador (o endereço com o token não sai para nenhum serviço externo).
$celulaQr = static function (string $id, string $url, string $nome): string {
    return '<div class="flex items-center gap-3">'
        . '<div class="js-qr bg-white p-1 border border-stone-200 rounded-md" data-qr-url="' . e($url) . '" data-qr-id="' . e($id) . '"></div>'
        . '<button type="button" class="js-qr-baixar text-xs font-semibold text-lime-700 hover:underline" data-nome="' . e($nome) . '" data-url="' . e($url) . '">Baixar PNG</button>'
        . '</div>';
};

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
                        <th class="text-left px-4 py-3">QR code</th>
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
                            <td class="px-4 py-3"><?= $celulaQr('qr-geral', $urlDoLink($geralToken), 'link-geral') ?></td>
                            <td class="px-4 py-3 text-stone-700">—</td>
                            <td class="px-4 py-3 text-stone-600">Ativo</td>
                            <td class="px-4 py-3 text-right"><a href="/admin/calculadora/registros?link=0" class="font-semibold text-lime-700 hover:underline">Ver registros</a></td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($links as $l): ?>
                        <tr>
                            <td class="px-4 py-3 font-semibold text-stone-800"><?= e((string) $l['nome']) ?></td>
                            <td class="px-4 py-3"><input readonly value="<?= e($urlDoLink((string) $l['token'])) ?>" onclick="this.select()" class="<?= $input ?> font-mono text-xs"></td>
                            <td class="px-4 py-3"><?= $celulaQr('qr-' . (int) $l['id'], $urlDoLink((string) $l['token']), (string) $l['nome']) ?></td>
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
                        <tr><td colspan="6" class="px-4 py-6 text-center text-stone-500">Nenhum link criado ainda.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php if ($linkSel >= 0): ?>
        <section class="rounded-lg bg-white border border-stone-200 shadow-sm p-5 space-y-4">
            <div>
                <h2 class="text-base font-semibold text-stone-900">Registros de simulação</h2>
                <p class="text-sm text-stone-500">Atualizado a cada vez que a imobiliária salva ou gera o PDF. Clique em "Ver tudo" para abrir todos os campos.</p>
            </div>

            <?php if ($registros === []): ?>
                <p class="text-sm text-stone-500">Nenhuma simulação recebida por este link ainda.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-stone-50 text-stone-600 uppercase tracking-[0.08em] text-xs">
                            <tr>
                                <th class="text-left px-4 py-3">Atualizado</th>
                                <th class="text-left px-4 py-3">Imobiliária</th>
                                <?php foreach ($colunasResumo as $rotulo): ?>
                                    <th class="text-left px-4 py-3"><?= e($rotulo) ?></th>
                                <?php endforeach; ?>
                                <th class="text-left px-4 py-3">IP</th>
                                <th class="text-right px-4 py-3">Ação</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            <?php foreach ($registros as $r): ?>
                                <?php
                                $payload = json_decode((string) $r['payload'], true);
                                $fields = is_array($payload['fields'] ?? null) ? $payload['fields'] : [];
                                $dialogId = 'reg-' . (int) $r['id'];
                                ?>
                                <tr class="hover:bg-stone-50">
                                    <td class="px-4 py-3 whitespace-nowrap text-stone-700"><?= e(date('d/m/Y H:i', strtotime((string) $r['atualizado_em']))) ?></td>
                                    <td class="px-4 py-3 font-semibold text-stone-900"><?= e((string) ($r['imobiliaria'] ?? 'Sem nome')) ?></td>
                                    <?php foreach ($colunasResumo as $chave => $rotulo): ?>
                                        <td class="px-4 py-3 text-stone-700"><?= e((string) ($fields[$chave] ?? '—')) ?></td>
                                    <?php endforeach; ?>
                                    <td class="px-4 py-3 text-stone-500"><?= e((string) ($r['ip'] ?? '—')) ?></td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <button type="button" onclick="document.getElementById('<?= e($dialogId) ?>').showModal()" class="font-semibold text-lime-700 hover:underline">Ver tudo</button>
                                        <?php if ((int) ($r['tem_proposta'] ?? 0) > 0): ?>
                                            <a href="/admin/calculadora/proposta?id=<?= (int) $r['id'] ?>" target="_blank" rel="noopener" class="ml-3 font-semibold text-lime-700 hover:underline">Ver proposta</a>
                                        <?php else: ?>
                                            <span class="ml-3 text-stone-400">Sem proposta</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php foreach ($registros as $r): ?>
                    <?php
                    $payload = json_decode((string) $r['payload'], true);
                    $fields = is_array($payload['fields'] ?? null) ? $payload['fields'] : [];
                    $dialogId = 'reg-' . (int) $r['id'];
                    $conhecidos = array_flip(array_keys($campos));
                    ?>
                    <dialog id="<?= e($dialogId) ?>" class="w-[min(44rem,94vw)] max-h-[90vh] rounded-2xl p-0 shadow-xl backdrop:bg-stone-900/40">
                        <div class="flex items-start justify-between gap-4 border-b border-stone-200 px-6 py-4">
                            <div>
                                <h3 class="text-lg font-semibold text-stone-900"><?= e((string) ($r['imobiliaria'] ?? 'Sem nome')) ?></h3>
                                <p class="text-xs text-stone-500">
                                    Criado em <?= e(date('d/m/Y H:i', strtotime((string) $r['criado_em']))) ?> ·
                                    Atualizado em <?= e(date('d/m/Y H:i', strtotime((string) $r['atualizado_em']))) ?> ·
                                    IP <?= e((string) ($r['ip'] ?? '—')) ?>
                                </p>
                            </div>
                            <button type="button" onclick="this.closest('dialog').close()" class="rounded-lg px-2 py-1 text-stone-500 hover:bg-stone-100" aria-label="Fechar">
                                <i class="fas fa-xmark"></i>
                            </button>
                        </div>

                        <div class="overflow-y-auto px-6 py-4" style="max-height: calc(90vh - 90px)">
                            <dl class="grid gap-x-6 gap-y-0 sm:grid-cols-2 text-sm">
                                <?php foreach ($campos as $chave => $rotulo): ?>
                                    <?php if (isset($fields[$chave]) && (string) $fields[$chave] !== ''): ?>
                                        <div class="flex justify-between gap-3 border-b border-stone-100 py-2">
                                            <dt class="text-stone-500"><?= e($rotulo) ?></dt>
                                            <dd class="font-medium text-stone-800 text-right break-all"><?= e((string) $fields[$chave]) ?></dd>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                <?php foreach ($fields as $chave => $valor): ?>
                                    <?php if (!isset($conhecidos[$chave]) && (string) $valor !== ''): ?>
                                        <div class="flex justify-between gap-3 border-b border-stone-100 py-2">
                                            <dt class="text-stone-500"><?= e((string) $chave) ?></dt>
                                            <dd class="font-medium text-stone-800 text-right break-all"><?= e(is_scalar($valor) ? (string) $valor : json_encode($valor, JSON_UNESCAPED_UNICODE)) ?></dd>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </dl>

                            <details class="mt-4">
                                <summary class="cursor-pointer text-xs font-semibold text-stone-600">Ver JSON completo</summary>
                                <pre class="mt-2 max-h-72 overflow-auto rounded-lg bg-stone-50 p-3 text-xs text-stone-700 border border-stone-200"><?= e((string) json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?></pre>
                            </details>
                        </div>
                    </dialog>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
$content .= <<<'HTML'
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(function () {
    if (typeof QRCode === 'undefined') return;

    document.querySelectorAll('.js-qr').forEach(function (box) {
        new QRCode(box, {
            text: box.getAttribute('data-qr-url'),
            width: 96,
            height: 96,
            correctLevel: QRCode.CorrectLevel.M
        });
    });

    // Download em alta resolução (600 px), bom para colar no slide.
    document.querySelectorAll('.js-qr-baixar').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var tmp = document.createElement('div');
            tmp.style.display = 'none';
            document.body.appendChild(tmp);
            new QRCode(tmp, {
                text: btn.getAttribute('data-url'),
                width: 600,
                height: 600,
                correctLevel: QRCode.CorrectLevel.H
            });
            var canvas = tmp.querySelector('canvas');
            if (canvas) {
                var a = document.createElement('a');
                var nome = String(btn.getAttribute('data-nome') || 'link').replace(/[^A-Za-z0-9_-]+/g, '-');
                a.href = canvas.toDataURL('image/png');
                a.download = 'qrcode-' + nome + '.png';
                document.body.appendChild(a);
                a.click();
                a.remove();
            }
            tmp.remove();
        });
    });
})();
</script>
HTML;
require __DIR__ . '/../../layouts/app.php';
