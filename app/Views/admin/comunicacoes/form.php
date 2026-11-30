<?php
$mode = $mode ?? 'create';
$record = $record ?? [];
$isEdit = $mode === 'edit';
$pageTitle = $isEdit ? 'Editar comunicado' : 'Novo comunicado';
$currentPage = 'admin-comunicacoes';
$tipo = (string) ($record['tipo'] ?? 'texto');
ob_start();
?>
<div class="max-w-4xl space-y-6">
    <div>
        <a href="/admin/comunicacoes" class="inline-flex items-center gap-2 text-sm font-semibold text-stone-600 hover:text-stone-900">
            <i class="fas fa-arrow-left"></i> Voltar para listagem
        </a>
    </div>

    <section class="rounded-lg bg-white border border-stone-200 shadow-sm p-6 md:p-8">
        <form method="post"
              action="<?= $isEdit ? '/admin/comunicacoes/edit' : '/admin/comunicacoes/create' ?>"
              enctype="multipart/form-data"
              class="space-y-5"
              id="comunicacao-form">
            <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">
            <?php if ($isEdit): ?>
                <input type="hidden" name="id" value="<?= (int) ($record['id'] ?? 0) ?>">
            <?php endif; ?>

            <div>
                <h2 class="text-lg font-black text-stone-900"><?= $isEdit ? 'Editar comunicado' : 'Novo comunicado' ?></h2>
                <p class="text-sm text-stone-600 mt-1">Texto ou PDF para o inquilino. Modelos da KSS já vêm com logo e o nome fictício Imobiliária KSS. Só o que estiver publicado fica visível.</p>
                <?php if (!empty($record['template_key'])): ?>
                    <p class="mt-2 text-xs text-amber-800 bg-amber-50 border border-amber-100 rounded-lg px-3 py-2">Este é um modelo KSS. O layout (logo e texto) é fixo; você pode alterar título, ordem e destaque. Para o PDF oficial da KSS, publique um novo item do tipo PDF.</p>
                <?php endif; ?>
            </div>

            <div>
                <p class="block text-sm font-semibold text-stone-700 mb-2">Tipo</p>
                <div class="flex flex-wrap gap-3">
                    <label class="inline-flex items-center gap-2 rounded-xl border border-stone-200 px-4 py-2.5 text-sm cursor-pointer">
                        <input type="radio" name="tipo" value="texto" <?= $tipo !== 'pdf' ? 'checked' : '' ?> class="tipo-radio">
                        Texto
                    </label>
                    <label class="inline-flex items-center gap-2 rounded-xl border border-stone-200 px-4 py-2.5 text-sm cursor-pointer">
                        <input type="radio" name="tipo" value="pdf" <?= $tipo === 'pdf' ? 'checked' : '' ?> class="tipo-radio">
                        PDF
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1.5">Título</label>
                <input type="text" name="titulo" required maxlength="255"
                       value="<?= e((string) ($record['titulo'] ?? '')) ?>"
                       class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
            </div>

            <div id="campo-texto">
                <label class="block text-sm font-semibold text-stone-700 mb-1.5">Texto</label>
                <textarea name="corpo" rows="10" class="kss-editor w-full rounded-xl border border-stone-300 px-4 py-2.5" data-editor-height="320"><?= e((string) ($record['corpo'] ?? '')) ?></textarea>
                <p class="mt-1.5 text-xs text-stone-500">No PDF, este campo vira uma descrição opcional. O botão de imagem envia fotos.</p>
            </div>

            <div id="campo-pdf">
                <label class="block text-sm font-semibold text-stone-700 mb-1.5">Arquivo PDF</label>
                <input type="file" name="arquivo" accept="application/pdf,.pdf"
                       class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-stone-100 file:px-3 file:py-1.5">
                <?php if ($isEdit && ($record['tipo'] ?? '') === 'pdf' && !empty($record['arquivo_nome'])): ?>
                    <p class="mt-1.5 text-xs text-stone-500">
                        Arquivo atual: <?= e((string) $record['arquivo_nome']) ?>. Envie outro só se quiser substituir.
                    </p>
                <?php else: ?>
                    <p class="mt-1.5 text-xs text-stone-500">Máximo 10 MB. O PDF abre na página de Comunicações para leitura.</p>
                <?php endif; ?>
            </div>

            <div class="grid md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-1.5">Ordem</label>
                    <input type="number" name="ordem" value="<?= (int) ($record['ordem'] ?? 0) ?>"
                           class="w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500">
                    <p class="mt-1.5 text-xs text-stone-500">Menor número aparece primeiro.</p>
                </div>
                <div class="flex flex-col justify-end gap-3 pb-1">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-stone-700">
                        <input type="checkbox" name="publicado" value="1" <?= !empty($record['publicado']) || !$isEdit ? 'checked' : '' ?> class="rounded border-stone-300">
                        Publicado (visível para a imobiliária)
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-stone-700">
                        <input type="checkbox" name="destaque" value="1" <?= !empty($record['destaque']) ? 'checked' : '' ?> class="rounded border-stone-300">
                        Destacar (tabela de precificação / documento principal)
                    </label>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="rounded-xl bg-lime-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-lime-700">
                    Salvar
                </button>
            </div>
        </form>
    </section>
</div>
<script>
(function () {
    var radios = document.querySelectorAll('.tipo-radio');
    var pdf = document.getElementById('campo-pdf');
    function sync() {
        var tipo = document.querySelector('.tipo-radio:checked');
        pdf.style.display = tipo && tipo.value === 'pdf' ? 'block' : 'none';
    }
    radios.forEach(function (el) { el.addEventListener('change', sync); });
    sync();
})();
</script>
<?php require __DIR__ . '/../../partials/rich-editor.php'; ?>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
