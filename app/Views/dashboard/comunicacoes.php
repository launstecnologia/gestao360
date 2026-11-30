<?php
$pageTitle = 'Comunicados para inquilinos';
$currentPage = 'comunicacoes';
$itens = $itens ?? [];
$isAdmin = !empty($isAdmin);
$busca = trim((string) ($busca ?? ''));
$templatesPermitidos = ['tabela-precificacao', 'seguro-incendio', 'assistencia-360', 'sinistro-inquilino'];
ob_start();
?>
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-amber-600">KSS</p>
            <h3 class="mt-1 text-2xl font-semibold text-gray-900">Comunicados para inquilinos</h3>
            <p class="mt-1 text-sm text-gray-500">Modelos com a logo da KSS e o nome fictício <strong>Imobiliária KSS</strong>, prontos para encaminhar ao inquilino.</p>
        </div>
        <?php if ($isAdmin): ?>
            <a href="/admin/comunicacoes" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Gerenciar
            </a>
        <?php endif; ?>
    </div>

    <form method="get" action="/dashboard/comunicacoes" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex flex-col sm:flex-row gap-3" role="search">
        <label class="flex-1">
            <span class="sr-only">Pesquisar comunicados</span>
            <span class="relative block">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="search" name="q" value="<?= e($busca) ?>" placeholder="Buscar por título ou conteúdo (ex.: precificação, sinistro, assistência)"
                       class="js-busca-comunicados w-full rounded-xl border border-slate-200 pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
            </span>
        </label>
        <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Pesquisar</button>
        <?php if ($busca !== ''): ?>
            <a href="/dashboard/comunicacoes" class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Limpar</a>
        <?php endif; ?>
    </form>

    <?php if ($itens === []): ?>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8">
            <h4 class="text-lg font-semibold text-gray-900"><?= $busca !== '' ? 'Nenhum documento encontrado' : 'Nenhum comunicado no momento' ?></h4>
            <p class="mt-2 text-sm text-gray-500">
                <?= $busca !== ''
                    ? 'Tente outro termo (título, incêndio, precificação, assistência ou sinistro).'
                    : 'Quando a KSS publicar um texto ou PDF, ele aparece aqui.' ?>
            </p>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($itens as $item): ?>
                <?php
                $isPdf = ($item['tipo'] ?? '') === 'pdf';
                $destaque = !empty($item['destaque']);
                $templateKey = (string) ($item['template_key'] ?? '');
                $isTemplate = in_array($templateKey, $templatesPermitidos, true);
                $searchBlob = mb_strtolower(trim(
                    (string) $item['titulo'] . ' ' . rich_plain((string) ($item['corpo'] ?? '')) . ' ' . $templateKey
                    . ($destaque ? ' precificação tabela destaque' : '')
                ));
                ?>
                <article class="js-comunicado bg-white rounded-2xl border shadow-sm overflow-hidden <?= $destaque ? 'border-amber-300 ring-2 ring-amber-200' : 'border-slate-100' ?>"
                         data-search="<?= e($searchBlob) ?>">
                    <button type="button" class="js-comunicado-toggle w-full text-left px-4 py-4 sm:px-6 sm:py-5 flex flex-col items-stretch gap-3 sm:flex-row sm:items-center sm:justify-between sm:gap-4 hover:bg-slate-50 transition">
                        <span class="flex items-start gap-4 min-w-0">
                            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl <?= $destaque ? 'bg-amber-100 text-amber-700' : ($isPdf ? 'bg-red-50 text-red-600' : 'bg-blue-50 text-blue-600') ?>">
                                <i class="fas <?= $destaque ? 'fa-table' : ($isPdf ? 'fa-file-pdf' : 'fa-align-left') ?>"></i>
                            </span>
                            <span class="min-w-0">
                                <span class="flex flex-wrap items-center gap-2">
                                    <span class="text-[11px] font-semibold uppercase tracking-wide text-slate-400"><?= $isPdf ? 'PDF' : 'Texto' ?></span>
                                    <?php if ($destaque): ?>
                                        <span class="rounded-full bg-amber-100 text-amber-800 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide">Tabela em destaque</span>
                                    <?php endif; ?>
                                </span>
                                <span class="mt-1 block text-lg font-semibold text-gray-900"><?= e((string) $item['titulo']) ?></span>
                                <?php if (!empty($item['corpo']) && !$isPdf): ?>
                                    <span class="mt-1 block text-sm text-slate-500 line-clamp-2"><?= e(rich_plain((string) $item['corpo'])) ?></span>
                                <?php endif; ?>
                                <?php if (!empty($item['updated_at'])): ?>
                                    <span class="mt-1 block text-xs text-slate-400">Atualizado em <?= e(date('d/m/Y H:i', strtotime((string) $item['updated_at']))) ?></span>
                                <?php endif; ?>
                            </span>
                        </span>
                        <span class="self-start shrink-0 inline-flex items-center gap-2 rounded-xl <?= $destaque ? 'bg-amber-600' : 'bg-slate-900' ?> px-4 py-2.5 text-sm font-semibold text-white">
                            <span class="js-comunicado-ver">Ver</span>
                            <span class="js-comunicado-fechar hidden">Fechar</span>
                            <i class="js-comunicado-chevron fas fa-chevron-down text-xs"></i>
                        </span>
                    </button>

                    <div class="js-comunicado-body hidden px-4 pb-5 sm:px-6 sm:pb-6">
                        <?php if ($isTemplate): ?>
                            <?php require __DIR__ . '/partials/comunicados/' . $templateKey . '.php'; ?>
                        <?php elseif ($isPdf): ?>
                            <?php if (!empty($item['corpo'])): ?>
                                <div class="kss-rich text-sm text-gray-600 mb-4"><?= rich_html((string) $item['corpo']) ?></div>
                            <?php endif; ?>
                            <div class="overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                                <iframe
                                    data-src="/dashboard/comunicacoes/arquivo?id=<?= (int) $item['id'] ?>#view=FitH"
                                    title="<?= e((string) $item['titulo']) ?>"
                                    class="js-comunicado-pdf w-full bg-white"
                                ></iframe>
                            </div>
                            <p class="mt-2 text-xs text-slate-400">
                                <a href="/dashboard/comunicacoes/arquivo?id=<?= (int) $item['id'] ?>" target="_blank" class="text-blue-600 hover:underline">
                                    Abrir o PDF em tela cheia
                                </a>
                            </p>
                        <?php elseif (!empty($item['corpo'])): ?>
                            <div class="rounded-xl border border-slate-100 bg-slate-50 px-5 py-4">
                                <img src="/assets/img/kss-gestao-360.png" alt="KSS Gestão 360" class="kss-brand-logo h-10 w-auto max-w-[200px] object-contain mb-4">
                                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400 mb-2">Imobiliária KSS</p>
                                <div class="kss-rich text-sm text-gray-700 leading-relaxed"><?= rich_html((string) $item['corpo']) ?></div>
                            </div>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="js-busca-vazio hidden bg-white rounded-2xl border border-slate-100 shadow-sm p-8 text-sm text-slate-500">Nenhum documento corresponde à pesquisa.</p>
    <?php endif; ?>
