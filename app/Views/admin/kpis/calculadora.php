<?php
$pageTitle = 'Calculadora';
$currentPage = 'admin-calculadora';
ob_start();
?>
<link rel="stylesheet" href="/assets/css/kss-calculadora.css?v=20261126c">

<section id="kss-calculadora" class="kss-sim">
    <div class="kss-hero">
        <img class="kss-hero-logo" src="/assets/img/logo-kss.jpg?v=20261111" alt="Logo oficial KSS">
        <div>
            <h1>Calculadora KSS-360</h1>
            <p>Calculadora e Proposta Comercial</p>
            <p>A ferramenta inovadora para monetizar sua carteira com a melhor proteção e benefícios.</p>
            <div class="kss-hero-actions">
                <button type="button" id="calc-zerar" class="kss-hero-reset">↻ Nova simulação · Zerar tudo</button>
                <button type="button" id="calc-salvar" class="kss-hero-reset">Salvar simulação</button>
                <button type="button" id="calc-historico" class="kss-hero-reset">Histórico de simulações</button>
            </div>
        </div>
        <img class="kss-mascot" src="/assets/img/kessi.png?v=20261111" alt="Kessi, mascote da KSS, de corpo inteiro">
    </div>

    <div class="kss-wizard-intro">
        <span class="kss-eyebrow">Simulação comercial guiada</span>
        <h2>Duas etapas de preenchimento. Um comparativo completo.</h2>
        <p>Informe os dados da imobiliária e da carteira; depois compare os repasses e benefícios em uma única visão.</p>
    </div>

    <div class="kss-wizard-layout">
        <div class="kss-wizard-work">
            <nav class="kss-calc-steps" aria-label="Etapas da calculadora">
                <button type="button" data-calc-goto="0" aria-label="Ir para etapa 1: Imobiliária"><span class="kss-calc-num">1</span><span class="kss-calc-name">Imobiliária</span></button>
                <button type="button" data-calc-goto="1" aria-label="Ir para etapa 2: Dados da carteira"><span class="kss-calc-num">2</span><span class="kss-calc-name">Dados da carteira</span></button>
                <button type="button" data-calc-goto="2" aria-label="Ir para etapa 3: Comparativo KSS"><span class="kss-calc-num">3</span><span class="kss-calc-name">Comparativo KSS</span></button>
                <button type="button" data-calc-goto="3" aria-label="Ir para etapa 4: Tabelas"><span class="kss-calc-num">4</span><span class="kss-calc-name">Tabelas</span></button>
            </nav>

            <div class="kss-calc-step" data-calc-step="0">
                <div class="kss-step-head"><span class="kss-eyebrow">Questionário · etapa 1 de 2</span><p>Identificação</p></div>
                <h2>Quem é a imobiliária?</h2>
                <p class="kss-help">Dados de contato para identificar a simulação.</p>
                <div class="kss-fields">
                    <label>Imobiliária<input id="calc-agency" placeholder="Nome da imobiliária" maxlength="120"></label>
                    <label>Responsável<input id="calc-responsible" placeholder="Responsável" maxlength="120"></label>
                    <label>Celular<input id="calc-phone" placeholder="(16) 99999-9999" maxlength="20"></label>
                    <label>E-mail<input id="calc-email" type="email" placeholder="email@imobiliaria.com.br" maxlength="160"></label>
                </div>
                <div class="kss-footer">
                    <span class="kss-footer-hint">Seus dados serão mantidos durante a navegação.</span>
                    <button type="button" class="kss-next" data-calc-goto="1">Continuar →</button>
                </div>
            </div>

            <div class="kss-calc-step" data-calc-step="1" hidden>
                <div class="kss-step-head"><span class="kss-eyebrow">Questionário · etapa 2 de 2</span><p>Carteira e repasses</p></div>
                <h2>Dados para a comparação</h2>
                <p class="kss-help">Preencha a carteira e a situação atual. O comparativo é calculado automaticamente.</p>
                <div class="kss-fields">
                    <label class="kss-span-2">Imóveis administrados (ADM)<input id="calc-units" data-kss-num="0" inputmode="numeric" placeholder="0"></label>
                    <details class="kss-mix">
                        <summary>Composição dos imóveis · editar percentuais</summary>
                        <div class="kss-mix-body">
                            <div class="kss-mix-grid">
                                <label>Apartamentos <input id="calc-mix-apto" data-kss-num="2" inputmode="decimal" value="50" aria-label="Percentual apartamentos"></label>
                                <label>Casas <input id="calc-mix-casa" data-kss-num="2" inputmode="decimal" value="35" aria-label="Percentual casas"></label>
                                <label>Comércio <input id="calc-mix-com" data-kss-num="2" inputmode="decimal" value="7,5" aria-label="Percentual comércio"></label>
                                <label>Escritórios / consultórios <input id="calc-mix-esc" data-kss-num="2" inputmode="decimal" value="7,5" aria-label="Percentual escritórios"></label>
                            </div>
                            <p id="calc-mix-status" class="kss-mix-status">Total da carteira: 100%</p>
                            <p class="kss-mix-caption">A composição altera automaticamente a estimativa de fatura e repasse potencial. A soma deve ser 100%.</p>
                        </div>
                    </details>
                    <label>Ticket médio de locação (R$)<input id="calc-rent" data-kss-num="2" data-kss-pad="1" inputmode="decimal" placeholder="2.000,00"></label>
                    <label>Ticket médio de vendas (R$)<input id="calc-sale" data-kss-num="2" data-kss-pad="1" inputmode="decimal" placeholder="500.000,00"></label>
                    <label>Valor da fatura atual paga à seguradora (R$)<input id="calc-invoice" data-kss-num="2" data-kss-pad="1" inputmode="decimal" placeholder="0,00"></label>
                    <label>Repasse atual (%)<input id="calc-current-rate" data-kss-num="2" inputmode="decimal" placeholder="55,00"></label>
                    <label>Base do repasse atual
                        <select id="calc-basis">
                            <option value="bruto">Sobre o bruto</option>
                            <option value="liquido" selected>Sobre o líquido (descontar 7% de IOF)</option>
                        </select>
                    </label>
                    <label>Repasse desejado KSS (%)
                        <select id="calc-rate">
                            <option>25</option><option>30</option><option>35</option><option selected>40</option><option>45</option><option>50</option>
                        </select>
                    </label>
                    <label class="kss-span-2">Quantidade de salários mínimos de desconto<input id="calc-wages" data-kss-num="2" inputmode="decimal" placeholder="Ex.: 0,5 ou 1"></label>
                    <input type="hidden" id="calc-minimum" value="1.630,00">
                </div>
                <p class="kss-note">O desconto KSI utiliza a quantidade de salários negociada sobre R$ 1.630,00.</p>
                <div class="kss-footer">
                    <button type="button" class="kss-back" data-calc-goto="0">← Voltar</button>
                    <button type="button" class="kss-next" data-calc-goto="2">Ver comparativo →</button>
                </div>
            </div>

            <div class="kss-calc-step" data-calc-step="2" hidden>
                <div class="kss-step-head"><span class="kss-eyebrow">Comparativo comercial</span><p>Atual × Migração KSS × Potencial KSS</p></div>
                <h2>O que muda com a KSS?</h2>
                <p class="kss-help">Valores mensais estimados conforme os dados preenchidos.</p>
                <div id="calc-comparativo">
                    <p id="calc-pdf-titulo" class="kss-help">Comparativo comercial</p>
                    <div class="kss-compare-scroll"><table class="kss-compare" aria-label="Comparativo financeiro da imobiliária">
                        <thead><tr><th>Repasses</th><th>Atual</th><th>Migração KSS</th><th>Potencial KSS</th></tr></thead>
                        <tbody>
                            <tr><th>Fatura mensal</th><td data-cmp="invoice">—</td><td data-cmp="finalB">—</td><td data-cmp="potential">—</td></tr>
                            <tr class="is-sub"><th>Em relação à fatura atual</th><td>Base de comparação</td><td data-cmp="invoiceGrowth">—</td><td data-cmp="potentialGrowth">—</td></tr>
                            <tr class="is-hl"><th>Repasse mensal</th><td data-cmp="actual">—</td><td data-cmp="repasse">—</td><td data-cmp="potentialRepasse">—</td></tr>
                            <tr class="is-sub"><th>Comissão aplicada</th><td data-cmp="currentRate">—</td><td data-cmp="rate">—</td><td data-cmp="rate2">—</td></tr>
                            <tr class="is-sub"><th>Ganho de repasse sobre o atual</th><td>—</td><td data-cmp="diffPct">—</td><td data-cmp="potentialPct">—</td></tr>
                        </tbody>
                    </table></div>
                    <div class="kss-compare-scroll"><table class="kss-compare kss-benefit">
                        <thead><tr><th>Repasses, descontos e benefícios</th><th>Atual</th><th colspan="2">KSS</th></tr></thead>
                        <tbody>
                            <tr><th>Desconto na mensalidade KSI</th><td class="is-muted">Não possui</td><td class="kss-span" colspan="2" data-cmp="discountLabel">Não informado</td></tr>
                            <tr><th>Repasse seguro convencional (30%)*</th><td class="is-muted">—</td><td class="kss-span" colspan="2">Seguros originados pela imobiliária</td></tr>
                            <tr><th>Repasse fiança*</th><td class="is-muted">—</td><td class="kss-span" colspan="2">Até R$ 100 por emissão<br>Até 10% sobre a fatura</td></tr>
                            <tr><th>Repasse capitalização</th><td class="is-muted">—</td><td class="kss-span" colspan="2">Até 4% sobre o título</td></tr>
                            <tr><th>Descontos de até 20% em seguros selecionáveis</th><td class="is-muted">—</td><td class="kss-span" colspan="2"><div class="kss-seguros"><div><span aria-hidden="true">🚘</span> Veículos dos sócios</div><div><span aria-hidden="true">🏢</span> Sede imobiliária</div><div><span aria-hidden="true">🏠</span> Residência dos sócios</div><div><span aria-hidden="true">🛡️</span> RC profissional</div></div></td></tr>
                        </tbody>
                    </table></div>
                    <div class="kss-compare-scroll"><table class="kss-compare kss-solutions">
                        <thead>
                            <tr>
                                <th rowspan="2">Soluções exclusivas</th>
                                <th rowspan="2">Imobiliária que não possui</th>
                                <th colspan="2">Imobiliária com a KSS</th>
                            </tr>
                            <tr>
                                <th>Benefícios exclusivos</th>
                                <th>Vantagens exclusivas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th><img class="kss-benefit-logo" src="/assets/img/gestao-360.png?v=20261111" alt="KSS Gestão 360"></th>
                                <td class="is-risk">Gestão manual, falta de indicadores e menor visibilidade da carteira.</td>
                                <td class="is-benefit">Indicadores, apólices, manutenções, sinistros e garantias</td>
                                <td class="is-advantage">Visão completa e gestão segura da carteira</td>
                            </tr>
                            <tr>
                                <th><img class="kss-benefit-logo" src="/assets/img/assistencia-360.png?v=20261111" alt="KSS Assistência 360"></th>
                                <td class="is-risk">Custos de mão de obra em manutenções e maior esforço para coordenar atendimentos.</td>
                                <td class="is-benefit">Mais de 40 serviços para cuidar dos imóveis</td>
                                <td class="is-advantage"><div class="kss-assist"><div class="kss-assist-row"><strong>Por mês</strong><span><b id="kssServicesMonth">—</b> assistências · <b id="kssServicesMoneyMonth">—</b></span></div><div class="kss-assist-row"><strong>Por ano</strong><span><b id="kssServicesYear">—</b> assistências · <b id="kssServicesMoneyYear">—</b></span></div><small>Mão de obra custeada pelo seguro KSS · 3% dos imóveis administrados por mês · R$ 200 por assistência.</small></div></td>
                            </tr>
                            <tr>
                                <th><img class="kss-benefit-logo" src="/assets/img/garantias-360.png?v=20261111" alt="KSS Garantias 360"></th>
                                <td class="is-risk">Processos de aprovação mais demorados, com risco de perda de negócios e vacância.</td>
                                <td class="is-benefit">Aprovação de garantias integrada ao KSI</td>
                                <td class="is-advantage">Aprove em 15 segundos, com apenas 3 cliques, tudo dentro do KSI.</td>
                            </tr>
                            <tr>
                                <th><img class="kss-benefit-logo" src="/assets/img/equipe-360.png?v=20261111" alt="KSS Equipe Exclusiva 360"></th>
                                <td class="is-risk">Sobrecarga da equipe interna, retrabalho e menor agilidade operacional.</td>
                                <td class="is-benefit">18 profissionais especializados dentro do KSI</td>
                                <td class="is-advantage">Suprindo 100% do operacional.</td>
                            </tr>
                            <tr>
                                <th><img class="kss-benefit-logo" src="/assets/img/responsabilidade-360.png?v=20261111" alt="KSS Responsabilidade Técnica 360"></th>
                                <td class="is-risk">Maior exposição a falhas operacionais, inconsistências e passivos.</td>
                                <td class="is-benefit">Responsabilidade técnica especializada</td>
                                <td class="is-advantage">Blindamos sua carteira e seus riscos.</td>
                            </tr>
                        </tbody>
                    </table></div>
                    <p class="kss-note">* Benefícios sujeitos às condições comerciais e contratuais aplicáveis. O potencial KSS é uma estimativa baseada nos dados e na composição da carteira informados.</p>
                </div>
                <div class="kss-actions">
                    <button type="button" id="calc-pdf" class="kss-pdf">Gerar proposta</button>
                    <button type="button" id="calc-fechar" class="kss-pdf">Formalizar proposta</button>
                </div>
                <div class="kss-footer">
                    <button type="button" class="kss-back" data-calc-goto="1">← Editar dados</button>
                    <button type="button" class="kss-next" data-calc-goto="3">Tabelas e materiais →</button>
                </div>
            </div>

            <div class="kss-calc-step" data-calc-step="3" hidden>
                <div class="kss-step-head"><span class="kss-eyebrow">Materiais de apoio</span><p>Coberturas e assistências</p></div>
                <h2>Tabelas e materiais de apoio</h2>
                <details class="kss-drop">
                    <summary>Tabela de valores mensal KSS — visualizar/recolher</summary>
                    <div class="kss-drop-body">
                        <p class="kss-note">Tabela original com todas as coberturas e a coluna adicional de prêmio reajustado, calculada conforme o percentual selecionado.</p>
                        <div id="calc-tabelas" class="kss-tabelas"></div>
                    </div>
                </details>
                <details class="kss-drop">
                    <summary>Manutenções exclusivas KSS — visualizar/recolher</summary>
                    <div class="kss-drop-body kss-tabelas-manut">
                        <div class="kss-tabela-scroll"><table>
                            <thead><tr><th>Serviço</th><th>Situação de acionamento</th><th>Limite</th></tr></thead>
                            <tbody>
                                <tr><td>Chaveiro</td><td>Perda, quebra, emperramento de chaves e arrombamento em portas externas</td><td>R$ 250 por evento; 2 intervenções em 12 meses</td></tr>
                                <tr><td>Encanador</td><td>Vazamentos em tubulações aparentes, torneiras, sifões, chuveiros e registros</td><td>R$ 150 por evento; 2 em 12 meses</td></tr>
                                <tr><td>Desentupimento</td><td>Pias, sifões, ralos, vasos, esgoto e caixas de gordura</td><td>R$ 200 por evento; 2 em 12 meses</td></tr>
                                <tr><td>Eletricista</td><td>Tomadas, chuveiros, disjuntores e torneiras elétricas</td><td>R$ 150 por evento; 2 em 12 meses</td></tr>
                                <tr><td>Vidraceiro</td><td>Ruptura de vidros e cristais externos</td><td>R$ 150 por evento; 2 em 12 meses</td></tr>
                                <tr><td>Telhados</td><td>Lona provisória e substituição de até 20 telhas de cerâmica</td><td>R$ 250 por evento; 2 em 12 meses</td></tr>
                                <tr><td>Manutenção e prevenção</td><td>Limpeza de caixas, calhas, ralos e sifões; instalação e substituição de ventilador, ar-condicionado, antenas, lâmpadas e luminárias; tomadas, caçamba e rejuntamento</td><td>1 intervenção de até R$ 300; escolha de até 3 serviços no mesmo dia</td></tr>
                            </tbody>
                        </table></div>
                        <img class="kss-original" src="/assets/img/assistencias-original.jpg?v=20261111" alt="Tabela original de assistências KSS 2025">
                    </div>
                </details>
                <details class="kss-drop">
                    <summary>Vantagens e diferenciais exclusivos KSS — visualizar/recolher</summary>
                    <div class="kss-drop-body">
                        <p>Nosso time é formado por <b>18 profissionais dedicados exclusivamente em seguros para o mercado imobiliário</b>. Desenvolvemos ferramentas, tecnologias e soluções para apoiar as imobiliárias KSI.</p>
                        <h3>Seguro incêndio</h3>
                        <ul class="kss-vantagens">
                            <li>Formato de emissão exclusivo</li>
                            <li>Imobiliária só repassa à seguradora o que recebe do locatário</li>
                            <li>Proteção de 10 coberturas e mais de 40 serviços de manutenção para o imóvel</li>
                            <li>Cobertura provisória na assinatura do contrato de locação</li>
                            <li>Cobertura para imóveis inadimplentes e desocupados</li>
                            <li>Cobertura para imóveis com atividades de risco</li>
                            <li>100% do operacional suprido pelo nosso time</li>
                            <li>Segurança e integridade de informações sensíveis</li>
                            <li>APP integrado ao KSI e à seguradora para manutenções e apólices</li>
                            <li>Responsabilidade técnica, civil e criminal respaldada pelo nosso time, conforme obrigações legais e contratuais</li>
                            <li>Gestão de conflitos com inquilinos e proprietários</li>
                            <li>100% da comunicação com seguradoras suprida pelo nosso time</li>
                        </ul>
                        <h3>Garantias</h3>
                        <ul class="kss-vantagens">
                            <li>Plataforma dentro do KSI integrada com 4 seguradoras e 1 garantidora</li>
                            <li>Cotação em 10 segundos</li>
                            <li>Esteira exclusiva para cotação e emissão de garantia com 7 cliques</li>
                            <li>Time de suporte em tempo real</li>
                            <li>100% da comunicação com seguradoras suprida pelo nosso time</li>
                        </ul>
                    </div>
                </details>
                <div class="kss-footer">
                    <button type="button" class="kss-back" data-calc-goto="2">← Voltar</button>
                    <span></span>
                </div>
            </div>
        </div>

        <aside class="kss-wizard-side" id="calc-side" aria-label="Resumo da calculadora">
            <button type="button" class="kss-sum-toggle" id="calc-sum-toggle" aria-expanded="false">
                <span><span class="kss-live"></span> Resumo da simulação<small id="calc-sum-agency-mobile">Preencha os dados da imobiliária</small></span>
                <span id="calc-sum-chevron">Ver dados ↑</span>
            </button>
            <div class="kss-summary">
                <div class="kss-sum-head">
                    <span class="kss-live"></span>
                    <div><span class="kss-eyebrow">Visão geral</span><h3>Resumo da simulação</h3></div>
                </div>
                <div class="kss-sum-agency" id="calc-sum-agency">Imobiliária não informada</div>
                <p class="kss-sum-caption">Os dados permanecem visíveis enquanto você avança.</p>
                <div class="kss-sum-body">
                    <div class="kss-sum-group">
                        <h4>01 · Imobiliária</h4>
                        <div class="kss-sum-line"><span>Responsável</span><strong data-csum="responsible">—</strong></div>
                        <div class="kss-sum-line"><span>Celular</span><strong data-csum="phone">—</strong></div>
                        <div class="kss-sum-line"><span>E-mail</span><strong data-csum="email">—</strong></div>
                    </div>
                    <div class="kss-sum-group">
                        <h4>02 · Seguro incêndio</h4>
                        <div class="kss-sum-line"><span>Fatura atual</span><strong data-csum="invoice">—</strong></div>
                        <div class="kss-sum-line"><span>Repasse atual</span><strong data-csum="atual">—</strong></div>
                        <div class="kss-sum-line is-em"><span>Nova fatura</span><strong data-csum="finalB">—</strong></div>
                        <div class="kss-sum-line is-em"><span>Repasse KSS</span><strong data-csum="kss">—</strong></div>
                        <div class="kss-sum-line"><span>Ganho mensal</span><strong data-csum="ganho">—</strong></div>
                    </div>
                    <div class="kss-sum-group">
                        <h4>03 · Carteira</h4>
                        <div class="kss-sum-line"><span>Imóveis ADM</span><strong data-csum="units">—</strong></div>
                        <div class="kss-sum-line"><span>Ticket de locação</span><strong data-csum="rent">—</strong></div>
                        <div class="kss-sum-line"><span>Ticket de vendas</span><strong data-csum="sale">—</strong></div>
                        <div class="kss-sum-line is-em"><span>Potencial bruto</span><strong data-csum="potential">—</strong></div>
                        <div class="kss-sum-line is-em"><span>Repasse potencial</span><strong data-csum="pr">—</strong></div>
                    </div>
                    <div class="kss-sum-group">
                        <h4>04 · Benefício KSI</h4>
                        <div class="kss-sum-line"><span>Desconto mensal</span><strong data-csum="discount">—</strong></div>
                        <div class="kss-sum-line"><span>Economia anual</span><strong data-csum="discountYear">—</strong></div>
                        <div class="kss-sum-benefits">
                            <div>🛠️ <b>Assist 360</b><small data-csum="assist">—</small></div>
                            <div>🛡️ <b>Garantias 360</b><small>Aprovação em 15 segundos, com 3 cliques dentro do KSI</small></div>
                            <div>📊 <b>Gestão 360</b><small>Indicadores da carteira</small></div>
                            <div>👥 <b>Equipe exclusiva</b><small>18 profissionais</small></div>
                        </div>
                    </div>
                </div>
                <div class="kss-sum-foot"><span>Etapa <b id="calc-sum-step">1</b> de 4</span><span id="calc-sum-count">Aguardando preenchimento</span></div>
            </div>
        </aside>
    </div>
    <p class="kss-legal">KSS Soluções e Seguros · Av. Maurílio Biagi, 800, cj. 612 · Santa Cruz · CEP 14020-750 · Ribeirão Preto/SP. Valores, repasses e condições comerciais sujeitos a contratação e aceitação das seguradoras.</p>

    <dialog id="calc-history-dialog">
        <div class="kss-history-head">
            <h2>Histórico de simulações</h2>
            <button type="button" id="calc-history-close">Fechar</button>
        </div>
        <p>Registros locais deste navegador. Eles permanecem neste computador até serem excluídos.</p>
        <div id="calc-history-list"></div>
    </dialog>

    <dialog id="calc-closing">
        <button type="button" id="calc-closing-close" style="float:right">Fechar</button>
        <img class="kss-close-logo" src="/assets/img/logo-kss.jpg?v=20261111" alt="Logo oficial KSS">
        <h2>Formalização da parceria</h2>
        <p>Dados vinculados à simulação. Armazenamento local neste navegador, sem sincronização ou criptografia própria.</p>
        <form id="cf">
            <h3>01 · Dados da imobiliária</h3>
            <div class="kss-close-grid">
                <label>Razão social<input id="cl_legal" required></label>
                <label>CNPJ<input id="cl_cnpj" required></label>
                <label>Endereço completo<input id="cl_address" required></label>
                <label>Nome do responsável legal<input id="cl_signer" required></label>
                <label>Celular<input id="cl_cell" required></label>
                <label>E-mail<input id="cl_mail" required></label>
                <label>CPF<input id="cl_cpf" required></label>
                <label>RG<input id="cl_rg" required></label>
            </div>
            <details class="witness-details">
                <summary>Testemunhas · clique para preencher</summary>
                <h4>Testemunha 1</h4>
                <div class="kss-close-grid">
                    <label>Nome da testemunha<input id="cl_wname" type="text" required></label>
                    <label>CPF da testemunha<input id="cl_wcpf" type="text" required></label>
                    <label>E-mail da testemunha<input id="cl_wmail" type="email" required></label>
                    <label>Celular da testemunha<input id="cl_wcell" type="tel" required></label>
                </div>
                <h4>Testemunha 2</h4>
                <div class="kss-close-grid">
                    <label>Nome da testemunha<input id="cl_w2name" type="text" required></label>
                    <label>CPF da testemunha<input id="cl_w2cpf" type="text" required></label>
                    <label>E-mail da testemunha<input id="cl_w2mail" type="email" required></label>
                    <label>Celular da testemunha<input id="cl_w2cell" type="tel" required></label>
                </div>
            </details>
            <h3>02 · Condições comerciais</h3>
            <p id="terms"></p>
            <label>Previsão de início<input id="startDate" type="date"></label>
            <label>Condições especiais<textarea id="special"></textarea></label>
            <h3>03 · Autorização de integração KSS + KSI</h3>
            <p id="authText"></p>
            <label><input id="auth" required type="checkbox"> Incluir autorização no documento para assinatura do representante legal.</label>
            <p>Esta seleção não constitui assinatura nem libera a implantação.</p>
        </form>
        <button type="button" id="calc-close-save">Salvar formalização</button>
        <h3>04 · Documentos para assinatura</h3>
        <p>Gere os dois documentos, imprima ou salve em PDF para enviar ao serviço de assinatura digital.</p>
        <div class="kss-close-grid">
            <div><strong>Proposta e autorização de integração</strong><p><button type="button" id="calc-close-doc">Imprimir / salvar PDF</button> <button type="button" id="calc-close-digital-proposal">Assinatura digital</button></p></div>
            <div><strong>Contrato de parceria</strong><p><button type="button" id="calc-close-contract">Imprimir / salvar PDF</button> <button type="button" id="calc-close-digital-contract">Assinatura digital</button></p></div>
        </div>
        <button type="button" id="calc-close-copy">Copiar dados para DocSign</button>
        <h3>05 · Documentos assinados</h3>
        <div id="attachments">
            <label>Proposta e autorização assinadas<input accept=".pdf,application/pdf" id="signedProposal" type="file"></label>
            <div id="fileProposal"></div>
            <label>Contrato assinado<input accept=".pdf,application/pdf" id="signedContract" type="file"></label>
            <div id="fileContract"></div>
        </div>
        <label><input id="verified" type="checkbox"> Conferi as assinaturas e a autorização de integração.</label>
        <p id="status"></p>
        <button type="button" id="calc-close-save-2">Salvar formalização</button>
        <button type="button" id="handoff" disabled>Baixar documentos assinados</button>
    </dialog>
