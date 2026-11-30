<?php
$pageTitle = 'Publicar vários comunicados';
$currentPage = 'admin-comunicacoes';
ob_start();
?>
<div class="max-w-4xl space-y-6">
    <div>
        <a href="/admin/comunicacoes" class="inline-flex items-center gap-2 text-sm font-semibold text-stone-600 hover:text-stone-900">
            <i class="fas fa-arrow-left"></i> Voltar para listagem
        </a>
    </div>

    <section class="rounded-lg bg-white border border-stone-200 shadow-sm p-6 md:p-8">
        <form method="post" action="/admin/comunicacoes/lote" enctype="multipart/form-data" class="space-y-8">
            <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">

            <div>
                <h2 class="text-lg font-black text-stone-900">Publicar vários de uma vez</h2>
                <p class="text-sm text-stone-600 mt-1">Envie vários PDFs e/ou vários textos no mesmo salvamento. Cada um vira um card para o cliente.</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1.5">PDFs</label>
                <input type="file" name="pdfs[]" accept="application/pdf,.pdf" multiple
                       class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-stone-100 file:px-3 file:py-1.5">
                <p class="mt-1.5 text-xs text-stone-500">Segure Ctrl (ou Cmd) para escolher vários. O título de cada um sai do nome do arquivo. Máximo 10 MB por PDF.</p>
            </div>

            <div>
                <div class="flex items-center justify-between gap-3 mb-3">
                    <label class="block text-sm font-semibold text-stone-700">Textos</label>
                    <button type="button" id="add-texto" class="inline-flex items-center gap-2 rounded-xl border border-stone-200 px-3 py-1.5 text-xs font-bold text-stone-700 hover:bg-stone-50">
                        <i class="fas fa-plus"></i> Adicionar texto
                    </button>
                </div>
                <div id="textos" class="space-y-4">
                    <?php for ($i = 0; $i < 3; $i++): ?>
                        <div class="texto-item rounded-xl border border-stone-200 p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-semibold uppercase tracking-wide text-stone-400">Texto</p>
                                <button type="button" class="remove-texto text-xs font-bold text-red-600 hover:text-red-700">Remover</button>
                            </div>
                            <input type="text" name="titulo[]" maxlength="255" placeholder="Título"
                                   class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                            <textarea name="corpo[]" rows="5" placeholder="Texto enviado ao cliente" class="kss-editor w-full rounded-xl border border-stone-300 px-4 py-2.5" data-editor-height="200"></textarea>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-semibold text-stone-700">
                <input type="checkbox" name="publicado" value="1" checked class="rounded border-stone-300">
                Publicar agora (visível para o cliente)
            </label>

            <div class="flex justify-end">
                <button type="submit" class="rounded-xl bg-lime-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-lime-700">
                    Publicar todos
                </button>
            </div>
        </form>
    </section>
</div>
<template id="texto-tpl">
    <div class="texto-item rounded-xl border border-stone-200 p-4 space-y-3">
        <div class="flex items-center justify-between">
            <p class="text-xs font-semibold uppercase tracking-wide text-stone-400">Texto</p>
            <button type="button" class="remove-texto text-xs font-bold text-red-600 hover:text-red-700">Remover</button>
        </div>
        <input type="text" name="titulo[]" maxlength="255" placeholder="Título"
               class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
        <textarea name="corpo[]" rows="5" placeholder="Texto enviado ao cliente" class="kss-editor w-full rounded-xl border border-stone-300 px-4 py-2.5" data-editor-height="200"></textarea>
    </div>
</template>
<script>
(function () {
    var wrap = document.getElementById('textos');
    var add = document.getElementById('add-texto');
    var tpl = document.getElementById('texto-tpl');
    if (!wrap || !add || !tpl) return;

    add.addEventListener('click', function () {
        wrap.appendChild(tpl.content.cloneNode(true));
        var areas = wrap.querySelectorAll('textarea.kss-editor');
        if (window.kssAttachEditor && areas.length) {
            window.kssAttachEditor(areas[areas.length - 1]);
        }
    });
    wrap.addEventListener('click', function (ev) {
        var btn = ev.target.closest('.remove-texto');
        if (!btn) return;
        var item = btn.closest('.texto-item');
        if (!item) return;
        var area = item.querySelector('textarea');
        if (area && window.tinymce) {
            var editor = tinymce.get(area.id);
            if (editor) editor.remove();
        }
        item.remove();
    });
})();
</script>
<?php require __DIR__ . '/../../partials/rich-editor.php'; ?>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