</div>
<script>
(function () {
    document.querySelectorAll('.js-comunicado').forEach(function (card) {
        var toggle = card.querySelector('.js-comunicado-toggle');
        var body = card.querySelector('.js-comunicado-body');
        var ver = card.querySelector('.js-comunicado-ver');
        var fechar = card.querySelector('.js-comunicado-fechar');
        var chevron = card.querySelector('.js-comunicado-chevron');
        if (!toggle || !body) return;

        toggle.addEventListener('click', function () {
            var aberto = !body.classList.contains('hidden');
            body.classList.toggle('hidden', aberto);
            if (ver) ver.classList.toggle('hidden', !aberto);
            if (fechar) fechar.classList.toggle('hidden', aberto);
            if (chevron) chevron.classList.toggle('fa-chevron-up', !aberto);
            if (chevron) chevron.classList.toggle('fa-chevron-down', aberto);
            if (!aberto) {
                var iframe = card.querySelector('.js-comunicado-pdf');
                if (iframe && !iframe.getAttribute('src')) {
                    iframe.setAttribute('src', iframe.getAttribute('data-src') || '');
                }
            }
        });
    });

    var campo = document.querySelector('.js-busca-comunicados');
    var cards = document.querySelectorAll('.js-comunicado');
    var vazio = document.querySelector('.js-busca-vazio');
    function filtrar() {
        if (!campo) return;
        var q = (campo.value || '').toLowerCase().trim();
        var visiveis = 0;
        cards.forEach(function (card) {
            var blob = card.getAttribute('data-search') || '';
            var ok = q === '' || blob.indexOf(q) !== -1;
            card.classList.toggle('hidden', !ok);
            if (ok) visiveis++;
        });
        if (vazio) vazio.classList.toggle('hidden', visiveis > 0 || cards.length === 0);
    }
    if (campo) {
        campo.addEventListener('input', filtrar);
        filtrar();
    }
})();
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
