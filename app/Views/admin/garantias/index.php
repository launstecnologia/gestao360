<?php
$pageTitle = 'BI Garantias';
$currentPage = 'admin-garantias';
$rows = $rows ?? [];
$contratos = $contratos ?? [];
$imobiliarias = $imobiliarias ?? [];
ob_start();
?>
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h3 class="text-xl font-semibold text-stone-900">Lançamentos de consultores</h3>
        <div class="flex flex-col sm:flex-row sm:flex-wrap gap-2">
            <a href="/admin/bi/importar" class="rounded-xl border border-lime-300 bg-lime-50 px-4 py-2.5 text-sm font-bold text-lime-800">Importar planilha</a>
            <a href="/dashboard/garantias" class="rounded-xl border border-stone-200 bg-white px-4 py-2.5 text-sm font-bold text-stone-700">Ver dashboard</a>
            <a href="/admin/garantias/form" class="rounded-xl bg-lime-600 px-4 py-2.5 text-sm font-bold text-white">Novo lançamento</a>
        </div>
    </div>
    <section class="rounded-2xl bg-white border border-stone-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-stone-50 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="text-left px-4 py-3">Data</th>
                        <th class="text-left px-4 py-3">Consultor</th>
                        <th class="text-left px-4 py-3">Cotações gerais</th>
                        <th class="text-left px-4 py-3">Cotações individuais</th>
                        <th class="text-left px-4 py-3">Pré</th>
                        <th class="text-left px-4 py-3">Recusados</th>
                        <th class="text-left px-4 py-3">Apólices</th>
                        <th class="text-left px-4 py-3">Títulos CAP</th>
                        <th class="text-right px-4 py-3">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td class="px-4 py-3"><?= e(date('d/m/Y', strtotime((string) $row['ref_date']))) ?></td>
                            <td class="px-4 py-3 font-semibold"><?= e((string) $row['consultor']) ?></td>
                            <td class="px-4 py-3"><?= (int) $row['cotacoes'] ?></td>
                            <td class="px-4 py-3"><?= (int) ($row['cotacoes_individuais'] ?? $row['cotacoes']) ?></td>
                            <td class="px-4 py-3"><?= (int) $row['pre_aprovados'] ?></td>
                            <td class="px-4 py-3"><?= (int) $row['recusados'] ?></td>
                            <td class="px-4 py-3"><?= (int) $row['apolices_emitidas'] ?></td>
                            <td class="px-4 py-3"><?= (int) $row['titulos_capitalizacao'] ?></td>
                            <td class="px-4 py-3 text-right">
                                <a href="/admin/garantias/form?id=<?= (int) $row['id'] ?>" class="text-xs font-bold text-cyan-700">Editar</a>
                                <form method="post" action="/admin/garantias/delete" class="inline" onsubmit="return confirm('Excluir?');">
                                    <input type="hidden" name="_csrf" value="<?= e((string) $_SESSION['_csrf']) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                    <button class="text-xs font-bold text-red-700">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-2xl bg-white border border-stone-200 p-6 space-y-4">
        <h3 class="text-lg font-semibold text-stone-900">Contratos sem aceitação</h3>
        <form method="post" action="/admin/garantias/contratos" class="grid md:grid-cols-3 gap-3">
            <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">
            <select name="imobiliaria_id" class="rounded-xl border px-3 py-2.5 text-sm">
                <?php foreach ($imobiliarias as $imob): ?>
                    <option value="<?= (int) $imob['id'] ?>"><?= e((string) $imob['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <input name="contrato_ksi" placeholder="Contrato KSI" class="rounded-xl border px-3 py-2.5 text-sm">
            <input name="inquilino" placeholder="Inquilino" class="rounded-xl border px-3 py-2.5 text-sm">
            <input name="endereco" placeholder="Endereço" class="md:col-span-2 rounded-xl border px-3 py-2.5 text-sm">
            <select name="tipo" class="rounded-xl border px-3 py-2.5 text-sm">
                <option value="residencial">Residencial</option>
                <option value="comercial">Comercial</option>
            </select>
            <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="notificado" value="1"> Notificado</label>
            <input name="observacoes" placeholder="Observações" class="md:col-span-2 rounded-xl border px-3 py-2.5 text-sm">
            <button class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white">Incluir contrato</button>
        </form>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-stone-50 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="text-left px-3 py-2">Contrato</th>
                        <th class="text-left px-3 py-2">Inquilino</th>
                        <th class="text-left px-3 py-2">Tipo</th>
                        <th class="text-right px-3 py-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach ($contratos as $row): ?>
                        <tr>
                            <td class="px-3 py-2 font-semibold"><?= e((string) $row['contrato_ksi']) ?></td>
                            <td class="px-3 py-2"><?= e((string) $row['inquilino']) ?></td>
                            <td class="px-3 py-2"><?= e((string) $row['tipo']) ?></td>
                            <td class="px-3 py-2 text-right">
                                <form method="post" action="/admin/garantias/contratos/delete" onsubmit="return confirm('Excluir?');">
                                    <input type="hidden" name="_csrf" value="<?= e((string) $_SESSION['_csrf']) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                    <button class="text-xs font-bold text-red-700">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
