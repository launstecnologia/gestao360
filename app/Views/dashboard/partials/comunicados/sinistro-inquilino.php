<?php
ob_start();
?>
<p>Prezado(a) inquilino(a),</p>
<p>Se ocorrer um sinistro no imóvel (incêndio, explosão, vendaval, danos elétricos ou outro evento coberto), a <strong>Imobiliária KSS</strong> e a KSS conduzem o processo até a indenização. Siga estes passos:</p>
<ol class="list-decimal pl-5 space-y-1">
    <li>Garanta a segurança das pessoas e acione bombeiros ou polícia, se necessário.</li>
    <li>Avise a Imobiliária KSS assim que possível. Não descarte bens danificados.</li>
    <li>Fotografe o local e os danos, sem fazer reparos definitivos.</li>
    <li>A imobiliária registra a ocorrência no contrato KSI. Toda a comunicação com a seguradora fica com a KSS.</li>
</ol>
<p>Não autorize obras definitivas nem acerte valores com prestadores antes da orientação da seguradora. Documentos, prazos e tratativas ficam nas ocorrências do contrato no KSI.</p>
<p>Atenciosamente,<br><strong>Imobiliária KSS</strong><br>em parceria com a KSS</p>
<?php
$slotHtml = ob_get_clean();
$titulo = $item['titulo'] ?? 'Se acontecer um sinistro: passo a passo para o inquilino';
require dirname(__DIR__) . '/comunicado-carta.php';
