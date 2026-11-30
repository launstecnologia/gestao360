<?php
ob_start();
?>
<p>Prezado(a) inquilino(a),</p>
<p>A <strong>Imobiliária KSS</strong> comunica que o imóvel locado conta com <strong>Seguro Incêndio</strong> contratado em parceria com a KSS. A proteção faz parte do contrato de locação e vale enquanto o contrato estiver vigente e o seguro em dia.</p>
<p>O seguro cobre, dentro dos limites da apólice, danos causados por incêndio, raio e explosão, além de proteções complementares (conteúdo, vendaval, perda de aluguel e danos elétricos), conforme a tabela de precificação publicada nesta área.</p>
<ul class="list-disc pl-5 space-y-1">
    <li>A contratação e o acompanhamento são feitos pela imobiliária, com suporte da KSS.</li>
    <li>O inquilino não precisa negociar com a seguradora: a tratativa fica no KSI, nas ocorrências do contrato.</li>
    <li>Qualquer alteração no uso do imóvel (obras, mudança de atividade) deve ser informada à Imobiliária KSS.</li>
</ul>
<p>Guarde este comunicado junto ao contrato. A tabela de precificação, em destaque nesta página, traz os capitais do modelo da Imobiliária KSS.</p>
<p>Atenciosamente,<br><strong>Imobiliária KSS</strong><br>em parceria com a KSS</p>
<?php
$slotHtml = ob_get_clean();
$titulo = $item['titulo'] ?? 'Seguro Incêndio: o que está coberto no seu contrato';
require dirname(__DIR__) . '/comunicado-carta.php';
