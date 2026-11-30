<?php
$titulosPorImobiliaria = $titulosPorImobiliaria ?? [];
if ($titulosPorImobiliaria === []) {
    return;
}
?>
<section class="overflow-hidden rounded-2xl border border-slate-100 bg-white">
    <div class="px-5 py-4 border-b border-slate-100">
        <h4 class="text-sm font-semibold text-slate-900">Valor dos títulos por imobiliária</h4>
        <p class="mt-0.5 text-xs text-slate-500">Quanto cada imobiliária gerou em títulos CAP no período filtrado.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-400 uppercase text-[11px] tracking-wide">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold">Imobiliária</th>
                    <th class="text-right px-5 py-3 font-semibold">Títulos</th>
                    <th class="text-right px-5 py-3 font-semibold">Valor</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($titulosPorImobiliaria as $item): ?>
                    <tr class="hover:bg-slate-50/80">
                        <td class="px-5 py-3 font-medium text-slate-800"><?= e((string) $item['nome']) ?></td>
                        <td class="px-5 py-3 text-right text-slate-700"><?= e(number_format((int) $item['qtd'], 0, ',', '.')) ?></td>
                        <td class="px-5 py-3 text-right font-semibold text-slate-900">$ <?= e(number_format((float) $item['valor'], 2, ',', '.')) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
