<?php

declare(strict_types=1);

use App\Services\PlanilhaKssImportService;
use App\Services\PlanilhaKssParser;
use App\Services\XlsxReader;

require_once dirname(__DIR__) . '/app/Core/helpers.php';
require_once dirname(__DIR__) . '/app/Core/autoload.php';

$failed = 0;
$passed = 0;

function check(bool $ok, string $message): void
{
    global $failed, $passed;
    if ($ok) {
        $passed++;
        echo "OK  {$message}\n";
        return;
    }
    $failed++;
    echo "FAIL  {$message}\n";
}

$parser = new PlanilhaKssParser();

check($parser->headerKey('Imobiliária*') === 'imobiliaria', 'header imobiliária');
check($parser->headerKey('Imóveis ativos*') === 'imoveis_ativos', 'header imóveis ativos');
check($parser->headerKey('Assist — Agendado') === 'assist_agendado', 'header assist agendado');
check($parser->headerKey('Valor M.O. custeado (R$)') === 'valor_mo', 'header valor MO');
check($parser->headerKey('% combinada de repasse') === 'percentual_repasse', 'header % repasse');
check($parser->headerKey('Qtd apólices emitidas') === 'qtd_apolices', 'header apólices');
check($parser->headerKey('Valor títulos CAP ($)') === 'valor_titulos', 'header valor CAP');
check($parser->headerKey('Valor da parcela — cotações ($)') === 'valor_cotacoes', 'header valor parcela cotações');
check($parser->headerKey('Valor da parcela — títulos CAP ($)') === 'valor_titulos', 'header valor parcela CAP');
check($parser->headerKey('Contrato KSI*') === 'contrato_ksi', 'header contrato');

check($parser->month('2026-09') === '2026-09', 'mês AAAA-MM');
check($parser->month('09/2026') === '2026-09', 'mês MM/AAAA');
check($parser->month('30/09/2026') === '2026-09', 'mês dd/mm/aaaa');
check($parser->date('2026-09-30') === '2026-09-30', 'data ISO');
check($parser->date('30/09/2026') === '2026-09-30', 'data BR');
check($parser->date('2026-09') === '2026-09-30', 'data a partir do mês');

check($parser->date(46295) === '2026-09-30', 'data serial Excel');
check($parser->month(46295) === '2026-09', 'mês serial Excel');

check($parser->intVal('1.200') === 1200, 'inteiro com milhar BR');
check($parser->intVal('14') === 14, 'inteiro simples');
check($parser->money('18.500,00') === 18500.0, 'moeda BR');
check($parser->money('R$ 18500,50') === 18500.5, 'moeda com prefixo');
check($parser->money(180000) === 180000.0, 'moeda numérica Excel');
check($parser->percentOrNull('12,5') === 12.5, 'percentual vírgula');
check($parser->percentOrNull(150) === 100.0, 'percentual teto 100');
check($parser->moneyOrNull('') === null, 'moeda vazia é nula');
check($parser->normalizeName('Lago Imóveis') === $parser->normalizeName('lago imoveis'), 'nome normalizado');

$xlsx = dirname(__DIR__) . '/planilhas/KSS360_Relatorio_Mensal_UNIVERSAL.xlsx';
check(is_file($xlsx), 'modelo xlsx existe');

$pure = new ReflectionMethod(XlsxReader::class, 'unzipPure');
$unzipped = $pure->invoke(new XlsxReader(), $xlsx);
check(isset($unzipped['xl/workbook.xml'], $unzipped['xl/worksheets/sheet3.xml']), 'abre xlsx sem extensão ZipArchive');

$parsed = $parser->parseFile($xlsx);
check(count($parsed['bi']) === 1, 'xlsx BI tem 1 linha');
check(count($parsed['garantias']) === 2, 'xlsx Garantias tem 2 linhas');
check(count($parsed['contratos']) === 2, 'xlsx Sem aceitação tem 2 linhas');