</section>

<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.2/dist/jspdf.umd.min.js"></script>
<script>
(function () {
    function money(valor) {
        var texto = String(valor || '').trim().replace(/R\$\s?/g, '').replace(/\s/g, '');
        if (texto.indexOf(',') >= 0) texto = texto.replace(/\./g, '').replace(',', '.');
        else if (/^\d{1,3}(\.\d{3})+$/.test(texto)) texto = texto.replace(/\./g, '');
        var n = parseFloat(texto);
        return isFinite(n) ? n : 0;
    }
    /* Pontuação de valores (1.234,56) enquanto digita — data-kss-num = casas decimais */
    function mascararTexto(texto, casas) {
        var t = String(texto || '').replace(/[^\d,]/g, '');
        var i = t.indexOf(',');
        var inteiro = i >= 0 ? t.slice(0, i) : t;
        var dec = i >= 0 ? t.slice(i + 1).replace(/,/g, '').slice(0, casas) : null;
        if (inteiro === '' && dec !== null) inteiro = '0';
        var r = inteiro.replace(/^0+(?=\d)/, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        if (casas > 0 && dec !== null) r += ',' + dec;
        return r;
    }
    function mascararCampo(el) {
        var casas = Number(el.getAttribute('data-kss-num')) || 0;
        var antes = el.value;
        var pos = el.selectionStart == null ? antes.length : el.selectionStart;
        var sig = antes.slice(0, pos).replace(/[^\d,]/g, '').length;
        var depois = mascararTexto(antes, casas);
        if (depois === antes) return;
        el.value = depois;
        var p = 0, c = 0;
        while (p < depois.length && c < sig) { if (/[\d,]/.test(depois[p])) c++; p++; }
        try { el.setSelectionRange(p, p); } catch (e) {}
    }
    function formatarValorCampo(valor, casas, pad) {
        if (valor === null || valor === undefined || String(valor).trim() === '') return '';
        var n = money(valor);
        return n.toLocaleString('pt-BR', { minimumFractionDigits: pad ? casas : 0, maximumFractionDigits: casas });
    }
    function formatarTodosCampos() {
        document.querySelectorAll('#kss-calculadora input[data-kss-num]').forEach(function (el) {
            if (!el.value) return;
            el.value = formatarValorCampo(el.value, Number(el.getAttribute('data-kss-num')) || 0, el.hasAttribute('data-kss-pad'));
        });
    }
    function fmtMoney(n) {
        return (Number(n) || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    }
    function fmtInt(n) {
        return Math.round(Number(n) || 0).toLocaleString('pt-BR');
    }
    function texto(id, valor) {
        var el = document.getElementById(id);
        if (el) el.textContent = valor;
    }
    function premioAjustado(premio, cents, comissao) {
        if (comissao <= 30) return premio;
        var fator = 0.372 / (0.372 - (comissao - 30) * 0.005);
        return Math.ceil(premio * fator - cents / 100 - 1e-9) + cents / 100;
    }
    var TABELAS_KSS = [{"name": "Residencial: Apartamento", "cents": 96, "share": 0.45, "rows": [["1.500", "19,96", "225.000", "20.000", "6.750", "9.000", "3.000", "9.000"], ["2.000", "25,96", "300.000", "20.000", "9.000", "12.000", "3.000", "12.000"], ["2.500", "30,96", "375.000", "20.000", "11.250", "15.000", "3.000", "15.000"], ["3.000", "35,96", "450.000", "20.000", "13.500", "18.000", "3.000", "18.000"], ["4.000", "46,96", "600.000", "20.000", "18.000", "24.000", "3.000", "24.000"], ["5.000", "57,96", "750.000", "20.000", "22.500", "30.000", "3.000", "30.000"], ["6.000", "67,96", "900.000", "20.000", "27.000", "36.000", "3.000", "36.000"], ["7.000", "78,96", "1050.000", "20.000", "31.500", "42.000", "3.000", "42.000"], ["8.000", "89,96", "1.200.000", "20.000", "36.500", "48.000", "3.000", "48.000"], ["9.000", "100,96", "1.350.000", "20.000", "40.500", "54.000", "3.000", "54.000"], ["10.000", "110,96", "1.500.000", "20.000", "45.000", "60.000", "3.000", "60.000"]]}, {"name": "Residencial: Casa", "cents": 97, "share": 0.3, "rows": [["800", "22,97", "125.000", "20.000", "3.750", "4.800", "3.000", "3.750"], ["1.000", "26,97", "200.000", "20.000", "6.000", "6.000", "3.000", "6.000"], ["1.500", "36,97", "250.000", "20.000", "7.500", "9.000", "3.000", "7.500"], ["2.000", "39,97", "325.000", "20.000", "9.750", "12.000", "3.000", "9.750"], ["2.500", "47,97", "375.000", "20.000", "11.250", "15.000", "3.000", "11.250"], ["3.000", "56,97", "450.000", "20.000", "13.500", "18.000", "3.000", "13.500"], ["4.000", "73,97", "500.000", "20.000", "15.000", "24.000", "3.000", "15.000"], ["5.000", "84,97", "625.000", "20.000", "18.750", "30.000", "3.000", "18.750"], ["6.000", "100,97", "750.000", "20.000", "22.500", "36.000", "3.000", "22.500"], ["7.000", "116,97", "875.000", "20.000", "26.250", "42.000", "3.000", "26.250"], ["8.000", "132,97", "1.000.000", "20.000", "30.000", "48.000", "3.000", "30.000"], ["9.000", "148,97", "1.125.000", "20.000", "33.750", "54.000", "3.000", "33.750"], ["10.000", "164,97", "1.250.000", "20.000", "37.500", "60.000", "3.000", "37.500"], ["15.000", "170,97", "1.500.000", "20.000", "45.000", "90.000", "3.000", "45.000"], ["20.000", "185,97", "1.750.000", "20.000", "52.500", "120.000", "3.000", "52.500"]]}, {"name": "Comercial: Escritório e Consultório", "cents": 98, "share": 0.125, "rows": [["800", "22,98", "125.000", "20.000", "3.750", "4.800", "3.000", "3.750"], ["1.000", "26,98", "200.000", "20.000", "6.000", "6.000", "3.000", "6.000"], ["1.500", "36,98", "250.000", "20.000", "7.500", "9.000", "3.000", "7.500"], ["2.000", "39,98", "325.000", "20.000", "9.750", "12.000", "3.000", "9.750"], ["2.500", "47,98", "375.000", "20.000", "11.250", "15.000", "3.000", "11.250"], ["3.000", "56,98", "450.000", "20.000", "13.500", "18.000", "3.000", "13.500"], ["4.000", "73,98", "500.000", "20.000", "15.000", "24.000", "3.000", "15.000"], ["5.000", "84,98", "625.000", "20.000", "18.750", "30.000", "3.000", "18.750"], ["6.000", "100,98", "750.000", "20.000", "22.500", "36.000", "3.000", "22.500"], ["7.000", "116,98", "875.000", "20.000", "26.250", "42.000", "3.000", "26.250"], ["8.000", "132,98", "1.000.000", "20.000", "30.000", "48.000", "3.000", "30.000"], ["9.000", "148,98", "1.125.000", "20.000", "33.750", "54.000", "3.000", "33.750"], ["10.000", "164,98", "1.250.000", "20.000", "37.500", "60.000", "3.000", "37.500"], ["15.000", "170,98", "1.500.000", "20.000", "45.000", "90.000", "3.000", "45.000"], ["20.000", "185,98", "1.750.000", "20.000", "52.500", "120.000", "3.000", "52.500"]]}, {"name": "Comercial: Comércio e Serviço", "cents": 99, "share": 0.125, "rows": [["800", "50", "32,99", "125.000", "20.000", "3.750", "4.800"], ["1.000", "80", "49,99", "200.000", "20.000", "6.000", "6.000"], ["1.500", "100", "61,99", "250.000", "20.000", "7.500", "9.000"], ["2.000", "130", "79,99", "325.000", "20.000", "9.750", "12.000"], ["2.500", "150", "91,99", "375.000", "20.000", "11.250", "15.000"], ["3.000", "180", "108,99", "450.000", "20.000", "13.500", "18.000"], ["4.000", "200", "121,99", "500.000", "20.000", "15.000", "24.000"], ["5.000", "250", "151,99", "625.000", "20.000", "18.750", "30.000"], ["6.000", "300", "180,99", "750.000", "20.000", "22.500", "36.000"], ["7.000", "350", "210,99", "875.000", "20.000", "26.250", "42.000"], ["8.000", "400", "240,99", "1.000.000", "20.000", "30.000", "48.000"], ["9.000", "450", "269,99", "1.125.000", "20.000", "33.750", "54.000"], ["10.000", "500", "299,99", "1.250.000", "20.000", "37.500", "60.000"], ["15.000", "600", "363,99", "1.500.000", "20.000", "45.000", "90.000"], ["20.000", "700", "427,99", "1.750.000", "20.000", "52.500", "120.000"]]}];
    function parseTabela(valor) {
        var s = String(valor || '').replace(/[^\d,.-]/g, '');
        if (s.indexOf(',') >= 0) s = s.replace(/\./g, '').replace(',', '.');
        else if (/^\d{1,3}\.\d{3}$/.test(s)) s = s.replace('.', '');
        var n = Number(s);
        return isFinite(n) ? n : 0;
    }
    function faixaDoTicket(cat, ticket) {
        var linha = cat.rows[cat.rows.length - 1];
        for (var i = 0; i < cat.rows.length; i++) {
            if (parseTabela(cat.rows[i][0]) >= ticket) return cat.rows[i];
        }
        return linha;
    }
    var CALC_KEY = 'kss-calculadora-360';
    var calcStep = 0;
    var calcState = null;

    function calcCampo(id) {
        var el = document.getElementById(id);
        return el ? String(el.value || '').trim() : '';
    }
    function calcPreenchido(id) {
        return calcCampo(id) !== '';
    }
    function pctMudanca(novo, antigo) {
        if (novo === null || antigo === null || !(antigo > 0)) return '—';
        return ((novo / antigo - 1) * 100).toLocaleString('pt-BR', { maximumFractionDigits: 2 }) + '%';
    }
    function pctSolto(n) {
        return Number(n).toLocaleString('pt-BR', { maximumFractionDigits: 2 }) + '%';
    }
    function dinheiroAssinado(n) {
        if (n === null || !isFinite(n)) return '—';
        return (n > 0 ? '+' : '') + fmtMoney(n);
    }
    function calcShares() {
        var ids = ['calc-mix-apto', 'calc-mix-casa', 'calc-mix-esc', 'calc-mix-com'];
        var vals = ids.map(function (id) { return Math.max(0, money(calcCampo(id))); });
        var total = vals.reduce(function (a, b) { return a + b; }, 0);
        var ok = Math.abs(total - 100) < 0.001;
        var status = document.getElementById('calc-mix-status');
        if (status) {
            status.textContent = 'Total da carteira: ' + total.toLocaleString('pt-BR', { maximumFractionDigits: 2 }) + '%' + (ok ? ' · composição válida' : ' · ajuste para 100%');
            status.classList.toggle('is-bad', !ok);
        }
        return { ok: ok, shares: vals.map(function (v) { return v / 100; }) };
    }
    function calcularCalc() {
        var mix = calcShares();
        var temFatura = calcPreenchido('calc-invoice');
        var B = temFatura ? money(calcCampo('calc-invoice')) : null;
        var I = money(calcCampo('calc-rate'));
        var basis = calcCampo('calc-basis') === 'bruto' ? 'bruto' : 'liquido';
        var temTaxa = calcPreenchido('calc-current-rate');
        var currentRate = temTaxa ? money(calcCampo('calc-current-rate')) : null;
        var base = B === null ? null : B * (basis === 'liquido' ? 0.93 : 1);
        var actual = (base !== null && currentRate !== null) ? base * currentRate / 100 : null;
        var factor = I <= 30 ? 1 : (0.372 / (0.372 - (I - 30) * 0.005));
        var finalB = B === null ? null : Math.ceil((B * factor - 1e-8) * 100) / 100;
        var repasse = finalB === null ? null : finalB * I / 100;
        var N = calcPreenchido('calc-units') ? money(calcCampo('calc-units')) : null;
        var R = calcPreenchido('calc-rent') ? money(calcCampo('calc-rent')) : null;
        var valid = !!(mix.ok && N > 0 && R >= 800 && R <= 10000);
        var potential = null;
        if (valid) {
            potential = 0;
            TABELAS_KSS.forEach(function (cat, i) {
                var comercio = cat.name.indexOf('Comércio') >= 0;
                var linha = faixaDoTicket(cat, R);
                potential += N * mix.shares[i] * premioAjustado(parseTabela(linha[comercio ? 2 : 1]), cat.cents, I);
            });
        }
        var pr = valid ? potential * I / 100 : null;
        var minimo = document.getElementById('calc-minimum');
        if (minimo) minimo.value = '1.630,00';
        var temSalario = calcPreenchido('calc-wages');
        var wages = temSalario ? money(calcCampo('calc-wages')) : null;
        var discount = wages === null ? null : wages * 1630;
        calcState = {
            B: B, I: I, basis: basis, currentRate: currentRate, actual: actual,
            finalB: finalB, repasse: repasse, N: N, R: R, valid: valid,
            potential: potential, pr: pr, discount: discount, wages: wages
        };
        var desconto = wages === null
            ? 'Não informado'
            : fmtMoney(discount) + ' (' + Number(wages).toLocaleString('pt-BR', { maximumFractionDigits: 2 }) + (wages === 1 ? ' salário)' : ' salários)');
        var servicosMes = N === null ? null : Math.round(N * 0.03);
        var servicosAno = servicosMes === null ? null : servicosMes * 12;
        texto('kssServicesMonth', servicosMes === null ? '—' : fmtInt(servicosMes));
        texto('kssServicesMoneyMonth', servicosMes === null ? '—' : fmtMoney(servicosMes * 200));
        texto('kssServicesYear', servicosAno === null ? '—' : fmtInt(servicosAno));
        texto('kssServicesMoneyYear', servicosAno === null ? '—' : fmtMoney(servicosAno * 200));
        var comparativo = {
            invoice: temFatura ? fmtMoney(B) : '—',
            finalB: temFatura ? fmtMoney(finalB) : '—',
            potential: valid ? fmtMoney(potential) : '—',
            actual: temFatura && temTaxa ? fmtMoney(actual) : '—',
            repasse: temFatura ? fmtMoney(repasse) : '—',
            potentialRepasse: valid ? fmtMoney(pr) : '—',
            currentRate: temTaxa ? pctSolto(currentRate) + (basis === 'liquido' ? ' sobre líquido' : ' sobre bruto') : '—',
            rate: pctSolto(I) + ' sobre bruto',
            rate2: pctSolto(I) + ' sobre bruto',
            invoiceGrowth: temFatura ? pctMudanca(finalB, B) : '—',
            potentialGrowth: valid ? pctMudanca(potential, B) : '—',
            diffPct: temFatura && temTaxa ? pctMudanca(repasse, actual) : '—',
            potentialPct: valid ? pctMudanca(pr, actual) : '—',
            discountLabel: desconto
        };
        document.querySelectorAll('#kss-calculadora [data-cmp]').forEach(function (el) {
            el.textContent = comparativo[el.getAttribute('data-cmp')] || '—';
        });
        var agencia = calcCampo('calc-agency');
        texto('calc-sum-agency', agencia || 'Imobiliária não informada');
        texto('calc-sum-agency-mobile', agencia || 'Preencha os dados da imobiliária');
        texto('calc-pdf-titulo', agencia ? agencia : 'Comparativo comercial');
        var linhas = {
            responsible: calcCampo('calc-responsible') || '—',
            phone: calcCampo('calc-phone') || '—',
            email: calcCampo('calc-email') || '—',
            invoice: temFatura ? fmtMoney(B) : '—',
            atual: temFatura && temTaxa ? pctSolto(currentRate) + ' · ' + fmtMoney(actual) : '—',
            finalB: temFatura ? fmtMoney(finalB) : '—',
            kss: temFatura ? pctSolto(I) + ' · ' + fmtMoney(repasse) : '—',
            ganho: temFatura && temTaxa ? dinheiroAssinado(repasse - actual) : '—',
            units: N === null ? '—' : fmtInt(N),
            rent: calcPreenchido('calc-rent') ? fmtMoney(R) : '—',
            sale: calcPreenchido('calc-sale') ? fmtMoney(money(calcCampo('calc-sale'))) : '—',
            potential: valid ? fmtMoney(potential) : '—',
            pr: valid ? pctSolto(I) + ' · ' + fmtMoney(pr) : '—',
            discount: desconto === 'Não informado' ? '—' : desconto,
            discountYear: discount === null ? '—' : fmtMoney(discount * 12),
            assist: servicosMes === null ? '—' : fmtInt(servicosMes) + '/mês'
        };
        document.querySelectorAll('#kss-calculadora [data-csum]').forEach(function (el) {
            el.textContent = linhas[el.getAttribute('data-csum')] || '—';
        });
        var preenchidos = ['calc-agency', 'calc-responsible', 'calc-phone', 'calc-email', 'calc-invoice', 'calc-current-rate', 'calc-units', 'calc-rent', 'calc-sale', 'calc-wages'].filter(calcPreenchido).length;
        texto('calc-sum-count', preenchidos + ' de 10 campos preenchidos');
        renderTabelasCalc(I);
        gravarCalc();
    }
    function renderTabelasCalc(comissao) {
        var host = document.getElementById('calc-tabelas');
        if (!host) return;
        var colunas = ['Valor do aluguel', 'Prêmio mensal original', 'Prêmio reajustado', 'Incêndio prédio', 'Incêndio conteúdo', 'Vendaval (prédio e conteúdo)', 'Perda de aluguel', 'Danos elétricos (prédio)', 'Responsabilidade civil'];
        var colunasComercio = ['Valor do aluguel', 'Área construída m²', 'Prêmio mensal original', 'Prêmio reajustado', 'Incêndio prédio', 'Incêndio conteúdo', 'Vendaval (prédio e conteúdo)', 'Perda de aluguel'];
        function esc(valor) {
            return String(valor).replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
            });
        }
        var html = '';
        TABELAS_KSS.forEach(function (cat) {
            var comercio = cat.name.indexOf('Comércio') >= 0;
            var headers = comercio ? colunasComercio : colunas;
            var ix = comercio ? 2 : 1;
            html += '<h3>' + esc(cat.name) + '</h3><div class="kss-tabela-scroll"><table><thead><tr>';
            headers.forEach(function (h) { html += '<th>' + esc(h) + '</th>'; });
            html += '</tr></thead><tbody>';
            cat.rows.forEach(function (linha) {
                var ajustado = premioAjustado(parseTabela(linha[ix]), cat.cents, comissao);
                var celulas = linha.slice(0, ix + 1).concat([fmtMoney(ajustado)], linha.slice(ix + 1));
                html += '<tr>';
                celulas.forEach(function (valor, i) {
                    var classe = i === ix ? 'original' : (i === ix + 1 ? 'adjusted' : '');
                    html += '<td' + (classe ? ' class="' + classe + '"' : '') + '>' + esc(valor) + '</td>';
                });
                html += '</tr>';
            });
            html += '</tbody></table></div>';
        });
        host.innerHTML = html;
    }
    function irCalc(indice, rolar) {
        calcStep = Math.max(0, Math.min(3, Number(indice) || 0));
        document.querySelectorAll('#kss-calculadora [data-calc-step]').forEach(function (el) {
            if (Number(el.getAttribute('data-calc-step')) === calcStep) el.removeAttribute('hidden');
            else el.setAttribute('hidden', '');
        });
        document.querySelectorAll('#kss-calculadora .kss-calc-steps button').forEach(function (btn, i) {
            btn.classList.toggle('is-on', i === calcStep);
            btn.classList.toggle('is-done', i < calcStep);
        });
        texto('calc-sum-step', String(calcStep + 1));
        gravarCalc();
        if (rolar) {
            var bloco = document.getElementById('kss-calculadora');
            if (bloco) {
                var topo = bloco.getBoundingClientRect().top + window.scrollY - 76;
                window.scrollTo({ top: Math.max(0, topo), behavior: 'smooth' });
            }
        }
    }
    function gravarCalc() {
        var dados = {
            step: calcStep,
            agency: calcCampo('calc-agency'),
            responsible: calcCampo('calc-responsible'),
            phone: calcCampo('calc-phone'),
            email: calcCampo('calc-email'),
            units: calcCampo('calc-units'),
            mixApto: calcCampo('calc-mix-apto'),
            mixCasa: calcCampo('calc-mix-casa'),
            mixEsc: calcCampo('calc-mix-esc'),
            mixCom: calcCampo('calc-mix-com'),
            rent: calcCampo('calc-rent'),
            sale: calcCampo('calc-sale'),
            invoice: calcCampo('calc-invoice'),
            currentRate: calcCampo('calc-current-rate'),
            basis: calcCampo('calc-basis'),
            rate: calcCampo('calc-rate'),
            wages: calcCampo('calc-wages'),
            minimum: calcCampo('calc-minimum')
        };
        try { localStorage.setItem(CALC_KEY, JSON.stringify(dados)); } catch (e) {}
    }
    function restaurarCalc() {
        var dados = null;
        try { dados = JSON.parse(localStorage.getItem(CALC_KEY) || 'null'); } catch (e) { dados = null; }
        if (!dados || typeof dados !== 'object') return;
        var mapa = {
            agency: 'calc-agency', responsible: 'calc-responsible', phone: 'calc-phone', email: 'calc-email',
            units: 'calc-units', mixApto: 'calc-mix-apto', mixCasa: 'calc-mix-casa', mixEsc: 'calc-mix-esc',
            mixCom: 'calc-mix-com', rent: 'calc-rent', sale: 'calc-sale', invoice: 'calc-invoice',
            currentRate: 'calc-current-rate', basis: 'calc-basis', rate: 'calc-rate', wages: 'calc-wages'
        };
        Object.keys(mapa).forEach(function (chave) {
            if (dados[chave] == null || dados[chave] === '') return;
            var el = document.getElementById(mapa[chave]);
            if (el) el.value = dados[chave];
        });
        var minimoSalvo = document.getElementById('calc-minimum');
        if (minimoSalvo) minimoSalvo.value = '1.630,00';
        if (dados.step != null) calcStep = Number(dados.step) || 0;
    }
    // Só o acesso por link público (sem login) envia as simulações ao servidor.
    var PUBLIC_TOKEN = <?= json_encode((string) ($publicoToken ?? ''), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    var propostaPendente = null;
    var HIST_KEY = 'kss360.history.v1';
    var HIST_MAP = {
        agency: 'calc-agency', responsible: 'calc-responsible', phone: 'calc-phone', email: 'calc-email',
        units: 'calc-units', mixApto: 'calc-mix-apto', mixCasa: 'calc-mix-casa', mixComercio: 'calc-mix-com',
        mixEscritorio: 'calc-mix-esc', rent: 'calc-rent', sale: 'calc-sale', invoice: 'calc-invoice',
        currentRate: 'calc-current-rate', basis: 'calc-basis', rate: 'calc-rate', wages: 'calc-wages',
        minimum: 'calc-minimum'
    };
    function lerHistorico() {
        var raw = localStorage.getItem(HIST_KEY);
        var records = raw ? JSON.parse(raw) : [];
        if (!Array.isArray(records)) throw new Error('Histórico inválido');
        return records;
    }
    var activeSimulation = null;
    var signedFiles = {};
    function salvarHistorico(silent) {
        try {
            var fields = {};
            Object.keys(HIST_MAP).forEach(function (chave) {
                fields[chave] = calcCampo(HIST_MAP[chave]);
            });
            if (!String(fields.agency || '').trim()) {
                window.alert('Informe o nome da imobiliária antes de salvar.');
                return false;
            }
            var records = lerHistorico();
            var atual = null;
            for (var i = 0; i < records.length; i++) {
                if (records[i].id === activeSimulation) atual = records[i];
            }
            if (!atual) {
                var seq = Number(localStorage.getItem('kss360.sequence')) || 0;
                records.forEach(function (item) { seq = Math.max(seq, Number(item.number) || 0); });
                seq += 1;
                localStorage.setItem('kss360.sequence', String(seq));
                atual = {
                    id: Date.now().toString(36) + '-' + Math.random().toString(36).slice(2),
                    date: new Date().toISOString(),
                    number: seq
                };
                records.unshift(atual);
                activeSimulation = atual.id;
            }
            atual.fields = fields;
            atual.updated = new Date().toISOString();
            localStorage.setItem(HIST_KEY, JSON.stringify(records));
            enviarRegistroServidor(atual);
            if (!silent) window.alert('Simulação salva no histórico deste navegador.');
            return true;
        } catch (e) {
            window.alert('Não foi possível salvar no navegador.');
            return false;
        }
    }
    function enviarRegistroServidor(registro) {
        // A proposta pendente vai só nesta requisição; depois é descartada.
        var proposta = propostaPendente;
        propostaPendente = null;
        if (!PUBLIC_TOKEN) return;
        var corpo = {
            token: PUBLIC_TOKEN,
            sim_uuid: String(registro.id).replace(/[^A-Za-z0-9_-]/g, '').slice(0, 64),
            payload: { number: registro.number, date: registro.date, updated: registro.updated, fields: registro.fields }
        };
        if (proposta) corpo.proposta_html = proposta;
        fetch('/calculadora/registrar', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(corpo)
        }).then(function (resp) {
            if (!resp.ok) throw new Error('HTTP ' + resp.status);
        }).catch(function () {
            window.alert('A simulação ficou salva só neste navegador: não foi possível enviar ao servidor. Tente de novo com conexão.');
        });
    }
    function carregarHistorico(registro) {
        var fields = registro && registro.fields ? registro.fields : {};
        Object.keys(HIST_MAP).forEach(function (chave) {
            if (!Object.prototype.hasOwnProperty.call(fields, chave)) return;
            var el = document.getElementById(HIST_MAP[chave]);
            if (el) el.value = fields[chave];
        });
        var minimo = document.getElementById('calc-minimum');
        if (minimo) minimo.value = '1.630,00';
        activeSimulation = registro.id || null;
        restoreClosing(registro || {});
        formatarTodosCampos();
        calcularCalc();
        irCalc(2, true);
    }
    function abrirHistorico() {
        var dialog = document.getElementById('calc-history-dialog');
        var list = document.getElementById('calc-history-list');
        if (!dialog || !list) return;
        list.replaceChildren();
        try {
            var records = lerHistorico();
            if (!records.length) list.textContent = 'Nenhuma simulação salva.';
            records.forEach(function (registro) {
                var fields = registro.fields || {};
                var row = document.createElement('div');
                row.className = 'kss-history-row';
                var info = document.createElement('div');
                info.className = 'kss-history-info';
                var name = document.createElement('strong');
                var numero = registro.number ? ('Nº ' + String(registro.number).padStart(6, '0') + ' · ') : '';
                name.textContent = numero + (fields.agency || 'Imobiliária sem nome');
                var stage = document.createElement('span');
                var done = !!(registro.formalization && registro.formalization.verified && registro.formalization.auth && registro.signedFiles && registro.signedFiles.proposal && registro.signedFiles.contract);
                stage.className = 'sim-stage ' + (done ? 'done' : (registro.formalization ? 'pending' : 'proposal'));
                stage.textContent = done ? 'Parceria formalizada' : (registro.formalization ? 'Aguardando assinaturas' : 'Proposta comercial');
                var contact = document.createElement('small');
                contact.textContent = [fields.responsible, fields.phone, fields.email].filter(Boolean).join(' · ') || 'Contato não informado';
                var date = document.createElement('small');
                date.textContent = new Date(registro.date).toLocaleString('pt-BR');
                info.append(name, stage, contact, date);
                var open = document.createElement('button');
                open.type = 'button';
                open.textContent = 'Reabrir';
                open.addEventListener('click', function () {
                    if (!window.confirm('Carregar esta simulação? Os dados atuais não salvos serão substituídos.')) return;
                    carregarHistorico(registro);
                    if (dialog.open) dialog.close();
                });
                var del = document.createElement('button');
                del.type = 'button';
                del.textContent = 'Excluir';
                del.addEventListener('click', function () {
                    if (!window.confirm('Excluir esta simulação do histórico local?')) return;
                    try {
                        localStorage.setItem(HIST_KEY, JSON.stringify(lerHistorico().filter(function (item) {
                            return item.id !== registro.id;
                        })));
                        if (activeSimulation === registro.id) {
                            activeSimulation = null;
                            restoreClosing({});
                        }
                        abrirHistorico();
                    } catch (e) {
                        window.alert('Não foi possível excluir.');
                    }
                });
                row.append(info, open, del);
                list.append(row);
            });
        } catch (e) {
            list.textContent = 'O armazenamento local está indisponível neste navegador.';
        }
        if (!dialog.open && typeof dialog.showModal === 'function') dialog.showModal();
    }
    function zerarCalc() {
        if (!window.confirm('Iniciar uma nova simulação? Todos os dados preenchidos serão apagados.')) return;
        ['calc-agency', 'calc-responsible', 'calc-phone', 'calc-email', 'calc-units', 'calc-rent', 'calc-sale', 'calc-invoice', 'calc-current-rate', 'calc-wages'].forEach(function (id) {
            var el = document.getElementById(id);
            if (el) el.value = '';
        });
        var basis = document.getElementById('calc-basis');
        var rate = document.getElementById('calc-rate');
        var minimum = document.getElementById('calc-minimum');
        if (basis) basis.value = 'liquido';
        if (rate) rate.value = '40';
        if (minimum) minimum.value = '1.630,00';
        [['calc-mix-apto', '50'], ['calc-mix-casa', '35'], ['calc-mix-esc', '7,5'], ['calc-mix-com', '7,5']].forEach(function (par) {
            var el = document.getElementById(par[0]);
            if (el) el.value = par[1];
        });
        document.querySelectorAll('#kss-calculadora details').forEach(function (el) { el.open = false; });
        try { localStorage.removeItem(CALC_KEY); } catch (e) {}
        activeSimulation = null;
        restoreClosing({});
        calcStep = 0;
        calcularCalc();
        irCalc(0, true);
    }
    function gerarProposta() {
        calcularCalc();
        var janela = window.open('', '_blank');
        if (!janela) {
            window.alert('Permita pop-ups para gerar a proposta.');
            return;
        }
        function escHtml(valor) {
            return String(valor == null ? '' : valor).replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
            });
        }
        function campo(id) {
            return escHtml(calcCampo(id) || 'Não informado');
        }
        function absoluto(src) {
            return new URL(src, window.location.href).href;
        }
        function limpar(el) {
            var copia = el.cloneNode(true);
            copia.querySelectorAll('[id]').forEach(function (item) { item.removeAttribute('id'); });
            copia.querySelectorAll('button').forEach(function (item) { item.remove(); });
            copia.querySelectorAll('img').forEach(function (img) {
                var src = img.getAttribute('src');
                if (src) img.setAttribute('src', absoluto(src));
            });
            return copia.outerHTML;
        }
        var logo = absoluto('/assets/img/logo-kss.jpg');
        var hoje = new Date().toLocaleDateString('pt-BR');
        var agencia = campo('calc-agency');
        var basisEl = document.getElementById('calc-basis');
        var basisTxt = basisEl && basisEl.selectedOptions[0] ? basisEl.selectedOptions[0].textContent : 'Não informado';
        function cabecalho(numero, titulo) {
            return '<header><img src="' + logo + '" alt="KSS"><div>PROPOSTA COMERCIAL · KSS 360<br><small>' + agencia + ' | ' + escHtml(hoje) + '</small></div></header><div class="eyebrow">' + numero + '</div><h1>' + titulo + '</h1>';
        }
        var rodape = '<footer>KSS · Soluções e Seguros | ksssolucoes.com.br<br>Av. Maurílio Biagi, 800, cj. 612 · Ribeirão Preto/SP</footer>';
        function pagina(numero, titulo, corpo) {
            return '<section>' + cabecalho(numero, titulo) + corpo + rodape + '</section>';
        }
        var tabelasCmp = document.querySelectorAll('#calc-comparativo table');
        var nota = document.querySelector('#calc-comparativo .kss-note');
        var diffBody = '';
        document.querySelectorAll('#kss-calculadora details.kss-drop').forEach(function (bloco) {
            var summary = bloco.querySelector('summary');
            var inside = bloco.querySelector('.kss-drop-body');
            if (summary && inside && summary.textContent.indexOf('Vantagens e diferenciais') >= 0) diffBody = limpar(inside);
        });
        var assist = document.querySelector('#kss-calculadora img.kss-original');
        var assistHtml = assist ? '<img class="assist" src="' + absoluto(assist.getAttribute('src')) + '" alt="Tabela de assistências KSS">' : '';
        var premissas = '<aside><b>Premissas da simulação</b><br>Imóveis administrados: ' + campo('calc-units')
            + ' · Ticket locação: R$ ' + campo('calc-rent')
            + ' · Ticket vendas: R$ ' + campo('calc-sale')
            + ' · Patrimônio ADM: ' + escHtml(fmtMoney(money(calcCampo('calc-units')) * money(calcCampo('calc-sale'))))
            + '<br>Fatura atual: R$ ' + campo('calc-invoice')
            + ' · Repasse atual: ' + campo('calc-current-rate') + '%'
            + ' · Base: ' + escHtml(basisTxt)
            + ' · Repasse KSS: ' + campo('calc-rate') + '%'
            + ' · Salários KSI: ' + campo('calc-wages') + ' × R$ 1.630,00<br>Composição: apartamento '
            + campo('calc-mix-apto') + '% · casa ' + campo('calc-mix-casa') + '% · comércio '
            + campo('calc-mix-com') + '% · escritório ' + campo('calc-mix-esc')
            + '%. Assistências estimadas: 3% da carteira/mês, R$ 200 por atendimento. Valores estimados, sujeitos às condições comerciais e contratuais.</aside>';
        var precos = '';
        var hostTabelas = document.getElementById('calc-tabelas');
        if (hostTabelas) {
            var titulos = hostTabelas.querySelectorAll('h3');
            var tabelasPreco = hostTabelas.querySelectorAll('table');
            for (var i = 0; i < tabelasPreco.length; i++) {
                precos += pagina(
                    'ANEXO 03 · ' + (i + 1) + '/' + tabelasPreco.length,
                    'Tabela de precificação',
                    '<p>Comissão selecionada: ' + campo('calc-rate') + '%. Valores em reais.</p><h2>' + escHtml(titulos[i] ? titulos[i].textContent : '') + '</h2>' + limpar(tabelasPreco[i])
                );
            }
        }
        var corpo = pagina(
            '01 · SIMULAÇÃO PERSONALIZADA',
            'Uma parceria para ampliar seus resultados',
            '<p>A KSS apresenta uma simulação personalizada para sua imobiliária, reunindo oportunidades de monetização, proteção da carteira e eficiência operacional. Os cenários abaixo foram elaborados a partir dos dados informados.</p><div class="identity"><b>Imobiliária:</b> ' + agencia + '<br><b>Responsável:</b> ' + campo('calc-responsible') + ' · <b>Telefone:</b> ' + campo('calc-phone') + '<br><b>E-mail:</b> ' + campo('calc-email') + '</div><h2>Comparativo financeiro mensal</h2>' + (tabelasCmp[0] ? limpar(tabelasCmp[0]) : '') + '<h2>Repasses, descontos e benefícios</h2>' + (tabelasCmp[1] ? limpar(tabelasCmp[1]) : '') + '<h2>Soluções exclusivas</h2>' + (tabelasCmp[2] ? limpar(tabelasCmp[2]) : '') + '<p class="small">' + escHtml(nota ? nota.textContent : '') + '</p>'
        ) + pagina('ANEXO 01 · DIFERENCIAIS', 'Por que escolher a KSS?', diffBody + premissas)
            + pagina('ANEXO 02 · ASSISTÊNCIAS', 'Serviços de assistência', assistHtml)
            + precos;
        var css = '@page{size:A4 portrait;margin:12mm}*{box-sizing:border-box}body{margin:0;font:11px Arial,sans-serif;color:#20332a;background:#fff}section{break-after:page;min-height:268mm;display:flex;flex-direction:column}section:last-child{break-after:auto}header{display:flex;justify-content:space-between;align-items:center;border-bottom:3px solid #92bd35;padding-bottom:8px;margin-bottom:12px;font-size:10px;font-weight:bold;text-align:right}header img{width:165px;height:48px;object-fit:contain}header small{font-weight:normal}h1{font-size:22px;color:#174b34;margin:4px 0 10px}h2{font-size:13px;color:#174b34;margin:12px 0 6px}h3{font-size:13px;color:#174b34;margin:12px 0 6px}p{line-height:1.4;margin:4px 0 8px}.eyebrow{font-size:9px;letter-spacing:1.4px;color:#537e31;font-weight:bold}.identity{background:#edf4e9;padding:8px 10px;line-height:1.45;font-size:10px}table{border-collapse:collapse;width:100%;font-size:9px;table-layout:fixed;margin:0 0 8px}th,td{border:1px solid #d9e2d8;padding:5px 4px;text-align:center;vertical-align:middle;overflow-wrap:anywhere}thead th{background:#286343;color:#fff}tbody th{background:#f1f5ef}tbody tr:nth-child(even) td{background:#f6f8f5}td.adjusted,tr.is-hl th,tr.is-hl td{font-weight:bold;color:#235c36}table img{width:100%;max-width:150px;height:32px;object-fit:contain;object-position:center}tr{break-inside:avoid}.kss-seguros{display:grid;grid-template-columns:1fr 1fr;gap:3px;text-align:left}.kss-assist{text-align:left;font-size:8px;line-height:1.3}aside{font-size:9px;line-height:1.45;margin-top:16px;margin-bottom:12px;padding:10px 12px;background:#f2f6ef;border-top:2px solid #92bd35;color:#526359}aside b{font-size:10px;color:#174b34}footer{margin-top:auto;padding-top:8px;border-top:1px solid #92bd35;font-size:8px;color:#526359;line-height:1.4}.assist{width:100%;max-height:225mm;object-fit:contain}.small{font-size:8px}li{margin-bottom:4px}ul{padding-left:18px;text-align:left}@media screen{body{background:#e8ede8}section{background:#fff;width:210mm;min-height:297mm;margin:12px auto;padding:12mm;box-shadow:0 8px 24px #0002}}@media print{*{print-color-adjust:exact;-webkit-print-color-adjust:exact}}';
        janela.document.open();
        var documento = '<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><title>Proposta KSS 360 - ' + agencia + '</title><style>' + css + '</style></head><body>' + corpo + '</body></html>';
        janela.document.write(documento);
        janela.document.close();
        // Envia a simulação e a proposta ao servidor (só no acesso por link público).
        propostaPendente = documento;
        if (!salvarHistorico(true)) propostaPendente = null;
        janela.focus();
        var imagens = Array.prototype.slice.call(janela.document.images);
        Promise.all(imagens.map(function (img) {
            return img.decode ? img.decode().catch(function () { return null; }) : Promise.resolve();
        })).then(function () { janela.print(); });
    }
    function htmlEsc(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    function cl(id) { return document.getElementById(id); }
    function cv(id) { return cl('cl_' + id).value.trim(); }
    function sim(id) {
        var mapa = {
            agency: 'calc-agency', responsible: 'calc-responsible', phone: 'calc-phone', email: 'calc-email',
            units: 'calc-units', mixApto: 'calc-mix-apto', mixCasa: 'calc-mix-casa', mixComercio: 'calc-mix-com',
            mixEscritorio: 'calc-mix-esc', rent: 'calc-rent', sale: 'calc-sale', invoice: 'calc-invoice',
            currentRate: 'calc-current-rate', basis: 'calc-basis', rate: 'calc-rate', wages: 'calc-wages',
            minimum: 'calc-minimum'
        };
        return cl(mapa[id] || id);
    }
    function openClosing() {
        if (!salvarHistorico(true)) return;
        [['legal', 'agency'], ['signer', 'responsible'], ['cell', 'phone'], ['mail', 'email']].forEach(function (par) {
            if (!cv(par[0]) && sim(par[1])) cl('cl_' + par[0]).value = sim(par[1]).value;
        });
        cl('terms').textContent = 'Repasse incêndio: ' + sim('rate').value + '%. Base informada na simulação: ' + sim('basis').selectedOptions[0].textContent + '. Desconto KSI: ' + sim('wages').value + ' salário(s) de referência (confirmar condições finais).';
        updateAuth();
        saveClosing(true);
        if (!cl('calc-closing').open) cl('calc-closing').showModal();
    }
    function updateAuth() {
        cl('authText').textContent = 'A imobiliária ' + (cv('legal') || '[razão social]') + ', CNPJ ' + (cv('cnpj') || '[CNPJ]') + ', autoriza a KSI a realizar as configurações necessárias para integração das soluções KSS e habilitação dos acessos da equipe operacional, limitados ao escopo contratado e às regras de confidencialidade e LGPD. A implantação somente será liberada após assinatura e conferência dos documentos.';
    }
    function dataClosing() {
        return [['legal', 'Razão social'], ['cnpj', 'CNPJ'], ['address', 'Endereço completo'], ['signer', 'Nome do responsável legal'], ['cell', 'Celular'], ['mail', 'E-mail'], ['cpf', 'CPF'], ['rg', 'RG'], ['wname', 'Nome da testemunha'], ['wcpf', 'CPF da testemunha'], ['wmail', 'E-mail da testemunha'], ['wcell', 'Celular da testemunha'], ['w2name', 'Nome da testemunha 2'], ['w2cpf', 'CPF da testemunha 2'], ['w2mail', 'E-mail da testemunha 2'], ['w2cell', 'Celular da testemunha 2']].map(function (par) {
            return par[1] + ': ' + cv(par[0]);
        }).join('\n');
    }
    function copyClosing() {
        if (!ready()) return;
        var texto = dataClosing();
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(texto).then(function () { window.alert('Dados copiados.'); }, function () { window.prompt('Copie os dados:', texto); });
            return;
        }
        window.prompt('Copie os dados:', texto);
    }
    const contractBlocks=[["p", "CONTRATO DE PARCERIA USO DE IMAGEM E CONFIDENCIALIDADE DAS INFORMAÇÕES"], ["p", "VGT CORR SEGUROS, inscrita no CNPJ/MF sob o nº 10250094/0001-00, com sede na AV MAURILIO BIAGI, 800 – Cj 611/612, SANTA CRUZ DO JOSE JAQUES, CEP 14020-750, RIBEIRAO PRETO - SP, representada neste ato na forma de seu Contrato Social, doravante denominada \"CORRETORA\"."], ["p", "RAZÃO SOCIAL IMOBILIÁRIA  pessoa jurídica de direito privado, inscrita no CNPJ. Sob o nº. XXXXXX situada na cidade de Ribeirão Preto, na RUA,  CEP, neste ato representada por seu representante legal na forma do contrato social, doravante denominada \" IMOBILIÁRIA \";"], ["p", "Pelo presente instrumento particular e na melhor forma de direito, as partes acima qualificadas têm entre si, justo e acordado, o presente Contrato de Parceria, Uso de Imagem e Confidencialidade das Informações o qual será regido pelas cláusulas e condições seguintes, que mutuamente aceitam e outorgam, a saber:"], ["p", "Do Objeto"], ["p", "Cláusula 1ª - A finalidade desta parceria é a de colaboração reciproca entre as Partes, com"], ["p", "vistas a envidarem os seus melhores esforços visando aumentar o resultado na proteção dos imóveis administrados pela IMOBILIÁRIA, da orientação ou comercializaçãode seguros do ramo Imobiliário, aproveitando da sinergia existente entre SEGURADORA, CORRETORA  e IMOBILIÁRIA, proporcionando ao cliente maior agilidade e garantias para a contratação do seguro."], ["p", "Cláusula 2ª – Visando  o desenvolvimento harmônico, e progressivo, deste Contrato,  tem como escopo a autorização do uso de imagem da IMOBILIÁRIA, nas Redes Sociais, Sites e Sistemas do programa KSI, sempre visando a melhor divulgação dos produtos e serviços abrangidos por este contrato"], ["p", "Cláusula 3ª – Para tanto, as partes envolvidas com o objetivo de proteger e preserver o uso e tratamento dos dados e  adequada proteção às informações confidenciais (LGPD - Lei de Proteção de Dados Pessoais Lei Nº13.709/18), fornecidas para a CORRETORA , através do Sistema KSI e manipulada a todos seus funcionários e prepostos em razão  dos objetivos deste Contrato de Parceria, a fim de que as mesmas possam desenvolver as atividades contempladas especificamente neste instrumento, o qual vincular-se-á expressamente a este  Contrato de Parceria, o Termo de Confidencialidade firmado com todos os funcionários envolvidos no tratamento e uso destas informações, que ora é celebrado  para segurança jurídica de informações sigilosas das Partes."], ["p", "Parágrafo único -  As estipulações e obrigações constantes do presente instrumento serão aplicadas a toda e qualquer informação que seja revelada entre as PARTES"], ["p", "Cláusula 4ª -  A CORRETORA, através de seus corretores de seguros, consultores e analistas, apoiará a IMOBILIÁRIA na fase de oferta dos seguros, orientando e divulgando aos clientes sobre os produtos disponibilizados bem como esclarecendo dúvidas antes da Contratação."], ["p", "Cláusul 5ª  - Salvo expressamente disposto neste instrumento, a presente Parceria não altera nem modifica as obrigações nem as responsabilidades que CORRETORA e IMOBILIÁRIA têm nas operações de Seguros e naAdministração de Imóveis, nem significa renúncia a qualquer direito que uma Parte possa fazer em relação à outra em conformidade com as disposições legais e regulatórias que regem o relacionamento entre a CORRETORA e a IMOBILIÁRIA."], ["p", "Da  Exclusividade da contratação"], ["p", "Cláusula 6ª - . A presente contratação é celebrada em caráter exclusivo para o produto INCÊNDIO, FIANÇA e CAPITALIZAÇÃO."], ["p", "Da  Vigência/Resilição/Rescisão"], ["p", "Cláusula 7ª - . O presente Contrato vigorará por prazo indeterminado, podendo ser denunciado por qualquer das partes, a qualquer momento e sem ônus de multa na operação do seguro, podendo entretanto haver revisão de condições pactuadas de descontos entre a imobiliária e o sistema KSI independentemente de interpelação judicial ou extrajudicial, mediante notificação prévia e expressa, com antecedência mínima de 30 (trinta) dias para a contratação de novos seguros, período em que as partes deverão observar as condições contratuais."], ["p", "Cláusula 8ª - . O presente instrumento poderá ser considerado rescindido de pleno direito, por qualquer das partes, a qualquer tempo e sem necessidade de interpelação judicial ou extrajudicial, mediante notificação prévia e expressa, na ocorrência das seguintes hipóteses:"], ["p", "(a) Recuperação judicial ou extrajudicial requerida, deferida ou decretada, dissolução ou liquidação judicial ou extrajudicial, requerimento ou decretação de falência ou insolvência de qualquer das partes;"], ["p", "(b) Ocorrência de caso fortuito ou de força maior, assim definidos na legislação vigente, que impeça a execução do contrato pelo prazo de 30 (trinta) dias consecutivos;"], ["p", "(c) Descumprimento por qualquer das partes, das obrigações dispostas neste Contrato e em seu(s) Anexo(s), após notificação prévia para sanar a falha apontada em 05 (cinco) dias, contados do seu recebimento."], ["p", "Parágrafo único -  Nos casos das alíneas \"a\" e \"b\" da Cláusula 8ª, a rescisão não acarretará ônus às partes, sendo certo que no tocante às alíneas \"c\" a parte infratora responderá por eventuais perdas e danos apurados."], ["p", "Cláusula 9ª - . Os efeitos de fato e de direito decorrentes da rescisão deste instrumento não   operam em relação a eventuais valores devidos pelas partes ou em relação a serviços  solicitados durante a sua                  vigência e ainda não concluídos, tampouco quanto aeventuais perdas e danos originadas de qualquer ação ou omissão, culposa ou dolosa, de qualquer das partes, relacionadas às disposições contratuais, identificadas durante a vigência contratual."], ["p", "Da  Remuneração"], ["p", "Cláusula 10ª - . Para as apólices emitidas com a participação e apoio realizado pela CORRETORA, objeto desta Parceria, a IMOBILIÁRIA receberá um PRÓ-LABORE a ser pago diretamente pela seguradora na c/c da imobiliária, conforme percentuais ou valores ajustados abaixo, assim como os tributos legais pertinentes:"], ["table", [["TIPO DE SEGURO", "PRÓ-LABORE"], ["Imobiliário (incêndio) – (10.1)", "30,00 % sobre o prêmio bruto"], ["Imobiliário (incêndio) – (10.2)", "30,00 % sobre o prêmio bruto"], ["Fiança locatícia – (10.3)\n", "Pagamento de R$ 50,00 à R$ 100,00 por apólice emitida em nossa Susep.\nPossibilidade de Prolabore para imobiliária sobre a fatura imobiliária de acordo com cada seguradora."], ["Título de capitalização – (10.4)", "Conforme valor e vigência dos títulos, será pago a porcentagem de 1,5% à 4,00% a imobiliária. Quando houver produção/mês superior a R$ 200.000,00 ganhe adicional de comissão de 0,40% na modalidade escolhida."]]], ["p", "10.1 Seguro incêndio - A corretora cuidará de toda parte operacional e suporte."], ["p", "Para efeitos de apuração e pagamento Do PRÓ-LABORE, ajustado acima, a CORRETORA se valerá dos relatórios de totalização mensal que o sistema de administração da IMOBILIÁRIA disponibilizar (Sistema KSI), os registros internos específico para as propostas/apólices emitidas através desta Parceria. Podendo ainda, se o sistema da seguradora permitir, fazer o pagamento direto entre seguradora – imobiliária através do código de negócio."], ["p", "Paragrafo único - O repasse para imobiliária fica condicionado da seguinte forma: Todo seguro incêndio imobiliário seja feito através de nossa corretora, exceto em casos de recusa (Riscos Excluídos – devidamente listados nas Condições Gerais do produto), das  seguradoras parceiras  ou apólices particulares apresentadas por inquilinos."], ["p", "10.2  Seguro incêndio - A corretora cuidará de toda parte operacional e suporte."], ["p", "10.3  Seguro Fiança - caso seja feito este seguro pela CORRETORA, esta cuidará de toda parte operacional e suporte. A comissão deste seguro, caso houver, será repassado para a IMOBILIÁRIA. A CORRETORA , se responsabilizará pela escolha das Seguradoras."], ["p", "10.4  Capitalização - Caso seja feito através da CORRETORA o sistema da seguradora ficará habilitado para que a imobiliária faça as emissões diretamente na seguradora por um funcionário (imobiliária) designado através de um link disponibilizado pela CORRETORA."], ["p", "Nos resgates ou reaplicação, todos os pedidos e encaminhamentos terão o suporte da corretora, ficando a cargo da IMOBILIÁRIA o registro no Sistema KSI e a anexação dos documentos devidamente assinados."], ["p", "Dos — Tributos"], ["p", "Cláusula 11ª - Todos os tributos que forem devidos em decorrência do presente Contrato ou de \nsua execução, existentes ou que venham a ser criados, bem como as respectivas \nmajorações, mudanças de base de cálculo ou do período de apuração, reajustes,encargos moratórios e obrigações tributárias acessórias constituem ónus de responsabilidade do respectivo sujeito passivo da obrigação tributária, conforme definido na legislação vigente."], ["p", "Das Obrigações das Partes"], ["p", "Cláusula 12ª -Sem prejuízo do dever de cumprimento de suas obrigações legais e contratuais, a CORRETORA obriga-se a cumprir e fazer cumprir as seguintes obrigações relacionadas ao presente Contrato:"], ["p", "(a) Efetuar o pagamento dos tributos que sejam de sua competência por força de lei;"], ["p", "(b) Manter atualizado os seus dados cadastrais e societários, encaminhando cópia simples dos seus atos societários consolidados, quando solicitado por uma das partes;"], ["p", "(c) Responder por todo e qualquer dano causado, por si ou por seus empregados/profissionais/prepostos à IMOBILIÁRIA ou aos profissionais desta e a terceiros, independentemente de dolo ou culpa, notadamente a LGPD – Lei Geral de Proteção de Dados, obrigando sempre que solicitada a apresentar os respectivos Termos de Confidencialidade, celebrado entre seus funcionários e a CORRETORA."], ["p", "(d) Prestar as informações necessárias a todos os inquilinos e proprietários, inclusive assessorando no acionamento de assistência 24hs, disponibilizada pela Cia Seguradora patrocinadora da apólice;"], ["p", "(e) Transmitir à IMOBILIÁRIA todas as informações sobre os clientes a serem abordados para que esta possa estar ciente das ações adotadas e procedimentos aplicados sobre os produtos de seguros comercializados."], ["p", "(f) Dar ciencia dos procedimentos adotados a todos os inquilinos, através de protocolos de atuações dentro do sistema de administração da IMOBILIÁRIA (Sistema KSI)."], ["p", "(g) Prestar toda a assessoria ao cliente após a emissão da apólice e durante a sua vigência, inclusive para fins de renovação do seguro, salvo o disposto na Clausula 6ª § único.."], ["p", "(h) A CORRETORA terá acesso pelo Sistema KSI de todos os dados que corresponde ao banco de dados de todos os clientes da IMOBILIÁRIA, portanto, caso funcionários ou profissionais estejam vinculados diretamente ou indiretamente a CORRETORA e que venham repassar qualquer tipo de informação sensivel desta carteira de clientes, a CORRETORA responderá civilmente e penalmente por esses atos praticados, conforme preceitua a Lei 13.709/18 - LGPD;"], ["p", "(i) A CORRETORA acionará seu seguro de responsabilidade civil por sinistros indenizáveis que forem negados pela seguradora desde que tenha sido por seu erro ou omissão de informações no preenchimento da proposta, salvo por informações incorretas/imprecisas passadas pela imobiliária, locatários ou proprietários ou de acordo com as clausulas de exclusões das condições gerais da seguradora contratada."], ["p", "(j) As locações novas que forem passivas de amparo do seguro imobiliário (de acordo com as condições gerais do produto), terão cobertura provisória a partir da assinatura do contrato de locação, desde que o imóvel esteja devidamente habitado e que seja comunicado a CORRETORA no prazo de até 3 dias corridos em caso de sinistro."], ["p", "Cláusula 13ª - Sem prejuízo do dever de cumprimento de suas obrigações legais e contratuais, a IMOBILIÁRIA obriga-se a cumprir e fazer cumprir as seguintes obrigações relacionadas ao presente Contrato:"], ["p", "(a) Efetuar o pagamento dos tributos que sejam de sua competência por força de lei;"], ["p", "(b) Cumprir pontualmente com todas as suas obrigações fiscais, tributárias e previdenciárias que venham a incidir sobre o objeto do presente Contrato, no que se refere a PRÓ-LABORE."], ["p", "(c) Orientar os funcionários da IMOBILIÁRIA sobre os produtos disponibilizados, esclarecendo todas as dúvidas relacionadas à fase de contratação dos seguros e parceria celebrada."], ["p", "(d) Disponibilizar à CORRETORA todas as informações sobre os clientes a serem abordados, bem como o correto enquadramento dos tipos de imóveis e suas ocupações (residencial, comercial, e suas atividades) para que esta possa ter condições de efetuar a contratação do seguro com os dados necessários que o produto requeira para ser contratado e amparo securitário em eventual sinistro."], ["p", "(e) Os casos de atividades industriais, repúblicas ou atividade análogas, deverão ser informados no sistema para o correto procedimento de enquadramento de aceitação do risco junto a seguradora."], ["p", "(f) Realizar o pagamento das FATURAS pactuadas neste Contrato;"], ["p", "(g) O recebimento das comissões / pró-labore devidas, serão emitidas Nota Fiscal pela IMOBILIÁRIA ou por uma de suas coligadas."], ["p", "Das Rubricas e Responsábilidade Técnica"], ["p", "Cláusula – 14ª - . O representante da empresa VGT Corretora de Seguros Ltda,  parte deste Contrato, ao assinar o presente instrumento, assim como o representante da IMOBILIÁRIA, reconhecem e declaram ciência e concordância com as todas as suas disposições, bem como declaram que os vistos apostos pela pessoa abaixo identificada, em todas as páginas que compõem o referido instrumento contratual, são verdadeiros e terão a sua responsabilidade técnica e profissional na validade dos atos praticados junto aos orgãos governamentais.e de fiscalização profissional - SUSEP."], ["table", [["Identificação para os fins da Cláusula acima (Rubricas)", ""], ["Gustavo Gouvêa Tozzo\n", "Registro SUSEP – 201007152 | Cargo – Sócio Proprietário | CPF n° 029.737.788-80/ (16) 99991-7882 (celular)"]]], ["p", "Das Disposições Gerais"], ["p", "Cláusula 15ª - Validade do Instrumento. Os signatários declaram que possuem plena capacidade civil, sem qualquer impedimento legal, bem como possuem poderes específicos para a celebração do presente Contrato e estão devidamente autorizados na forma de seus respectivos atos societários."], ["p", "Cláusuloa 16ª - Tolerância. Qualquer tolerância pelas partes em relação às cláusulas e condições do presente instrumento ou mesmo o retardamento da exigibilidade de direitos, não importará em precedente, novação, moratória ou alteração, permanecendo todos os termos deste Contrato plenamente exigíveis e exequíveis."], ["p", "Cláusula – 17ª - Comunicações. Todas as comunicações decorrentes do presente instrumento poderão ser feitas por e-mail, salvo no que diz respeito à notificação prévia para resilição do presente contrato a qual deve ser feita, obrigatoriamente, por meio de correspondência devidamente protocolada."], ["p", "Do Foro"], ["p", "Cláusula – 18ª - Fica eleito o Foro da Comarca de Ribeirão Preto Estado de São Paulo para dirimir quaisquer dúvidas, questões ou litígios decorrentes do presente Contrato, renunciando as partes a qualquer outro, por mais privilegiado que seja."], ["p", "Ribeirão Preto, 27 de Novembro de 2026"], ["p", "___________________________________"], ["p", "VGT – Corretora de seguros"], ["p", "___________________________________"], ["p", "Responsável pela imobiliária:"], ["p", "Testemunhas 1"], ["p", "Nome:"], ["p", "RG:"], ["p", "CPF:"], ["p", "Testemunhas 2"], ["p", "Nome:"], ["p", "RG:"], ["p", "CPF:"]];
    const closingIds=['cl_legal','cl_cnpj','cl_address','cl_signer','cl_cell','cl_mail','cl_cpf','cl_rg','cl_wname','cl_wcpf','cl_wmail','cl_wcell','cl_w2name','cl_w2cpf','cl_w2mail','cl_w2cell','startDate','special','auth','verified'];
    function restoreClosing(r) {
        r = r || {};
        closingIds.forEach(function (id) {
            var e = cl(id);
            var v = r.formalization ? r.formalization[id] : '';
            if (!e) return;
            if (e.type === 'checkbox') e.checked = !!v;
            else e.value = v || '';
        });
        signedFiles = r.signedFiles || {};
        if (cl('signedProposal')) cl('signedProposal').value = '';
        if (cl('signedContract')) cl('signedContract').value = '';
        updateAuth();
        gate();
    }
    function saveClosing(silent) {
        if (!salvarHistorico(true)) return false;
        try {
            var records = lerHistorico();
            var r = null;
            for (var i = 0; i < records.length; i++) {
                if (records[i].id === activeSimulation) r = records[i];
            }
            if (!r) return false;
            r.formalization = {};
            closingIds.forEach(function (id) {
                var el = cl(id);
                r.formalization[id] = el.type === 'checkbox' ? el.checked : el.value;
            });
            r.signedFiles = signedFiles;
            localStorage.setItem(HIST_KEY, JSON.stringify(records));
            if (!silent) window.alert('Formalização salva no histórico.');
            return true;
        } catch (e) {
            window.alert('Não foi possível salvar a formalização. Verifique o espaço disponível no navegador.');
            return false;
        }
    }
    function attachSigned(key, input) {
        var f = input.files && input.files[0];
        if (!f) return;
        var id = activeSimulation;
        var reader = new FileReader();
        reader.onload = function () {
            if (id !== activeSimulation) return;
            if (!String(reader.result).startsWith('data:application/pdf') && !f.name.toLowerCase().endsWith('.pdf')) {
                window.alert('Selecione um PDF.');
                return;
            }
            signedFiles[key] = { name: f.name, data: reader.result };
            cl('verified').checked = false;
            gate();
            saveClosing(true);
        };
        reader.readAsDataURL(f);
    }
    function gate() {
        [['proposal', 'fileProposal'], ['contract', 'fileContract']].forEach(function (par) {
            var el = cl(par[1]);
            if (!el) return;
            el.replaceChildren();
            if (!signedFiles[par[0]]) return;
            var a = document.createElement('a');
            a.href = signedFiles[par[0]].data;
            a.download = signedFiles[par[0]].name;
            a.textContent = signedFiles[par[0]].name;
            el.append(a);
            var b = document.createElement('button');
            b.type = 'button';
            b.textContent = 'Remover';
            b.addEventListener('click', function () {
                delete signedFiles[par[0]];
                cl('verified').checked = false;
                gate();
                saveClosing(true);
            });
            el.append(b);
        });
        var ok = !!(signedFiles.proposal && signedFiles.contract && cl('verified').checked && cl('auth').checked);
        cl('handoff').disabled = !ok;
        cl('status').textContent = ok ? 'Documentação conferida — pronta para encaminhamento manual.' : 'Aguardando os dois documentos assinados e conferência.';
    }
    function handoffDocs() {
        if (cl('handoff').disabled) return;
        Object.keys(signedFiles).forEach(function (key) {
            var f = signedFiles[key];
            var a = document.createElement('a');
            a.href = f.data;
            a.download = f.name;
            a.click();
        });
    }
    function ready() {
        var invalid = cl('cf').querySelector(':invalid');
        if (invalid && invalid.closest('details')) invalid.closest('details').open = true;
        return cl('cf').reportValidity() && saveClosing(true);
    }
    function digitalClosing(kind) {
        window.alert('Na janela do documento, clique em Imprimir / salvar PDF e selecione Salvar como PDF. Depois envie o arquivo ao DocSign ou ao serviço de assinatura escolhido. Não há integração automática.');
        if (kind === 'proposal') closingDoc();
        else contractDoc();
    }
