<?php
/** Página de sinistros: introdução editável e módulos cadastrados. */
$modulos = $modulos ?? [];
$pagina = $pagina ?? ['intro' => ''];
$moduloAtivo = $moduloAtivo ?? null;
$registros = $registros ?? [];
$orientacoes = $orientacoes ?? [];
$produtoAtivo = $produtoAtivo ?? '';
$fmtMoney = static fn (?float $n): string => $n === null ? '—' : 'R$ ' . number_format($n, 2, ',', '.');
$fmtDate = static fn (?string $d): string => ($d !== null && $d !== '') ? date('d/m/Y', strtotime($d)) : '—';
$statusCls = static fn (string $s): string => match ($s) {
    'indenizado', 'resgatado' => 'bg-emerald-50 text-emerald-700',
    'cancelado' => 'bg-slate-100 text-slate-600',
    default => 'bg-amber-50 text-amber-700',
};
$cores = [
    'rose' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-600', 'hover' => 'hover:border-rose-200', 'link' => 'text-rose-600'],
    'violet' => ['bg' => 'bg-violet-50', 'text' => 'text-violet-600', 'hover' => 'hover:border-violet-200', 'link' => 'text-violet-600'],
    'amber' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'hover' => 'hover:border-amber-200', 'link' => 'text-amber-600'],
    'sky' => ['bg' => 'bg-sky-50', 'text' => 'text-sky-600', 'hover' => 'hover:border-sky-200', 'link' => 'text-sky-600'],
    'emerald' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'hover' => 'hover:border-emerald-200', 'link' => 'text-emerald-600'],
    'slate' => ['bg' => 'bg-slate-100', 'text' => 'text-slate-600', 'hover' => 'hover:border-slate-300', 'link' => 'text-slate-700'],
];

$renderOrientacoes = function (string $produto, array $publicos) use ($orientacoes): void {
    $slugs = array_map(static fn ($publico): string => (string) ($publico['slug'] ?? ''), $publicos);
    $extras = [];
    foreach ($orientacoes[$produto] ?? [] as $slug => $item) {
        if (!in_array((string) $slug, $slugs, true)) {
            $extras[] = $item;
        }
    }
    $card = static function (?array $item, string $rotulo, string $produtoCard, string $publicoCard): void {
        ?>
        <article class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4 sm:p-5">
            <?php if ($rotulo !== ''): ?>
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400"><?= e($rotulo) ?></p>
            <?php endif; ?>
            <h5 class="<?= $rotulo !== '' ? 'mt-1' : '' ?> text-base font-semibold text-gray-900"><?= e((string) ($item['titulo'] ?? 'Orientações')) ?></h5>
            <?php if (!empty($item['corpo'])): ?>
                <div class="kss-rich mt-3 text-sm text-slate-600 leading-relaxed"><?= rich_html((string) $item['corpo']) ?></div>
            <?php endif; ?>
            <?php if (!empty($item['arquivo_path'])): ?>
                <a href="/dashboard/sinistros/arquivo?produto=<?= e($produtoCard) ?>&publico=<?= e($publicoCard) ?>" target="_blank" rel="noopener"
                   class="mt-4 inline-flex items-center gap-2 rounded-xl border border-rose-100 bg-white px-3 py-2 text-xs font-semibold text-rose-800 hover:bg-rose-50">
                    <i class="fas fa-file-pdf"></i> Abrir PDF de orientação
                </a>
            <?php elseif (empty($item['corpo'])): ?>
                <p class="mt-3 text-sm text-slate-400">Orientações em breve.</p>
            <?php endif; ?>
        </article>
        <?php
    };
    ?>
    <div class="space-y-4">
        <?php foreach ($publicos as $publico): ?>
            <?php
            $publicoSlug = (string) ($publico['slug'] ?? '');
            $card($orientacoes[$produto][$publicoSlug] ?? null, (string) ($publico['label'] ?? $publicoSlug), $produto, $publicoSlug);
            ?>
        <?php endforeach; ?>
        <?php foreach ($extras as $item): ?>
            <?php $card($item, '', $produto, (string) ($item['publico'] ?? '')); ?>
        <?php endforeach; ?>
    </div>
    <?php
};

