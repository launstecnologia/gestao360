<?php
$linhas = [
    ['Incêndio, raio e explosão', 'R$ 150.000,00', 'Edificação'],
    ['Conteúdo (móveis e utensílios)', 'R$ 20.000,00', 'Bens do imóvel'],
    ['Vendaval / granizo', 'R$ 1.000,00', 'Danos estruturais'],
    ['Perda de aluguel', 'R$ 9.000,00', 'Até 6 meses'],
    ['Danos elétricos', 'R$ 1.000,00', 'Instalações'],
    ['Assistência e manutenção 360', 'Incluída', 'Acionamento pelo inquilino'],
];
ob_start();
?>
<p>Prezado(a) inquilino(a),</p>
<p>A <strong>Imobiliária KSS</strong>, em parceria com a KSS, informa a tabela de precificação e coberturas do <strong>Seguro Incêndio</strong> vinculado ao contrato de locação. Estes valores são o modelo de referência para envio ao inquilino.</p>

<div class="rounded-2xl border-2 border-amber-400 bg-amber-50/70 p-4 sm:p-5 shadow-sm">
    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-amber-700">Em destaque</p>
    <h5 class="mt-1 text-base font-semibold text-amber-950">Tabela de precificação — Seguro Incêndio</h5>
    <p class="mt-1 text-xs text-amber-900/80">Modelo Imobiliária KSS. O prêmio mensal sai no boleto de aluguel, conforme o contrato.</p>
    <div class="mt-4 overflow-x-auto rounded-xl border border-amber-200 bg-white">
        <table class="min-w-full text-sm">
            <thead class="bg-amber-100 text-amber-900 uppercase text-[11px] tracking-wide">
                <tr>
                    <th class="text-left px-3 py-3 font-semibold">Cobertura</th>
                    <th class="text-left px-3 py-3 font-semibold">Capital / condição</th>
                    <th class="text-left px-3 py-3 font-semibold">Observação</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-amber-100">
                <?php foreach ($linhas as $linha): ?>
                    <tr>
                        <td class="px-3 py-3 font-semibold text-slate-900"><?= e($linha[0]) ?></td>
                        <td class="px-3 py-3 whitespace-nowrap text-slate-800"><?= e($linha[1]) ?></td>
                        <td class="px-3 py-3 text-slate-500"><?= e($linha[2]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-4 grid sm:grid-cols-2 gap-3 text-sm">
        <div class="rounded-xl bg-white border border-amber-200 px-4 py-3">
            <p class="text-[11px] font-bold uppercase tracking-wide text-amber-700">Como é cobrado</p>
            <p class="mt-1 text-slate-700">O valor do seguro é lançado junto com o aluguel. Não há cobrança avulsa fora do boleto do contrato, salvo comunicação específica da imobiliária.</p>
        </div>
        <div class="rounded-xl bg-white border border-amber-200 px-4 py-3">
            <p class="text-[11px] font-bold uppercase tracking-wide text-amber-700">Onde conferir</p>
            <p class="mt-1 text-slate-700">Limites e vigência estão na apólice/certificado do contrato KSI. Em dúvida, fale com a <strong>Imobiliária KSS</strong>.</p>
        </div>
    </div>
</div>

<p>Este modelo usa a logo da KSS para a imobiliária encaminhar ao inquilino. Se a KSS enviar um PDF oficial atualizado, publique-o nesta mesma área — ele aparece na pesquisa pelo título.</p>
<?php
$slotHtml = ob_get_clean();
$titulo = $item['titulo'] ?? 'Tabela de precificação do Seguro Incêndio';
require dirname(__DIR__) . '/comunicado-carta.php';