function printDocument(title,body,withLogo=true){let w=window.open('','_blank');if(!w){alert('Permita pop-ups.');return}w.document.write(`<!doctype html><html lang="pt-BR"><meta charset="utf-8"><title>${htmlEsc(title)}</title><style>@page{size:A4;margin:14mm}body{font:11pt Arial;color:#20332a;max-width:182mm;margin:auto}header{border-bottom:3px solid #92bd35;padding:8px 0}header img{width:150px;height:auto}h1{font-size:19pt}h2{font-size:13pt}p{line-height:1.45;white-space:pre-wrap}table{border-collapse:collapse;width:100%;font-size:9pt;margin:8px 0}th,td{border:1px solid #ccd8ce;padding:5px;vertical-align:middle}th{background:#286343;color:white}table img,table img.kss-benefit-logo{display:block!important;width:110px!important;max-width:100%!important;height:auto!important;max-height:38px!important;object-fit:contain!important;margin:0 auto!important}table td{overflow:hidden}table{table-layout:fixed}td,th{overflow-wrap:anywhere;text-align:center}td:first-child{text-align:left}td:has(img){width:24%;text-align:center}tr{break-inside:avoid}aside{background:#edf4e9;padding:10px;font-size:10pt;line-height:1.5}button{padding:10px;margin:12px 0}@media print{button{display:none}*{print-color-adjust:exact;-webkit-print-color-adjust:exact}}</style><body><button onclick="window.print()">Imprimir / salvar PDF</button>${withLogo?`<header><img src="${cl('calc-closing').querySelector('img').src}"></header>`:''}${body}</body></html>`);w.document.close();w.focus()}
function closingDoc(){if(!ready())return;calcularCalc();const esc=htmlEsc,v=id=>esc((sim(id)&&sim(id).value)||'Não informado');const tables=document.querySelectorAll('#calc-comparativo table');
 const metrics=`<aside><b>Premissas da simulação</b><br>Imóveis administrados: ${v('units')} · Ticket locação: R$ ${v('rent')} · Ticket vendas: R$ ${v('sale')} · Patrimônio ADM: ${fmtMoney(money(sim('units').value)*money(sim('sale').value))}<br>Fatura atual: R$ ${v('invoice')} · Repasse atual: ${v('currentRate')}% · Base: ${esc(sim('basis').selectedOptions[0].textContent)} · Repasse KSS: ${v('rate')}% · Salários KSI: ${v('wages')} × R$ 1.630,00<br>Composição: apartamento ${v('mixApto')}% · casa ${v('mixCasa')}% · comércio ${v('mixComercio')}% · escritório ${v('mixEscritorio')}%. Assistências estimadas: 3% da carteira/mês, R$ 200 por atendimento. Valores estimados, sujeitos às condições comerciais e contratuais.</aside>`;

let body='<h1>Proposta de fechamento e autorização de integração</h1><p>'+esc(dataClosing())+'</p><h2>Comparativo</h2>'+Array.from(tables).map(t=>{const copy=t.cloneNode(true);copy.removeAttribute('style');copy.querySelectorAll('img').forEach(img=>{img.removeAttribute('width');img.removeAttribute('height');img.removeAttribute('style');img.setAttribute('width','110');img.style.cssText='display:block;width:110px;max-width:100%;height:auto;max-height:38px;object-fit:contain;margin:0 auto;';});return copy.outerHTML}).join('')+metrics+'<h2>Condições comerciais</h2><p>'+esc(cl('terms').textContent)+'\nInício previsto: '+esc(cl('startDate').value)+'\n'+esc(cl('special').value)+'</p><h2>Autorização de integração KSS + KSI</h2><p>'+esc(cl('authText').textContent)+'</p><p>Data: '+new Date().toLocaleDateString('pt-BR')+'</p><p>________________________________ Imobiliária</p><p>________________________________ VGT Corretora de Seguros</p>';printDocument('Proposta de fechamento - '+cv('legal'),body)}
function contractDoc(){if(!ready())return;const esc=htmlEsc;const rate=Number(sim('rate').value).toLocaleString('pt-BR',{minimumFractionDigits:2,maximumFractionDigits:2});const basis=sim('basis').value==='bruto'?'prêmio bruto':'prêmio líquido (descontar 7% de IOF)';let witness=0;let body=contractBlocks.map(([kind,t],i)=>{if(kind==='table')return '<table>'+t.map((r,j)=>'<tr>'+r.map(c=>{let tag=j===0?'th':'td';return '<'+tag+'>'+esc(c==='30,00 % sobre o prêmio bruto'?rate+'% sobre o '+basis:c)+'</'+tag+'>'}).join('')+'</tr>').join('')+'</table>';if(t.startsWith('RAZÃO SOCIAL IMOBILIÁRIA'))t=cv('legal')+', pessoa jurídica de direito privado, inscrita no CNPJ sob nº '+cv('cnpj')+', com sede em '+cv('address')+', neste ato representada por '+cv('signer')+', CPF '+cv('cpf')+', RG '+cv('rg')+', e-mail '+cv('mail')+', celular '+cv('cell')+', na forma do contrato social, doravante denominada "IMOBILIÁRIA";';if(t.startsWith('Ribeirão Preto, 27 de Novembro'))t='Ribeirão Preto, '+new Date().toLocaleDateString('pt-BR',{day:'numeric',month:'long',year:'numeric'});if(t.startsWith('Responsável pela imobiliária:'))t+=' '+cv('signer');if(t==='Testemunhas 1'){witness=1;return '<h2>Testemunha 1</h2><p>________________________________</p>'}if(t==='Testemunhas 2'){witness=2;return '<h2>Testemunha 2</h2><p>________________________________</p>'}if(witness){let prefix=witness===1?'w':'w2';if(t==='Nome:')t+=' '+cv(prefix+'name');if(t==='RG:')return '';if(t==='CPF:')t+=' '+cv(prefix+'cpf')+'\nE-mail: '+cv(prefix+'mail')+'\nCelular: '+cv(prefix+'cell')}if(i===0)return '<h1>'+esc(t)+'</h1>';if(/^(Do Objeto|Da +Exclusividade|Da +Vigência|Da +Remuneração|Dos .*Tributos|Das Obrigações|Das Rubricas|Das Disposições|Do Foro)$/.test(t)||/^(Da +Exclusividade|Da +Vigência|Das Rubricas|Das Disposições)/.test(t))return '<h2>'+esc(t)+'</h2>';return '<p>'+esc(t)+'</p>'}).join('');printDocument('Contrato de parceria - '+cv('legal'),body,false)}
function digital(kind){alert('Na janela do documento, clique em Imprimir / salvar PDF e selecione Salvar como PDF. Depois envie o arquivo ao DocSign ou ao serviço de assinatura escolhido. Não há integração automática.');if(kind==='proposal')closingDoc();else contractDoc()}

    var raizCalc = document.getElementById('kss-calculadora');
    if (raizCalc) {
        raizCalc.addEventListener('click', function (ev) {
            var destino = ev.target.closest('[data-calc-goto]');
            if (!destino || !raizCalc.contains(destino)) return;
            irCalc(destino.getAttribute('data-calc-goto'), true);
        });
        raizCalc.addEventListener('input', function (ev) {
            var el = ev.target;
            if (el && el.matches && el.matches('input[data-kss-num]')) mascararCampo(el);
        });
        raizCalc.addEventListener('blur', function (ev) {
            var el = ev.target;
            if (el && el.matches && el.matches('input[data-kss-num][data-kss-pad]') && el.value) {
                el.value = formatarValorCampo(el.value, Number(el.getAttribute('data-kss-num')) || 0, true);
                calcularCalc();
            }
        }, true);
        raizCalc.addEventListener('input', calcularCalc);
        raizCalc.addEventListener('change', calcularCalc);
        var zerar = document.getElementById('calc-zerar');
        if (zerar) zerar.addEventListener('click', zerarCalc);
        var sumToggle = document.getElementById('calc-sum-toggle');
        var sumSide = document.getElementById('calc-side');
        if (sumToggle && sumSide) {
            sumToggle.addEventListener('click', function () {
                var aberto = sumSide.classList.toggle('is-open');
                sumToggle.setAttribute('aria-expanded', aberto ? 'true' : 'false');
                var chevron = document.getElementById('calc-sum-chevron');
                if (chevron) chevron.textContent = aberto ? 'Fechar ↓' : 'Ver dados ↑';
            });
        }
        var pdfCalc = document.getElementById('calc-pdf');
        if (pdfCalc) pdfCalc.addEventListener('click', gerarProposta);
        var salvarHist = document.getElementById('calc-salvar');
        if (salvarHist) salvarHist.addEventListener('click', function () { salvarHistorico(false); });
        var abrirHist = document.getElementById('calc-historico');
        if (abrirHist) abrirHist.addEventListener('click', abrirHistorico);
        var fecharHist = document.getElementById('calc-history-close');
        if (fecharHist) fecharHist.addEventListener('click', function () {
            var dialog = document.getElementById('calc-history-dialog');
            if (dialog && dialog.open) dialog.close();
        });
        var formalizar = document.getElementById('calc-fechar');
        if (formalizar) formalizar.addEventListener('click', openClosing);
        var fecharParceria = document.getElementById('calc-closing-close');
        if (fecharParceria) fecharParceria.addEventListener('click', function () {
            var dialog = document.getElementById('calc-closing');
            if (dialog && dialog.open) dialog.close();
        });
        ['cl_legal', 'cl_cnpj'].forEach(function (id) {
            var campo = document.getElementById(id);
            if (campo) campo.addEventListener('input', updateAuth);
        });
        ['auth', 'verified'].forEach(function (id) {
            var campo = document.getElementById(id);
            if (campo) campo.addEventListener('change', function () { gate(); saveClosing(true); });
        });
        var salvarForm = document.getElementById('calc-close-save');
        var salvarForm2 = document.getElementById('calc-close-save-2');
        if (salvarForm) salvarForm.addEventListener('click', function () { saveClosing(false); });
        if (salvarForm2) salvarForm2.addEventListener('click', function () { saveClosing(false); });
        var copiar = document.getElementById('calc-close-copy');
        if (copiar) copiar.addEventListener('click', copyClosing);
        var gerarDoc = document.getElementById('calc-close-doc');
        if (gerarDoc) gerarDoc.addEventListener('click', closingDoc);
        var gerarContrato = document.getElementById('calc-close-contract');
        if (gerarContrato) gerarContrato.addEventListener('click', contractDoc);
        var digitalProposta = document.getElementById('calc-close-digital-proposal');
        if (digitalProposta) digitalProposta.addEventListener('click', function () { digitalClosing('proposal'); });
        var digitalContrato = document.getElementById('calc-close-digital-contract');
        if (digitalContrato) digitalContrato.addEventListener('click', function () { digitalClosing('contract'); });
        var arquivoProposta = document.getElementById('signedProposal');
        if (arquivoProposta) arquivoProposta.addEventListener('change', function () { attachSigned('proposal', arquivoProposta); });
        var arquivoContrato = document.getElementById('signedContract');
        if (arquivoContrato) arquivoContrato.addEventListener('change', function () { attachSigned('contract', arquivoContrato); });
        var anexos = document.getElementById('handoff');
        if (anexos) anexos.addEventListener('click', handoffDocs);
        restaurarCalc();
        formatarTodosCampos();
        calcularCalc();
        irCalc(calcStep, false);
    }

})();
</script>
<?php
$content = ob_get_clean();
if (!empty($publico)) {
    // Acesso por link (sem login): só a calculadora, sem menu nem outras telas.
    require __DIR__ . '/../../layouts/calculadora-publica.php';
    return;
}
require __DIR__ . '/../../layouts/app.php';
