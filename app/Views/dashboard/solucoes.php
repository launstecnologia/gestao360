<?php
$pageTitle = 'Soluções e Benefícios';
$currentPage = 'solucoes';
$itens = $itens ?? [];
$categorias = $categorias ?? [];
$categoriaAtual = trim((string) ($categoriaAtual ?? ''));
$isAdmin = !empty($isAdmin);
$iconTone = static function (string $categoria): array {
    return match (mb_strtolower($categoria)) {
        'seguro' => ['bg' => 'bg-orange-50', 'text' => 'text-orange-600'],
        'assistência', 'assistencia' => ['bg' => 'bg-cyan-50', 'text' => 'text-cyan-600'],
        'capitalização', 'capitalizacao' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600'],
        'garantia' => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-600'],
        'benefício', 'beneficio' => ['bg' => 'bg-violet-50', 'text' => 'text-violet-600'],
        default => ['bg' => 'bg-sky-50', 'text' => 'text-sky-600'],
    };
};
$grupos = [];
foreach ($itens as $item) {
    $grupos[(string) ($item['categoria'] ?? 'Outro')][] = $item;
}
ob_start();
?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-blue-600">KSS</p>
            <h3 class="mt-1 text-2xl font-semibold text-gray-900">Soluções e Benefícios</h3>
            <p class="mt-1 text-sm text-gray-500">Produtos que a imobiliária pode oferecer à carteira. Novos itens entram pelo cadastro da KSS, sem alterar o sistema.</p>
        </div>
        <?php if ($isAdmin): ?>
            <a href="/admin/solucoes" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Gerenciar</a>
        <?php endif; ?>
    </div>

    <?php if ($categorias !== []): ?>
        <div class="flex flex-wrap gap-2">
            <a href="/dashboard/solucoes" class="rounded-full px-3 py-1.5 text-xs font-semibold <?= $categoriaAtual === '' ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' ?>">Todos</a>
            <?php foreach ($categorias as $categoria): ?>
                <a href="/dashboard/solucoes?categoria=<?= e(rawurlencode($categoria)) ?>" class="rounded-full px-3 py-1.5 text-xs font-semibold <?= $categoriaAtual === $categoria ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' ?>">
                    <?= e($categoria) ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($itens === []): ?>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8">
            <h4 class="text-lg font-semibold text-gray-900"><?= $categoriaAtual !== '' ? 'Nenhum produto nesta categoria' : 'Nenhum produto cadastrado' ?></h4>
            <p class="mt-2 text-sm text-gray-500">Quando a KSS incluir um produto para a carteira, ele aparece aqui.</p>
        </div>
    <?php else: ?>
        <?php foreach ($grupos as $categoria => $grupo): ?>
            <section class="space-y-3">
                <?php if (count($grupos) > 1): ?>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-500"><?= e($categoria) ?></h4>
                <?php endif; ?>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($grupo as $item): ?>
                        <?php $tone = $iconTone((string) ($item['categoria'] ?? '')); ?>
                        <article class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
                            <?php $fotos = $item['imagens'] ?? []; ?>
                            <?php if ($fotos !== []): ?>
                                <img src="/dashboard/solucoes/imagem?id=<?= (int) $item['id'] ?>&file=<?= e(rawurlencode((string) $fotos[0]['path'])) ?>" alt="" class="h-44 w-full object-cover bg-slate-100">
                            <?php endif; ?>
                            <div class="p-6 flex flex-col flex-1">
                            <div class="flex items-start justify-between gap-3">
                                <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl <?= e($tone['bg']) ?> <?= e($tone['text']) ?>">
                                    <i class="fas <?= e((string) ($item['icone'] ?? 'fa-box-open')) ?>"></i>
                                </span>
                                <span class="rounded-full bg-slate-50 px-2.5 py-1 text-[11px] font-semibold text-slate-500"><?= e((string) ($item['categoria'] ?? 'Outro')) ?></span>
                            </div>
                            <h4 class="mt-4 text-lg font-semibold text-gray-900"><?= e((string) $item['titulo']) ?></h4>
                            <?php if (!empty($item['subtitulo'])): ?>
                                <p class="mt-1 text-sm font-medium text-slate-700"><?= e((string) $item['subtitulo']) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($item['descricao'])): ?>
                                <div class="kss-rich mt-2 text-sm text-slate-500 leading-relaxed"><?= rich_html((string) $item['descricao']) ?></div>
                            <?php endif; ?>
                            <?php if (count($fotos) > 1): ?>
                                <div class="mt-3 flex gap-2 overflow-x-auto">
                                    <?php foreach (array_slice($fotos, 1) as $foto): ?>
                                        <a href="/dashboard/solucoes/imagem?id=<?= (int) $item['id'] ?>&file=<?= e(rawurlencode((string) $foto['path'])) ?>" target="_blank">
                                            <img src="/dashboard/solucoes/imagem?id=<?= (int) $item['id'] ?>&file=<?= e(rawurlencode((string) $foto['path'])) ?>" alt="" class="h-14 w-14 rounded-lg object-cover bg-slate-100">
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <div class="mt-auto pt-4 flex flex-wrap items-center gap-3">
                                <?php if (!empty($item['arquivo_path'])): ?>
                                    <a href="/dashboard/solucoes/arquivo?id=<?= (int) $item['id'] ?>" target="_blank" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 hover:underline">
                                        <i class="fas fa-file-pdf"></i> Ver material
                                    </a>
                                <?php endif; ?>
                                <?php if (!empty($item['link_url'])): ?>
                                    <a href="<?= e((string) $item['link_url']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 hover:underline">
                                        <?= e((string) ($item['texto_botao'] ?: 'Saiba mais')) ?> <i class="fas fa-arrow-up-right-from-square text-xs"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