$bi = $parsed['bi'][0];
check($bi['imobiliaria'] === 'Lago Imóveis', 'BI imobiliária');
check($bi['ref_month'] === '2026-09', 'BI mês');
check((int) $bi['imoveis_ativos'] === 1200, 'BI imóveis');
check((int) $bi['solicitacoes_em_aberto'] === 14, 'BI agendado');
check((int) $bi['solicitacoes_concluidas'] === 28, 'BI concluído');
check((int) $bi['solicitacoes_canceladas'] === 3, 'BI canceladas');
check($bi['valor_mo_custeado'] === null || $bi['valor_mo_custeado'] === 0.0, 'BI M.O. vazio');
check((int) $bi['apolice_particular'] === 80, 'BI particular');
check((int) $bi['seguro_kss'] === 900, 'BI seguro KSS');
check((float) $bi['valor_fatura_atual'] === 18500.0, 'BI fatura');
check((float) $bi['percentual_repasse'] === 12.5, 'BI % repasse');
check((int) $bi['sem_aceitacao_total'] === 50, 'BI sem aceitação total');
check((int) $bi['sem_aceitacao_comercial'] === 40, 'BI comercial');
check((int) $bi['sem_aceitacao_residencial'] === 10, 'BI residencial');
check((int) $bi['garantia_porto'] === 120, 'BI Porto');
check((int) $bi['garantia_capitalizacao'] === 15, 'BI CAP onerosa');

$g1 = $parsed['garantias'][0];
check($g1['consultor'] === 'Ana Souza', 'garantia consultor');
check($g1['ref_date'] === '2026-09-30', 'garantia data');
check((int) $g1['cotacoes'] === 40, 'garantia qtd cotações');
check((int) $g1['cotacoes_individuais'] === 40, 'garantia cotações individuais copiam as gerais quando a coluna falta');
check((int) $g1['pre_aprovados'] === 22, 'garantia pré-aprovados');
check((int) $g1['apolices_emitidas'] === 12, 'garantia apólices');
check((float) $g1['valor_cotacoes'] === 180000.0, 'garantia valor cotações');
check((float) $g1['valor_titulos'] === 18000.0, 'garantia valor CAP');

$c1 = $parsed['contratos'][0];
check($c1['contrato_ksi'] === 'KSI-5501', 'contrato KSI');
check($c1['tipo'] === 'residencial', 'contrato tipo');
check($c1['notificado'] === true, 'contrato notificado sim');
check($parsed['contratos'][1]['notificado'] === false, 'contrato notificado nao');
check($parsed['contratos'][1]['tipo'] === 'comercial', 'contrato comercial');

$import = new PlanilhaKssImportService($parser);
$index = $import->indexImobiliarias([
    ['id' => 7, 'name' => 'Lago Imóveis'],
    ['id' => 9, 'name' => 'Outra Ltda'],
]);
check($import->resolveId('lago imoveis', $index) === 7, 'resolve imobiliária sem acento');
check($import->resolveId('Inexistente', $index) === null, 'resolve imobiliária inexistente');

$biInvalido = $parser->mapRows([
    ['Imobiliária*', 'Mês*', 'Imóveis ativos*'],
    ['', '2026-09', 10],
], 'bi');
check($biInvalido['rows'] === [] && $biInvalido['avisos'] !== [], 'BI sem imobiliária vira aviso');

$csv = sys_get_temp_dir() . '/kss360_test.csv';
file_put_contents($csv, "Imobiliária*;Mês*;Imóveis ativos*;Assist — Agendado\nTeste KSS;2026-08;10;2\n");
$fromCsv = $parser->parseFile($csv);
@unlink($csv);
check(count($fromCsv['bi']) === 1 && $fromCsv['bi'][0]['ref_month'] === '2026-08', 'CSV da aba BI');

$avisoTotal = $parser->mapBi([
    'imobiliaria' => 'Teste',
    'mes' => '2026-09',
    'sem_aceitacao_total' => 10,
    'sem_aceitacao_comercial' => 8,
    'sem_aceitacao_residencial' => 1,
], 4);
check(isset($avisoTotal['_aviso']), 'aviso quando total de sem aceitação não fecha');

$byHeader = $parser->fromSheets([
    'Outros' => [
        ['Imobiliária*', 'Mês*', 'Imóveis ativos*', 'Assist — Agendado'],
        ['Casa Azul', '2026-07', 33, 1],
    ],
]);
check(($byHeader['bi'][0]['imoveis_ativos'] ?? 0) === 33, 'reconhece aba BI pelo cabeçalho');

echo "\n{$passed} ok, {$failed} falha(s)\n";
exit($failed > 0 ? 1 : 0);
