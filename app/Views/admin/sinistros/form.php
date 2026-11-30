<?php
$tipo = $tipo ?? 'sinistro';
$record = $record ?? [];
$imobiliarias = $imobiliarias ?? [];
$pageTitle = $tipo === 'titulo' ? 'Título de capitalização' : 'Sinistro';
$currentPage = 'admin-sinistros';
$isTitulo = $tipo === 'titulo';
ob_start();
?>
<?php $field = 'mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#7c9e30]/30 focus:border-[#7c9e30]'; ?>
<div class="max-w-4xl space-y-6">
    <a href="/admin/sinistros" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-slate-800"><i class="fas fa-arrow-left text-xs"></i> Voltar</a>
    <div>
        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#7c9e30]">Sinistros</p>
        <h3 class="mt-1 text-2xl font-semibold text-slate-900"><?= e($pageTitle) ?></h3>
    </div>
    <form method="post" action="/admin/sinistros/store" class="rounded-2xl border border-slate-200 bg-white p-6 space-y-4">
        <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">
        <input type="hidden" name="tipo" value="<?= e($tipo) ?>">
        <input type="hidden" name="id" value="<?= (int) ($record['id'] ?? 0) ?>">
        <label class="block text-sm font-semibold">Imobiliária
            <select name="imobiliaria_id" class="<?= e($field) ?>">
                <?php foreach ($imobiliarias as $imob): ?>
                    <option value="<?= (int) $imob['id'] ?>" <?= ((int) ($record['imobiliaria_id'] ?? 0) === (int) $imob['id']) ? 'selected' : '' ?>><?= e((string) $imob['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <?php if ($isTitulo): ?>
            <div class="grid md:grid-cols-2 gap-4">
                <label class="text-sm font-semibold">Status
                    <select name="status" class="<?= e($field) ?>">
                        <option value="cancelado" <?= ($record['status'] ?? '') === 'cancelado' ? 'selected' : '' ?>>Cancelado</option>
                        <option value="resgatado" <?= ($record['status'] ?? '') === 'resgatado' ? 'selected' : '' ?>>Resgatado</option>
                    </select>
                </label>
                <label class="text-sm font-semibold">Contrato KSI<input name="contrato_ksi" value="<?= e((string) ($record['contrato_ksi'] ?? '')) ?>" class="<?= e($field) ?>"></label>
                <label class="text-sm font-semibold">Valor<input name="valor" value="<?= e((string) ($record['valor'] ?? '')) ?>" class="<?= e($field) ?>"></label>
                <label class="text-sm font-semibold">Beneficiário<input name="beneficiario" value="<?= e((string) ($record['beneficiario'] ?? '')) ?>" class="<?= e($field) ?>"></label>
                <label class="text-sm font-semibold">Data cancelamento<input type="date" name="data_cancelamento" value="<?= e((string) ($record['data_cancelamento'] ?? '')) ?>" class="<?= e($field) ?>"></label>
                <label class="text-sm font-semibold">Data resgate<input type="date" name="data_resgate" value="<?= e((string) ($record['data_resgate'] ?? '')) ?>" class="<?= e($field) ?>"></label>
            </div>
        <?php else: ?>
            <div class="grid md:grid-cols-2 gap-4">
                <label class="text-sm font-semibold">Módulo
                    <select name="produto" class="<?= e($field) ?>">
                        <?php foreach (($modulos ?? []) as $moduloOpt): ?>
                            <?php if (($moduloOpt['layout'] ?? '') !== 'sinistro') continue; ?>
                            <option value="<?= e((string) $moduloOpt['slug']) ?>" <?= ($record['produto'] ?? '') === $moduloOpt['slug'] ? 'selected' : '' ?>><?= e((string) $moduloOpt['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="text-sm font-semibold">Status
                    <select name="status" class="<?= e($field) ?>">
                        <?php foreach (['aberto', 'cancelado', 'indenizado'] as $st): ?>
                            <option value="<?= $st ?>" <?= ($record['status'] ?? '') === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="text-sm font-semibold">Contrato KSI<input name="contrato_ksi" value="<?= e((string) ($record['contrato_ksi'] ?? '')) ?>" class="<?= e($field) ?>"></label>
                <label class="text-sm font-semibold">Inquilino<input name="inquilino" value="<?= e((string) ($record['inquilino'] ?? '')) ?>" class="<?= e($field) ?>"></label>
                <label class="text-sm font-semibold md:col-span-2">Endereço<input name="endereco" value="<?= e((string) ($record['endereco'] ?? '')) ?>" class="<?= e($field) ?>"></label>
                <label class="text-sm font-semibold">Cobertura<input name="cobertura" value="<?= e((string) ($record['cobertura'] ?? '')) ?>" class="<?= e($field) ?>"></label>
                <label class="text-sm font-semibold">Beneficiário<input name="beneficiario" value="<?= e((string) ($record['beneficiario'] ?? '')) ?>" class="<?= e($field) ?>"></label>
                <label class="text-sm font-semibold">Valor reclamado<input name="valor_reclamado" value="<?= e((string) ($record['valor_reclamado'] ?? '')) ?>" class="<?= e($field) ?>"></label>
                <label class="text-sm font-semibold">Valor indenizado<input name="valor_indenizado" value="<?= e((string) ($record['valor_indenizado'] ?? '')) ?>" class="<?= e($field) ?>"></label>
                <label class="text-sm font-semibold">Data reclamação<input type="date" name="data_reclamacao" value="<?= e((string) ($record['data_reclamacao'] ?? '')) ?>" class="<?= e($field) ?>"></label>
                <label class="text-sm font-semibold">Data abertura<input type="date" name="data_abertura" value="<?= e((string) ($record['data_abertura'] ?? '')) ?>" class="<?= e($field) ?>"></label>
                <label class="text-sm font-semibold">Data indenização<input type="date" name="data_indenizacao" value="<?= e((string) ($record['data_indenizacao'] ?? '')) ?>" class="<?= e($field) ?>"></label>
            </div>
        <?php endif; ?>
        <label class="block text-sm font-semibold">Observações<textarea name="observacoes" rows="3" class="<?= e($field) ?>"><?= e((string) ($record['observacoes'] ?? '')) ?></textarea></label>
        <div class="flex justify-end border-t border-slate-100 pt-4"><button class="rounded-xl bg-[#7c9e30] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#6d8b28]">Salvar</button></div>
    </form>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
