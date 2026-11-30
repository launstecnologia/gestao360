<?php
/** Carta-modelo KSS para comunicados ao inquilino. Espera $titulo e $slotHtml. */
$imobiliariaModelo = 'Imobiliária KSS';
$tituloCarta = (string) ($titulo ?? 'Comunicado');
$slotHtml = (string) ($slotHtml ?? '');
?>
<article class="js-carta-kss rounded-xl border border-slate-200 bg-white overflow-hidden">
    <header class="px-5 sm:px-8 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-slate-50">
        <img src="/assets/img/kss-gestao-360.png" alt="KSS Gestão 360" class="kss-brand-logo h-12 w-auto max-w-[220px] object-contain">
        <div class="sm:text-right">
            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-slate-400">Modelo de comunicado</p>
            <p class="mt-1 text-base font-semibold text-slate-900"><?= e($imobiliariaModelo) ?></p>
        </div>
    </header>
    <div class="px-5 sm:px-8 py-6 space-y-4 text-sm text-slate-700 leading-relaxed">
        <p class="text-xs text-slate-400"><?= e($imobiliariaModelo) ?> · comunicado ao inquilino</p>
        <h4 class="text-lg font-semibold text-slate-900"><?= e($tituloCarta) ?></h4>
        <?= $slotHtml ?>
        <footer class="pt-4 border-t border-slate-100 text-xs text-slate-400 space-y-1">
            <p>Documento modelo da KSS, com nome fictício <strong class="text-slate-600"><?= e($imobiliariaModelo) ?></strong>. A imobiliária pode copiar o texto e substituir o nome antes de enviar ao inquilino.</p>
            <p>KSS Soluções · comunicação e processos no KSI (ocorrências do contrato).</p>
        </footer>
    </div>
</article>
