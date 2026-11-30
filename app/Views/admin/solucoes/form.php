<?php
use App\Models\SolucaoModel;

$record = $record ?? [];
$imobiliarias = $imobiliarias ?? [];
$categorias = SolucaoModel::categoriasSugeridas();
$pageTitle = empty($record['id']) ? 'Novo produto' : 'Editar produto';
$currentPage = 'admin-solucoes';
$icones = [
    'fa-box-open' => 'Produto',
    'fa-house-chimney' => 'Residencial',
    'fa-building' => 'Predial',
    'fa-file-shield' => 'Seguro',
    'fa-screwdriver-wrench' => 'Assistência',
    'fa-stamp' => 'Capitalização',
    'fa-file-signature' => 'Garantia',
    'fa-gift' => 'Benefício',
    'fa-paw' => 'Pet',
    'fa-car' => 'Veículo',
];
$iconeAtual = (string) ($record['icone'] ?? 'fa-box-open');
if ($iconeAtual !== '' && !isset($icones[$iconeAtual])) {
    $icones[$iconeAtual] = $iconeAtual;
}
ob_start();
?>
<div class="max-w-3xl space-y-6">
    <a href="/admin/solucoes" class="text-sm font-semibold text-stone-600"><i class="fas fa-arrow-left"></i> Voltar</a>
    <?php if (!empty($error)): ?>
        <p class="rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-800"><?= e((string) $error) ?></p>
    <?php endif; ?>
    <form method="post" action="/admin/solucoes/store" enctype="multipart/form-data" class="rounded-2xl bg-white border border-stone-200 p-6 space-y-4">
        <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">
        <input type="hidden" name="id" value="<?= (int) ($record['id'] ?? 0) ?>">
        <label class="block text-sm font-semibold">Título
            <input name="titulo" required value="<?= e((string) ($record['titulo'] ?? '')) ?>" class="mt-1 w-full rounded-xl border px-3 py-2.5">
        </label>
        <label class="block text-sm font-semibold">Subtítulo
            <input name="subtitulo" value="<?= e((string) ($record['subtitulo'] ?? '')) ?>" placeholder="Uma linha curta, opcional" class="mt-1 w-full rounded-xl border px-3 py-2.5">
        </label>
        <label class="block text-sm font-semibold">Descrição
            <textarea name="descricao" rows="8" class="kss-editor mt-1 w-full rounded-xl border px-3 py-2.5" data-editor-height="280" placeholder="Texto livre para a imobiliária."><?= e((string) ($record['descricao'] ?? '')) ?></textarea>
        </label>
        <div class="space-y-3">
            <p class="text-sm font-semibold">Fotos</p>
            <p class="text-xs text-stone-500">A primeira foto vira a capa. JPG, PNG, WEBP ou GIF, até 10 MB cada. Até 12 fotos no total.</p>
            <?php if (!empty($record['imagens'])): ?>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <?php foreach ($record['imagens'] as $i => $foto): ?>
                        <label class="block rounded-xl border border-stone-200 overflow-hidden">
                            <img src="/dashboard/solucoes/imagem?id=<?= (int) ($record['id'] ?? 0) ?>&file=<?= e(rawurlencode((string) $foto['path'])) ?>" alt="" class="h-28 w-full object-cover bg-stone-100">
                            <span class="flex items-center gap-2 px-2 py-2 text-xs text-stone-600">
                                <input type="checkbox" name="remover_fotos[]" value="<?= e((string) $foto['path']) ?>">
                                <?= $i === 0 ? 'Capa · remover' : 'Remover' ?>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <input type="file" name="fotos[]" accept="image/jpeg,image/png,image/webp,image/gif,.jpg,.jpeg,.png,.webp,.gif" multiple class="block w-full text-sm">
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            <label class="block text-sm font-semibold">Categoria
                <input name="categoria" list="categorias-solucao" value="<?= e((string) ($record['categoria'] ?? '')) ?>" placeholder="Ex.: Seguro" class="mt-1 w-full rounded-xl border px-3 py-2.5">
                <datalist id="categorias-solucao">
                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?= e($categoria) ?>"></option>
                    <?php endforeach; ?>
                </datalist>
            </label>
            <label class="block text-sm font-semibold">Ícone
                <select name="icone" class="mt-1 w-full rounded-xl border px-3 py-2.5">
                    <?php foreach ($icones as $classe => $label): ?>
                        <option value="<?= e($classe) ?>" <?= $iconeAtual === $classe ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <label class="block text-sm font-semibold">Imobiliária (vazio = todas)
            <select name="imobiliaria_id" class="mt-1 w-full rounded-xl border px-3 py-2.5">
                <option value="">Todas</option>
                <?php foreach ($imobiliarias as $imob): ?>
                    <option value="<?= (int) $imob['id'] ?>" <?= ((int) ($record['imobiliaria_id'] ?? 0) === (int) $imob['id']) ? 'selected' : '' ?>><?= e((string) $imob['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <div class="grid md:grid-cols-2 gap-4">
            <label class="block text-sm font-semibold">Link
                <input type="url" name="link_url" value="<?= e((string) ($record['link_url'] ?? '')) ?>" placeholder="https://" class="mt-1 w-full rounded-xl border px-3 py-2.5">
            </label>
            <label class="block text-sm font-semibold">Texto do botão
                <input name="texto_botao" value="<?= e((string) ($record['texto_botao'] ?? '')) ?>" placeholder="Saiba mais" class="mt-1 w-full rounded-xl border px-3 py-2.5">
            </label>
        </div>
        <label class="block text-sm font-semibold">Material PDF
            <input type="file" name="arquivo" accept="application/pdf,.pdf" class="mt-1 w-full text-sm">
            <?php if (!empty($record['arquivo_nome'])): ?>
                <span class="mt-2 flex items-center gap-2 text-xs text-stone-500">
                    <input type="checkbox" name="remover_pdf" value="1"> Remover <?= e((string) $record['arquivo_nome']) ?>
                </span>
            <?php endif; ?>
        </label>
        <div class="grid md:grid-cols-2 gap-4">
            <label class="text-sm font-semibold">Ordem<input type="number" name="ordem" value="<?= (int) ($record['ordem'] ?? 0) ?>" class="mt-1 w-full rounded-xl border px-3 py-2.5"></label>
            <label class="flex items-end gap-2 text-sm font-semibold pb-2"><input type="checkbox" name="publicado" value="1" <?= !empty($record['publicado']) || empty($record['id']) ? 'checked' : '' ?>> Publicado</label>
        </div>
        <div class="flex justify-end"><button class="rounded-xl bg-lime-600 px-5 py-2.5 text-sm font-bold text-white">Salvar</button></div>
    </form>
</div>
<?php require __DIR__ . '/../../partials/rich-editor.php'; ?>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
