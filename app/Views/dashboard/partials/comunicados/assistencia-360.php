<?php
ob_start();
?>
<p>Prezado(a) inquilino(a),</p>
<p>A <strong>Imobiliária KSS</strong> informa que o contrato conta com a <strong>Assistência 360</strong> da KSS: manutenções emergenciais e serviços para o imóvel, acionados pelo inquilino, sem custo extra nas coberturas previstas.</p>
<p><strong>Como solicitar</strong></p>
<ol class="list-decimal pl-5 space-y-1">
    <li>Acesse o link de assistência enviado pela imobiliária (Assist 360).</li>
    <li>Informe o problema (elétrica, hidráulica, chaveiro, vidros etc.).</li>
    <li>Acompanhe o atendimento pelo mesmo canal. A Imobiliária KSS e a KSS recebem o protocolo.</li>
</ol>
<p>Use a assistência para consertos pontuais. Danos de sinistro (incêndio, vendaval, danos elétricos de grande porte) seguem o comunicado de sinistro e a apólice.</p>
<p>Em caso de dúvida sobre o que está coberto, fale com a <strong>Imobiliária KSS</strong> antes de contratar um prestador por conta própria.</p>
<p>Atenciosamente,<br><strong>Imobiliária KSS</strong></p>
<?php
$slotHtml = ob_get_clean();
$titulo = $item['titulo'] ?? 'Assistência 360: como pedir manutenção do imóvel';
require dirname(__DIR__) . '/comunicado-carta.php';