$renderTabelaSinistros = function (array $rows) use ($fmtMoney, $fmtDate, $statusCls): void {
    ?>
    <div class="overflow-x-auto -mx-1">
        <table id="tabela-sinistros" class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-400 uppercase text-[11px] tracking-wide">
                <tr>
                    <th class="text-left px-3 py-3 font-semibold">Status</th>
                    <th class="text-left px-3 py-3 font-semibold">Contr. KSI</th>
                    <th class="text-left px-3 py-3 font-semibold">Inquilino</th>
                    <th class="text-left px-3 py-3 font-semibold">Endereço</th>
                    <th class="text-left px-3 py-3 font-semibold">Cobertura acionada</th>
                    <th class="text-left px-3 py-3 font-semibold">Valor reclamado</th>
                    <th class="text-left px-3 py-3 font-semibold">Valor indenizado</th>
                    <th class="text-left px-3 py-3 font-semibold">Beneficiário</th>
                    <th class="text-left px-3 py-3 font-semibold">Reclamação</th>
                    <th class="text-left px-3 py-3 font-semibold">Abertura</th>
                    <th class="text-left px-3 py-3 font-semibold">Indenização</th>
                    <th class="text-left px-3 py-3 font-semibold">Observações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if ($rows === []): ?>
                    <tr><td colspan="12" class="px-3 py-8 text-center text-slate-400">Nenhum sinistro cadastrado.</td></tr>
                <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-3 py-3"><span class="px-2.5 py-1 rounded-full text-xs font-semibold <?= e($statusCls((string) $row['status'])) ?>"><?= e(ucfirst((string) $row['status'])) ?></span></td>
                            <td class="px-3 py-3 font-semibold text-slate-900 whitespace-nowrap"><?= e((string) $row['contrato_ksi']) ?></td>
                            <td class="px-3 py-3"><?= e((string) $row['inquilino']) ?></td>
                            <td class="px-3 py-3 text-slate-500"><?= e((string) $row['endereco']) ?></td>
                            <td class="px-3 py-3"><?= e((string) $row['cobertura']) ?></td>
                            <td class="px-3 py-3 whitespace-nowrap"><?= e($fmtMoney($row['valor_reclamado'])) ?></td>
                            <td class="px-3 py-3 whitespace-nowrap"><?= e($fmtMoney($row['valor_indenizado'])) ?></td>
                            <td class="px-3 py-3"><?= e((string) $row['beneficiario']) ?></td>
                            <td class="px-3 py-3 text-slate-500 whitespace-nowrap"><?= e($fmtDate($row['data_reclamacao'])) ?></td>
                            <td class="px-3 py-3 text-slate-500 whitespace-nowrap"><?= e($fmtDate($row['data_abertura'])) ?></td>
                            <td class="px-3 py-3 text-slate-500 whitespace-nowrap"><?= e($fmtDate($row['data_indenizacao'])) ?></td>
                            <td class="px-3 py-3 text-slate-500"><?= e((string) ($row['observacoes'] ?? '—')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
};
?>
<div class="space-y-5">
    <?php if ($moduloAtivo === null): ?>
        <?php if (trim((string) ($pagina['intro'] ?? '')) !== ''): ?>
            <div class="kss-rich rounded-2xl bg-slate-50 border border-slate-100 p-4 sm:p-5 text-sm text-slate-600 leading-relaxed">
                <?= rich_html((string) $pagina['intro']) ?>
            </div>
        <?php endif; ?>

        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
            <?php foreach ($modulos as $modulo): ?>
                <?php $cor = $cores[$modulo['cor']] ?? $cores['rose']; ?>
                <a href="/dashboard/sinistros?produto=<?= e((string) $modulo['slug']) ?>" class="text-left rounded-2xl border border-slate-100 bg-white p-5 <?= e($cor['hover']) ?> hover:shadow-md transition group">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl <?= e($cor['bg']) ?> <?= e($cor['text']) ?>">
                        <i class="fas <?= e((string) $modulo['icone']) ?>"></i>
                    </span>
                    <span class="mt-4 block text-base font-semibold text-gray-900"><?= e((string) $modulo['nome']) ?></span>
                    <span class="mt-1 block text-sm text-slate-500"><?= e((string) $modulo['resumo']) ?></span>
                    <span class="mt-3 inline-flex items-center gap-1 text-xs font-semibold <?= e($cor['link']) ?> group-hover:translate-x-0.5 transition">Abrir <i class="fas fa-arrow-right"></i></span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <section class="rounded-2xl border border-slate-100 bg-white overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <a href="/dashboard/sinistros" class="text-xs font-semibold text-slate-500 hover:text-slate-800"><i class="fas fa-arrow-left mr-1"></i> Voltar</a>
                <h4 class="mt-1 text-lg font-semibold text-gray-900"><?= e((string) $moduloAtivo['nome']) ?></h4>
            </div>
            <div class="px-5 py-4 space-y-6">
                <?php $renderOrientacoes((string) $moduloAtivo['slug'], $moduloAtivo['publicos'] ?? []); ?>
                <?php if (($moduloAtivo['layout'] ?? '') === 'titulo'): ?>
                    <div>
                        <div class="mb-2 flex items-center justify-between gap-3">
                            <h5 class="text-sm font-semibold text-slate-700">Títulos cancelados e resgatados</h5>
                            <button type="button" class="js-copiar-tabela inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50" data-alvo="tabela-titulos">
                                <i class="fas fa-copy"></i> Copiar
                            </button>
                        </div>
                        <div class="overflow-x-auto -mx-1">
                            <table id="tabela-titulos" class="min-w-full text-sm">
                                <thead class="bg-slate-50 text-slate-400 uppercase text-[11px] tracking-wide">
                                    <tr>
                                        <th class="text-left px-3 py-3 font-semibold">Status</th>
                                        <th class="text-left px-3 py-3 font-semibold">Contr. KSI</th>
                                        <th class="text-left px-3 py-3 font-semibold">Valor</th>
                                        <th class="text-left px-3 py-3 font-semibold">Beneficiário</th>
                                        <th class="text-left px-3 py-3 font-semibold">Cancelamento</th>
                                        <th class="text-left px-3 py-3 font-semibold">Resgate</th>
                                        <th class="text-left px-3 py-3 font-semibold">Observações</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <?php if ($registros === []): ?>
                                        <tr><td colspan="7" class="px-3 py-8 text-center text-slate-400">Nenhum título cancelado ou resgatado.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($registros as $row): ?>
                                            <tr class="hover:bg-slate-50/80">
                                                <td class="px-3 py-3"><span class="px-2.5 py-1 rounded-full text-xs font-semibold <?= e($statusCls((string) $row['status'])) ?>"><?= e(ucfirst((string) $row['status'])) ?></span></td>
                                                <td class="px-3 py-3 font-semibold whitespace-nowrap"><?= e((string) $row['contrato_ksi']) ?></td>
                                                <td class="px-3 py-3 whitespace-nowrap"><?= e($fmtMoney((float) $row['valor'])) ?></td>
                                                <td class="px-3 py-3"><?= e((string) $row['beneficiario']) ?></td>
                                                <td class="px-3 py-3 text-slate-500 whitespace-nowrap"><?= e($fmtDate($row['data_cancelamento'])) ?></td>
                                                <td class="px-3 py-3 text-slate-500 whitespace-nowrap"><?= e($fmtDate($row['data_resgate'])) ?></td>
                                                <td class="px-3 py-3 text-slate-500"><?= e((string) ($row['observacoes'] ?? '—')) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php else: ?>
                    <div>
                        <div class="mb-2 flex items-center justify-between gap-3">
                            <h5 class="text-sm font-semibold text-slate-700">Acompanhamento</h5>
                            <button type="button" class="js-copiar-tabela inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50" data-alvo="tabela-sinistros">
                                <i class="fas fa-copy"></i> Copiar
                            </button>
                        </div>
                        <?php $renderTabelaSinistros($registros); ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>
</div>
<script>
document.querySelectorAll('.js-copiar-tabela').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var tabela = document.getElementById(btn.getAttribute('data-alvo') || '');
        if (!tabela) return;
        var linhas = [];
        tabela.querySelectorAll('tr').forEach(function (tr) {
            var celulas = [];
            tr.querySelectorAll('th, td').forEach(function (celula) {
                var texto = (celula.innerText || '').replace(/\s+/g, ' ').trim();
                if (texto !== '') celulas.push(texto);
            });
            if (celulas.length) linhas.push(celulas.join('\t'));
        });
        var texto = linhas.join('\n');
        var marcar = function () {
            var original = btn.innerHTML;
            btn.textContent = 'Copiado';
            setTimeout(function () { btn.innerHTML = original; }, 1600);
        };
        var copiar = function () {
            var area = document.createElement('textarea');
            area.value = texto;
            area.setAttribute('readonly', '');
            area.style.position = 'fixed';
            area.style.left = '-9999px';
            document.body.appendChild(area);
            area.select();
            document.execCommand('copy');
            area.remove();
            marcar();
        };
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(texto).then(marcar).catch(copiar);
        } else {
            copiar();
        }
    });
});
</script>
