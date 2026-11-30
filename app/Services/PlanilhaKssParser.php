<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;

final class PlanilhaKssParser
{
    public function __construct(
        private readonly XlsxReader $xlsxReader = new XlsxReader(),
    ) {
    }

    /**
     * @return array{
     *   bi: list<array<string, mixed>>,
     *   garantias: list<array<string, mixed>>,
     *   contratos: list<array<string, mixed>>,
     *   sinistros: list<array<string, mixed>>,
     *   avisos: list<string>
     * }
     */
    public function parseFile(string $path): array
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if ($ext === 'csv') {
            return $this->fromSheets(['BI' => $this->readCsv($path)]);
        }
        if ($ext !== 'xlsx') {
            throw new RuntimeException('Envie um arquivo .xlsx (planilha universal) ou .csv.');
        }

        return $this->fromSheets($this->xlsxReader->readSheets($path));
    }

    /**
     * @param array<string, list<list<mixed>>> $sheets
     * @return array{bi: list<array<string, mixed>>, garantias: list<array<string, mixed>>, contratos: list<array<string, mixed>>, sinistros: list<array<string, mixed>>, avisos: list<string>}
     */
    public function fromSheets(array $sheets): array
    {
        $bi = $garantias = $contratos = $sinistros = [];
        $avisos = [];
        $used = ['bi' => false, 'garantias' => false, 'contratos' => false, 'sinistros' => false];

        foreach ($sheets as $name => $rows) {
            $kind = $this->sheetKind((string) $name, $rows);
            if ($kind === null) {
                continue;
            }
            $used[$kind] = true;
            $mapped = $this->mapRows($rows, $kind);
            if ($kind === 'bi') {
                $bi = array_merge($bi, $mapped['rows']);
            } elseif ($kind === 'garantias') {
                $garantias = array_merge($garantias, $mapped['rows']);
            } elseif ($kind === 'sinistros') {
                $sinistros = array_merge($sinistros, $mapped['rows']);
            } else {
                $contratos = array_merge($contratos, $mapped['rows']);
            }
            $avisos = array_merge($avisos, $mapped['avisos']);
        }

        if ($bi === [] && $garantias === [] && $contratos === [] && $sinistros === []) {
            throw new RuntimeException('Nenhuma linha válida encontrada. Use as abas BI, Garantias, Sem aceitação e/ou Sinistros.');
        }
        if (!$used['bi'] && !$used['garantias'] && !$used['contratos'] && !$used['sinistros']) {
            $avisos[] = 'Nenhuma aba reconhecida. Renomeie para BI, Garantias, Sem aceitação ou Sinistros.';
        }

        return [
            'bi' => $bi,
            'garantias' => $garantias,
            'contratos' => $contratos,
            'sinistros' => $sinistros,
            'avisos' => $avisos,
        ];
    }

    /**
     * @param list<list<mixed>> $rows
     * @return array{rows: list<array<string, mixed>>, avisos: list<string>}
     */
    public function mapRows(array $rows, string $kind): array
    {
        if ($rows === []) {
            return ['rows' => [], 'avisos' => []];
        }
        $headers = array_map(fn (mixed $h): string => $this->headerKey((string) $h), $rows[0]);
        $out = [];
        $avisos = [];
        foreach (array_slice($rows, 1) as $index => $row) {
            $line = $index + 2;
            $assoc = [];
            foreach ($headers as $col => $key) {
                if ($key === '') {
                    continue;
                }
                $assoc[$key] = $row[$col] ?? '';
            }
            if ($this->rowIsEmpty($assoc)) {
                continue;
            }
            try {
                $out[] = match ($kind) {
                    'bi' => $this->mapBi($assoc, $line),
                    'garantias' => $this->mapGarantia($assoc, $line),
                    'sinistros' => $this->mapSinistro($assoc, $line),
                    default => $this->mapContrato($assoc, $line),
                };
            } catch (RuntimeException $exception) {
                $avisos[] = $exception->getMessage();
            }
        }

        return ['rows' => $out, 'avisos' => $avisos];
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    public function mapBi(array $row, int $line): array
    {
        $imobiliaria = $this->text($row['imobiliaria'] ?? '');
        $mes = $this->month($row['mes'] ?? '');
        if ($imobiliaria === '' || $mes === null) {
            throw new RuntimeException("BI linha {$line}: informe imobiliária e mês (AAAA-MM).");
        }

        $comercial = $this->intVal($row['sem_aceitacao_comercial'] ?? 0);
        $residencial = $this->intVal($row['sem_aceitacao_residencial'] ?? 0);
        $total = $this->intVal($row['sem_aceitacao_total'] ?? ($comercial + $residencial));

        $mapped = [
            'imobiliaria' => $imobiliaria,
            'ref_month' => $mes,
            'imoveis_ativos' => $this->intVal($row['imoveis_ativos'] ?? 0),
            'solicitacoes_em_aberto' => $this->intVal($row['assist_agendado'] ?? 0),
            'solicitacoes_concluidas' => $this->intVal($row['assist_concluido'] ?? 0),
            'solicitacoes_canceladas' => $this->intVal($row['assist_canceladas'] ?? 0),
            'valor_mo_custeado' => $this->moneyOrNull($row['valor_mo'] ?? null),
            'apolice_particular' => $this->intVal($row['seguro_particular'] ?? 0),
            'seguro_kss' => $this->intVal($row['seguro_kss'] ?? 0),
            'seguros_convencionais' => $this->intVal($row['seguro_convencional'] ?? 0),
            'cobertura_especial_temporaria' => $this->intVal($row['seguro_provisorio'] ?? 0),
            'isencao_especial' => $this->intVal($row['isencao_especial'] ?? 0),
            'valor_fatura_atual' => $this->moneyOrNull($row['valor_fatura'] ?? null),
            'percentual_repasse' => $this->percentOrNull($row['percentual_repasse'] ?? null),
            'sem_aceitacao_total' => $total,
            'sem_aceitacao_comercial' => $comercial,
            'sem_aceitacao_residencial' => $residencial,
            'formalizados_imobiliaria' => $this->intVal($row['formalizados'] ?? 0),
            'comunicacao_alto_risco' => $this->intVal($row['notificacao_kss'] ?? 0),
            'contratos_ksi_sem_amparo' => $this->intVal($row['ksi_sem_amparo'] ?? 0),
            'contratos_ksi_cobertura_definitiva' => $this->intVal($row['ksi_cobertura'] ?? 0),
            'garantia_porto' => $this->intVal($row['garantia_porto'] ?? 0),
            'garantia_pottencial' => $this->intVal($row['garantia_pottencial'] ?? 0),
            'garantia_too' => $this->intVal($row['garantia_too'] ?? 0),
            'garantia_credaluga' => $this->intVal($row['garantia_credaluga'] ?? 0),
            'garantia_capitalizacao' => $this->intVal($row['garantia_capitalizacao'] ?? 0),
            '_linha' => $line,
        ];
        if ($comercial + $residencial > 0 && $comercial + $residencial !== $total) {
            $mapped['_aviso'] = "BI linha {$line}: sem aceitação comercial+residencial ({$comercial}+{$residencial}) diferente do total ({$total}).";
        }

        return $mapped;
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    public function mapGarantia(array $row, int $line): array
    {
        $imobiliaria = $this->text($row['imobiliaria'] ?? '');
        $consultor = $this->text($row['consultor'] ?? '');
        $data = $this->date($row['data'] ?? ($row['mes'] ?? ''));
        if ($imobiliaria === '' || $consultor === '' || $data === null) {
            throw new RuntimeException("Garantias linha {$line}: informe imobiliária, consultor e data.");
        }

        $temGerais = array_key_exists('qtd_cotacoes', $row)
            && trim((string) $row['qtd_cotacoes']) !== '';
        $temIndividuais = array_key_exists('qtd_cotacoes_individuais', $row)
            && trim((string) $row['qtd_cotacoes_individuais']) !== '';
        $cotacoes = $temGerais ? $this->intVal($row['qtd_cotacoes']) : 0;
        $individuais = $temIndividuais ? $this->intVal($row['qtd_cotacoes_individuais']) : $cotacoes;
        if (!$temGerais && $temIndividuais) {
            $cotacoes = $individuais;
        }
        $temValorGerais = array_key_exists('valor_cotacoes', $row)
            && trim((string) $row['valor_cotacoes']) !== '';
        $temValorIndividuais = array_key_exists('valor_cotacoes_individuais', $row)
            && trim((string) $row['valor_cotacoes_individuais']) !== '';
        $valorCotacoes = $temValorGerais ? $this->money($row['valor_cotacoes']) : 0.0;
        $valorIndividuais = $temValorIndividuais ? $this->money($row['valor_cotacoes_individuais']) : $valorCotacoes;
        if (!$temValorGerais && $temValorIndividuais) {
            $valorCotacoes = $valorIndividuais;
        }

        $avisos = [];
        if ($temGerais && $temIndividuais && $individuais !== $cotacoes) {
            $avisos[] = "Garantias linha {$line}: cotações individuais ({$individuais}) diferem das cotações gerais ({$cotacoes}).";
        }
        if ($temValorGerais && $temValorIndividuais && abs($valorIndividuais - $valorCotacoes) > 0.009) {
            $avisos[] = "Garantias linha {$line}: o valor das cotações individuais difere do valor das cotações gerais.";
        }

        $mapped = [
            'imobiliaria' => $imobiliaria,
            'consultor' => $consultor,
            'ref_date' => $data,
            'cotacoes' => $cotacoes,
            'cotacoes_individuais' => $individuais,
            'pre_aprovados' => $this->intVal($row['qtd_pre_aprovados'] ?? 0),
            'recusados' => $this->intVal($row['qtd_recusados'] ?? 0),
            'apolices_emitidas' => $this->intVal($row['qtd_apolices'] ?? 0),
            'titulos_capitalizacao' => $this->intVal($row['qtd_titulos'] ?? 0),
            'valor_cotacoes' => $valorCotacoes,
            'valor_cotacoes_individuais' => $valorIndividuais,
            'valor_pre_aprovados' => $this->money($row['valor_pre_aprovados'] ?? 0),
            'valor_recusados' => $this->money($row['valor_recusados'] ?? 0),
            'valor_apolices' => $this->money($row['valor_apolices'] ?? 0),
            'valor_titulos' => $this->money($row['valor_titulos'] ?? 0),
            '_linha' => $line,
        ];
        if ($avisos !== []) {
            $mapped['_aviso'] = implode(' ', $avisos);
        }

        return $mapped;
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    public function mapContrato(array $row, int $line): array
    {
        $imobiliaria = $this->text($row['imobiliaria'] ?? '');
        $contrato = $this->text($row['contrato_ksi'] ?? '');
        $inquilino = $this->text($row['inquilino'] ?? '');
        if ($imobiliaria === '' || $contrato === '' || $inquilino === '') {
            throw new RuntimeException("Sem aceitação linha {$line}: informe imobiliária, contrato KSI e inquilino.");
        }

        $tipo = $this->slug((string) ($row['tipo'] ?? 'residencial'));
        if (!in_array($tipo, ['residencial', 'comercial'], true)) {
            throw new RuntimeException("Sem aceitação linha {$line}: tipo deve ser residencial ou comercial.");
        }

        return [
            'imobiliaria' => $imobiliaria,
            'contrato_ksi' => $contrato,
            'inquilino' => $inquilino,
            'endereco' => $this->text($row['endereco'] ?? ''),
            'tipo' => $tipo,
            'notificado' => $this->boolish($row['notificado'] ?? false),
            'observacoes' => $this->text($row['observacoes'] ?? '') ?: null,
            '_linha' => $line,
        ];
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    public function mapSinistro(array $row, int $line): array
    {
        $imobiliaria = $this->text($row['imobiliaria'] ?? '');
        $contrato = $this->text($row['contrato_ksi'] ?? '');
        $inquilino = $this->text($row['inquilino'] ?? '');
        if ($imobiliaria === '' || $contrato === '' || $inquilino === '') {
            throw new RuntimeException("Sinistros linha {$line}: informe imobiliária, contrato KSI e inquilino.");
        }

        $produto = $this->slug((string) ($row['modulo'] ?? 'incendio'));
        $produto = match ($produto) {
            'garantia', 'garantias' => 'garantias',
            'incendio', 'seguro incendio', '' => 'incendio',
            default => $produto,
        };
        if (!in_array($produto, ['incendio', 'garantias'], true)) {
            throw new RuntimeException("Sinistros linha {$line}: módulo deve ser incendio ou garantias.");
        }

        $status = $this->slug((string) ($row['status'] ?? 'aberto'));
        if ($status === '') {
            $status = 'aberto';
        }
        if (!in_array($status, ['aberto', 'cancelado', 'indenizado'], true)) {
            throw new RuntimeException("Sinistros linha {$line}: status deve ser aberto, cancelado ou indenizado.");
        }

        return [
            'imobiliaria' => $imobiliaria,
            'contrato_ksi' => $contrato,
            'produto' => $produto,
            'status' => $status,
            'inquilino' => $inquilino,
            'endereco' => $this->text($row['endereco'] ?? ''),
            'cobertura' => $this->text($row['cobertura'] ?? ''),
            'beneficiario' => $this->text($row['beneficiario'] ?? ''),
            'valor_reclamado' => $this->moneyOrNull($row['valor_reclamado'] ?? null),
            'valor_indenizado' => $this->moneyOrNull($row['valor_indenizado'] ?? null),
            'data_reclamacao' => $this->date($row['data_reclamacao'] ?? null),
            'data_abertura' => $this->date($row['data_abertura'] ?? null),
            'data_indenizacao' => $this->date($row['data_indenizacao'] ?? null),
            'observacoes' => $this->text($row['observacoes'] ?? '') ?: null,
            '_linha' => $line,
        ];
    }

    public function headerKey(string $header): string
    {
        $norm = $this->slug($header);
        $aliases = [
            'imobiliaria' => 'imobiliaria',
            'mes' => 'mes',
            'imoveis ativos' => 'imoveis_ativos',
            'assist agendado' => 'assist_agendado',
            'agendado' => 'assist_agendado',
            'assist concluido' => 'assist_concluido',
            'concluido' => 'assist_concluido',
            'assist canceladas' => 'assist_canceladas',
            'canceladas' => 'assist_canceladas',
            'valor m o custeado r' => 'valor_mo',
            'valor mo custeado r' => 'valor_mo',
            'valor mo custeado' => 'valor_mo',
            'valor mo' => 'valor_mo',
            'm o assist360' => 'valor_mo',
            'mo assist360' => 'valor_mo',
            'seguro particular' => 'seguro_particular',
            'seguro kss' => 'seguro_kss',
            'seguro convencional kss' => 'seguro_convencional',
            'seguro convencional' => 'seguro_convencional',
            'seguro provisorio kss' => 'seguro_provisorio',
            'seguro provisorio' => 'seguro_provisorio',
            'isencao especial' => 'isencao_especial',
            'valor atual da fatura r' => 'valor_fatura',
            'valor atual da fatura' => 'valor_fatura',
            'valor fatura atual' => 'valor_fatura',
            '% combinada de repasse' => 'percentual_repasse',
            'combinada de repasse' => 'percentual_repasse',
            'percentual de repasse' => 'percentual_repasse',
            'percentual repasse' => 'percentual_repasse',
            'sem aceitacao total' => 'sem_aceitacao_total',
            'sem aceitacao comercial' => 'sem_aceitacao_comercial',
            'sem aceitacao residencial' => 'sem_aceitacao_residencial',
            'formalizados para a imobiliaria' => 'formalizados',
            'formalizados' => 'formalizados',
            'com notificacao kss' => 'notificacao_kss',
            'notificacao kss' => 'notificacao_kss',
            'contratos ksi sem amparo' => 'ksi_sem_amparo',
            'sem notificacao kss' => 'ksi_sem_amparo',
            'contratos ksi cobertura definitiva' => 'ksi_cobertura',
            'garantia porto' => 'garantia_porto',
            'garantia pottencial' => 'garantia_pottencial',
            'garantia too' => 'garantia_too',
            'garantia credaluga' => 'garantia_credaluga',
            'garantia capitalizacao' => 'garantia_capitalizacao',
            'consultor' => 'consultor',
            'data' => 'data',
            'periodo' => 'data',
            'qtd cotacoes' => 'qtd_cotacoes',
            'qtd cotacoes gerais' => 'qtd_cotacoes',
            'cotacoes' => 'qtd_cotacoes',
            'cotacoes gerais' => 'qtd_cotacoes',
            'qtd cotacoes individuais' => 'qtd_cotacoes_individuais',
            'cotacoes individuais' => 'qtd_cotacoes_individuais',
            'qtd pre aprovados' => 'qtd_pre_aprovados',
            'pre aprovados' => 'qtd_pre_aprovados',
            'qtd recusados' => 'qtd_recusados',
            'recusados' => 'qtd_recusados',
            'qtd apolices emitidas' => 'qtd_apolices',
            'qtd apolices' => 'qtd_apolices',
            'apolices emitidas' => 'qtd_apolices',
            'qtd titulos cap quitados' => 'qtd_titulos',
            'qtd titulos cap' => 'qtd_titulos',
            'titulos cap' => 'qtd_titulos',
            'titulos capitalizacao' => 'qtd_titulos',
            'valor cotacoes' => 'valor_cotacoes',
            'valor cotacoes $' => 'valor_cotacoes',
            'valor cotacoes gerais' => 'valor_cotacoes',
            'valor cotacoes gerais $' => 'valor_cotacoes',
            'valor da parcela' => 'valor_cotacoes',
            'valor da parcela cotacoes' => 'valor_cotacoes',
            'valor da parcela cotacoes gerais' => 'valor_cotacoes',
            'valor cotacoes individuais' => 'valor_cotacoes_individuais',
            'valor cotacoes individuais $' => 'valor_cotacoes_individuais',
            'valor da parcela cotacoes individuais' => 'valor_cotacoes_individuais',
            'valor pre aprovados' => 'valor_pre_aprovados',
            'valor pre aprovados $' => 'valor_pre_aprovados',
            'valor da parcela pre aprovados' => 'valor_pre_aprovados',
            'valor recusados' => 'valor_recusados',
            'valor recusados $' => 'valor_recusados',
            'valor da parcela recusados' => 'valor_recusados',
            'valor apolices' => 'valor_apolices',
            'valor apolices $' => 'valor_apolices',
            'valor da parcela apolices' => 'valor_apolices',
            'valor titulos cap quitados' => 'valor_titulos',
            'valor titulos cap' => 'valor_titulos',
            'valor titulos cap $' => 'valor_titulos',
            'valor titulos' => 'valor_titulos',
            'valor da parcela titulos cap' => 'valor_titulos',
            'valor da parcela titulos' => 'valor_titulos',
            'contrato ksi' => 'contrato_ksi',
            'inquilino' => 'inquilino',
            'endereco' => 'endereco',
            'tipo' => 'tipo',
            'notificado' => 'notificado',
            'observacoes' => 'observacoes',
            'modulo' => 'modulo',
            'status' => 'status',
            'cobertura' => 'cobertura',
            'beneficiario' => 'beneficiario',
            'valor reclamado' => 'valor_reclamado',
            'valor indenizado' => 'valor_indenizado',
            'data reclamacao' => 'data_reclamacao',
            'data abertura' => 'data_abertura',
            'data indenizacao' => 'data_indenizacao',
        ];

        return $aliases[$norm] ?? '';
    }

    public function month(mixed $value): ?string
    {
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m');
        }
        if (is_int($value) || (is_float($value) && $value > 20000 && $value < 80000)) {
            $date = $this->excelDate((float) $value);

            return $date?->format('Y-m');
        }
        $raw = trim((string) $value);
        if ($raw === '') {
            return null;
        }
        if (preg_match('/^(\d{4})-(\d{1,2})/', $raw, $m)) {
            return sprintf('%04d-%02d', (int) $m[1], (int) $m[2]);
        }
        if (preg_match('/^(\d{1,2})[\/\-](\d{4})$/', $raw, $m)) {
            return sprintf('%04d-%02d', (int) $m[2], (int) $m[1]);
        }
        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $raw, $m)) {
            return sprintf('%04d-%02d', (int) $m[3], (int) $m[2]);
        }

        return null;
    }

    public function date(mixed $value): ?string
    {
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }
        if (is_int($value) || (is_float($value) && $value > 20000 && $value < 80000)) {
            return $this->excelDate((float) $value)?->format('Y-m-d');
        }
        $raw = trim((string) $value);
        if ($raw === '') {
            return null;
        }
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $raw, $m)) {
            return sprintf('%04d-%02d-%02d', (int) $m[1], (int) $m[2], (int) $m[3]);
        }
        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $raw, $m)) {
            return sprintf('%04d-%02d-%02d', (int) $m[3], (int) $m[2], (int) $m[1]);
        }
        $month = $this->month($raw);
        if ($month !== null) {
            $last = \DateTime::createFromFormat('Y-m-d', $month . '-01');

            return $last ? $last->modify('last day of this month')->format('Y-m-d') : null;
        }

        return null;
    }

    public function money(mixed $value): float
    {
        return $this->moneyOrNull($value) ?? 0.0;
    }

    public function moneyOrNull(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_int($value) || is_float($value)) {
            $amount = round((float) $value, 2);

            return $amount > 0 ? $amount : ($amount === 0.0 ? 0.0 : null);
        }
        $raw = trim(str_replace(['R$', '$', '%', "\u{00a0}"], '', (string) $value));
        $raw = trim($raw);
        if ($raw === '') {
            return null;
        }
        if (str_contains($raw, ',')) {
            $raw = str_replace('.', '', $raw);
            $raw = str_replace(',', '.', $raw);
        }
        if (!is_numeric($raw)) {
            return null;
        }

        return round((float) $raw, 2);
    }

    public function percentOrNull(mixed $value): ?float
    {
        $amount = $this->moneyOrNull($value);
        if ($amount === null) {
            return null;
        }

        return max(0.0, min(100.0, $amount));
    }

    public function intVal(mixed $value): int
    {
        if (is_int($value)) {
            return max(0, $value);
        }
        if (is_float($value)) {
            return max(0, (int) round($value));
        }
        $raw = trim((string) $value);
        if ($raw === '') {
            return 0;
        }
        if (str_contains($raw, ',')) {
            $raw = str_replace('.', '', $raw);
            $raw = str_replace(',', '.', $raw);
        } elseif (preg_match('/^\d{1,3}(\.\d{3})+$/', $raw)) {
            $raw = str_replace('.', '', $raw);
        }
        if (!is_numeric($raw)) {
            return 0;
        }

        return max(0, (int) round((float) $raw));
    }

    public function slug(string $value): string
    {
        $value = mb_strtolower(trim($value));
        $value = strtr($value, [
            'á' => 'a', 'à' => 'a', 'ã' => 'a', 'â' => 'a', 'ä' => 'a',
            'é' => 'e', 'ê' => 'e', 'è' => 'e',
            'í' => 'i', 'ì' => 'i',
            'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ò' => 'o',
            'ú' => 'u', 'ù' => 'u', 'ü' => 'u',
            'ç' => 'c',
        ]);
        $value = str_replace(['*', '—', '–'], ' ', $value);
        $value = preg_replace('/[^a-z0-9%]+/', ' ', $value) ?? $value;

        return trim(preg_replace('/\s+/', ' ', $value) ?? $value);
    }

    public function normalizeName(string $name): string
    {
        return $this->slug($name);
    }

    /**
     * @param list<list<mixed>> $rows
     */
    private function sheetKind(string $name, array $rows): ?string
    {
        $norm = $this->slug($name);
        if (in_array($norm, ['bi', 'carteira', 'indicadores'], true)) {
            return 'bi';
        }
        if (in_array($norm, ['garantias', 'funil', 'consultores'], true)) {
            return 'garantias';
        }
        if (str_contains($norm, 'sinistro')) {
            return 'sinistros';
        }
        if (str_contains($norm, 'aceitacao') || str_contains($norm, 'contrato')) {
            return 'contratos';
        }
        if ($rows === []) {
            return null;
        }
        $keys = array_map(fn (mixed $h): string => $this->headerKey((string) $h), $rows[0]);
        if (in_array('imoveis_ativos', $keys, true) || in_array('assist_agendado', $keys, true)) {
            return 'bi';
        }
        if (in_array('consultor', $keys, true) && (in_array('qtd_cotacoes', $keys, true) || in_array('qtd_cotacoes_individuais', $keys, true))) {
            return 'garantias';
        }
        if (in_array('valor_reclamado', $keys, true) || in_array('modulo', $keys, true) || in_array('data_reclamacao', $keys, true)) {
            return 'sinistros';
        }
        if (in_array('contrato_ksi', $keys, true)) {
            return 'contratos';
        }

        return null;
    }

    /**
     * @param array<string, mixed> $row
     */
    private function rowIsEmpty(array $row): bool
    {
        foreach ($row as $value) {
            if (trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }

    private function text(mixed $value): string
    {
        return trim(preg_replace('/\s+/', ' ', (string) $value) ?? (string) $value);
    }

    private function boolish(mixed $value): bool
    {
        $raw = $this->slug((string) $value);

        return in_array($raw, ['1', 'sim', 's', 'yes', 'true', 'x', 'notificado'], true);
    }

    private function excelDate(float $serial): ?\DateTimeImmutable
    {
        if ($serial < 20000 || $serial > 80000) {
            return null;
        }
        $days = (int) round($serial);

        return (new \DateTimeImmutable('1899-12-30'))->modify('+' . $days . ' days');
    }

    /**
     * @return list<list<mixed>>
     */
    private function readCsv(string $path): array
    {
        $fh = fopen($path, 'rb');
        if ($fh === false) {
            throw new RuntimeException('Não foi possível ler o CSV.');
        }
        $rows = [];
        while (($line = fgets($fh)) !== false) {
            $line = preg_replace('/^\xEF\xBB\xBF/', '', $line) ?? $line;
            $sep = str_contains($line, ';') ? ';' : ',';
            $rows[] = str_getcsv($line, $sep, '"', '\\');
        }
        fclose($fh);

        return $rows;
    }
}
