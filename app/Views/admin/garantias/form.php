<?php
$record = $record ?? [];
$imobiliarias = $imobiliarias ?? [];
$pageTitle = empty($record['id']) ? 'Novo lançamento' : 'Editar lançamento';
$currentPage = 'admin-garantias';
ob_start();
?>
<div class="max-w-4xl space-y-6">
    <a href="/admin/garantias" class="text-sm font-semibold text-stone-600"><i class="fas fa-arrow-left"></i> Voltar</a>
    <form method="post" action="/admin/garantias/store" class="rounded-2xl bg-white border border-stone-200 p-6 grid md:grid-cols-2 gap-4">
        <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">
        <input type="hidden" name="id" value="<?= (int) ($record['id'] ?? 0) ?>">
        <label class="text-sm font-semibold">Imobiliária
            <select name="imobiliaria_id" class="mt-1 w-full rounded-xl border px-3 py-2.5">
                <?php foreach ($imobiliarias as $imob): ?>
                    <option value="<?= (int) $imob['id'] ?>" <?= ((int) ($record['imobiliaria_id'] ?? 0) === (int) $imob['id']) ? 'selected' : '' ?>><?= e((string) $imob['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="text-sm font-semibold">Consultor<input name="consultor" required value="<?= e((string) ($record['consultor'] ?? '')) ?>" class="mt-1 w-full rounded-xl border px-3 py-2.5"></label>
        <label class="text-sm font-semibold">Data<input type="date" name="ref_date" value="<?= e((string) ($record['ref_date'] ?? date('Y-m-d'))) ?>" class="mt-1 w-full rounded-xl border px-3 py-2.5"></label>
        <label class="text-sm font-semibold">Cotações gerais<input type="number" min="0" name="cotacoes" value="<?= (int) ($record['cotacoes'] ?? 0) ?>" class="mt-1 w-full rounded-xl border px-3 py-2.5"></label>
        <label class="text-sm font-semibold">Cotações individuais<input type="number" min="0" name="cotacoes_individuais" value="<?= (int) ($record['cotacoes_individuais'] ?? $record['cotacoes'] ?? 0) ?>" class="mt-1 w-full rounded-xl border px-3 py-2.5"></label>
        <label class="text-sm font-semibold">Pré-aprovados<input type="number" min="0" name="pre_aprovados" value="<?= (int) ($record['pre_aprovados'] ?? 0) ?>" class="mt-1 w-full rounded-xl border px-3 py-2.5"></label>
        <label class="text-sm font-semibold">Recusados<input type="number" min="0" name="recusados" value="<?= (int) ($record['recusados'] ?? 0) ?>" class="mt-1 w-full rounded-xl border px-3 py-2.5"></label>
        <label class="text-sm font-semibold">Apólices emitidas<input type="number" min="0" name="apolices_emitidas" value="<?= (int) ($record['apolices_emitidas'] ?? 0) ?>" class="mt-1 w-full rounded-xl border px-3 py-2.5"></label>
        <label class="text-sm font-semibold">Títulos CAP<input type="number" min="0" name="titulos_capitalizacao" value="<?= (int) ($record['titulos_capitalizacao'] ?? 0) ?>" class="mt-1 w-full rounded-xl border px-3 py-2.5"></label>
        <p class="md:col-span-2 text-xs text-stone-500">Os valores são sempre o da parcela. O total do funil soma essas parcelas.</p>
        <label class="text-sm font-semibold">Valor da parcela — cotações gerais ($)<input name="valor_cotacoes" value="<?= e((string) ($record['valor_cotacoes'] ?? '')) ?>" class="mt-1 w-full rounded-xl border px-3 py-2.5"></label>
        <label class="text-sm font-semibold">Valor da parcela — cotações individuais ($)<input name="valor_cotacoes_individuais" value="<?= e((string) ($record['valor_cotacoes_individuais'] ?? $record['valor_cotacoes'] ?? '')) ?>" class="mt-1 w-full rounded-xl border px-3 py-2.5"></label>
        <label class="text-sm font-semibold">Valor da parcela — pré-aprovados ($)<input name="valor_pre_aprovados" value="<?= e((string) ($record['valor_pre_aprovados'] ?? '')) ?>" class="mt-1 w-full rounded-xl border px-3 py-2.5"></label>
        <label class="text-sm font-semibold">Valor da parcela — recusados ($)<input name="valor_recusados" value="<?= e((string) ($record['valor_recusados'] ?? '')) ?>" class="mt-1 w-full rounded-xl border px-3 py-2.5"></label>
        <label class="text-sm font-semibold">Valor da parcela — apólices ($)<input name="valor_apolices" value="<?= e((string) ($record['valor_apolices'] ?? '')) ?>" class="mt-1 w-full rounded-xl border px-3 py-2.5"></label>
        <label class="text-sm font-semibold">Valor da parcela — títulos CAP ($)<input name="valor_titulos" value="<?= e((string) ($record['valor_titulos'] ?? '')) ?>" class="mt-1 w-full rounded-xl border px-3 py-2.5"></label>
        <div class="md:col-span-2 flex justify-end"><button class="rounded-xl bg-lime-600 px-5 py-2.5 text-sm font-bold text-white">Salvar</button></div>
    </form>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
