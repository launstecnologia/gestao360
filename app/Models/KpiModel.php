<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class KpiModel
{
    public function findByImobiliaria(int $imobiliariaId): ?array
    {
        $this->ensureSchema();
        $table = $this->imobiliariasTable();
        $idColumn = $this->imobiliariasIdColumn();
        $nameColumn = $this->imobiliariasNameColumn();

        $sql = "SELECT k.*, i.`{$nameColumn}` AS imobiliaria_name
                FROM imobiliaria_kpis k
                INNER JOIN `{$table}` i ON i.`{$idColumn}` = k.imobiliaria_id
                WHERE k.imobiliaria_id = :imobiliaria_id
                LIMIT 1";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([':imobiliaria_id' => $imobiliariaId]);
        $row = $stmt->fetch();

        return $row !== false ? $this->mapKpiRow($row) : null;
    }

    public function listAll(): array
    {
        $this->ensureSchema();
        $table = $this->imobiliariasTable();
        $idColumn = $this->imobiliariasIdColumn();
        $nameColumn = $this->imobiliariasNameColumn();
        $tipoColumn = $this->optionalTipoColumn();

        $where = $tipoColumn !== null ? "WHERE i.`{$tipoColumn}` <> 'administrador'" : '';

        $sql = "SELECT k.*, i.`{$nameColumn}` AS imobiliaria_name
                FROM imobiliaria_kpis k
                INNER JOIN `{$table}` i ON i.`{$idColumn}` = k.imobiliaria_id
                {$where}
                ORDER BY i.`{$nameColumn}` ASC";
        $stmt = Database::connection()->query($sql);
        $rows = $stmt->fetchAll();

        return array_map(fn (array $row): array => $this->mapKpiRow($row), $rows);
    }

    public function upsert(int $imobiliariaId, array $metrics, int $adminId): void
    {
        $this->ensureSchema();
        $restricoes = $this->normalizeRestricoesMetrics($metrics);
        $garantias = $this->normalizeGarantiasMetrics($metrics);
        $params = [
            ':imobiliaria_id' => $imobiliariaId,
            ':imoveis_ativos' => (int) ($metrics['imoveis_ativos'] ?? 0),
            ':apolice_particular' => (int) ($metrics['apolice_particular'] ?? 0),
            ':seguro_kss' => (int) ($metrics['seguro_kss'] ?? 0),
            ':seguros_convencionais' => (int) ($metrics['seguros_convencionais'] ?? 0),
            ':cobertura_especial_temporaria' => (int) ($metrics['cobertura_especial_temporaria'] ?? 0),
            ':isencao_especial' => $restricoes['isencao_especial'],
            ':variacao_mes_anterior' => $metrics['variacao_mes_anterior'] ?? null,
            ':solicitacoes_ref_month' => $metrics['solicitacoes_ref_month'] ?? null,
            ':solicitacoes_concluidas' => (int) ($metrics['solicitacoes_concluidas'] ?? 0),
            ':solicitacoes_em_aberto' => (int) ($metrics['solicitacoes_em_aberto'] ?? 0),
            ':solicitacoes_canceladas' => (int) ($metrics['solicitacoes_canceladas'] ?? 0),
            ':valor_mo_custeado' => $metrics['valor_mo_custeado'] ?? null,
            ':valor_fatura_atual' => $metrics['valor_fatura_atual'] ?? null,
            ':percentual_repasse' => $metrics['percentual_repasse'] ?? null,
            ':updated_at' => date('Y-m-d H:i:s'),
            ':updated_by' => $adminId > 0 ? $adminId : null,
            ':sem_aceitacao_total' => $restricoes['sem_aceitacao_total'],
            ':sem_aceitacao_comercial' => $restricoes['sem_aceitacao_comercial'],
            ':sem_aceitacao_residencial' => $restricoes['sem_aceitacao_residencial'],
            ':formalizados_imobiliaria' => $restricoes['formalizados_imobiliaria'],
            ':comunicacao_alto_risco' => $restricoes['comunicacao_alto_risco'],
            ':contratos_ksi_sem_amparo' => $restricoes['contratos_ksi_sem_amparo'],
            ':contratos_ksi_cobertura_definitiva' => $restricoes['contratos_ksi_cobertura_definitiva'],
            ':garantia_porto' => $garantias['garantia_porto'],
            ':garantia_pottencial' => $garantias['garantia_pottencial'],
            ':garantia_too' => $garantias['garantia_too'],
            ':garantia_credaluga' => $garantias['garantia_credaluga'],
            ':garantia_capitalizacao' => $garantias['garantia_capitalizacao'],
        ];

        $sql = 'INSERT INTO imobiliaria_kpis (
                    imobiliaria_id, imoveis_ativos, apolice_particular, seguro_kss,
                    seguros_convencionais, cobertura_especial_temporaria, isencao_especial,
                    sem_aceitacao_total, sem_aceitacao_comercial, sem_aceitacao_residencial,
                    formalizados_imobiliaria, comunicacao_alto_risco,
                    contratos_ksi_sem_amparo, contratos_ksi_cobertura_definitiva,
                    garantia_porto, garantia_pottencial, garantia_too, garantia_credaluga, garantia_capitalizacao,
                    variacao_mes_anterior,
                    solicitacoes_ref_month, solicitacoes_concluidas, solicitacoes_em_aberto, solicitacoes_canceladas,
                    valor_mo_custeado, valor_fatura_atual, percentual_repasse,
                    updated_at, updated_by
                ) VALUES (
                    :imobiliaria_id, :imoveis_ativos, :apolice_particular, :seguro_kss,
                    :seguros_convencionais, :cobertura_especial_temporaria, :isencao_especial,
                    :sem_aceitacao_total, :sem_aceitacao_comercial, :sem_aceitacao_residencial,
                    :formalizados_imobiliaria, :comunicacao_alto_risco,
                    :contratos_ksi_sem_amparo, :contratos_ksi_cobertura_definitiva,
                    :garantia_porto, :garantia_pottencial, :garantia_too, :garantia_credaluga, :garantia_capitalizacao,
                    :variacao_mes_anterior,
                    :solicitacoes_ref_month, :solicitacoes_concluidas, :solicitacoes_em_aberto, :solicitacoes_canceladas,
                    :valor_mo_custeado, :valor_fatura_atual, :percentual_repasse,
                    :updated_at, :updated_by
                )
                ON DUPLICATE KEY UPDATE
                    imoveis_ativos = VALUES(imoveis_ativos),
                    apolice_particular = VALUES(apolice_particular),
                    seguro_kss = VALUES(seguro_kss),
                    seguros_convencionais = VALUES(seguros_convencionais),
                    cobertura_especial_temporaria = VALUES(cobertura_especial_temporaria),
                    isencao_especial = VALUES(isencao_especial),
                    sem_aceitacao_total = VALUES(sem_aceitacao_total),
                    sem_aceitacao_comercial = VALUES(sem_aceitacao_comercial),
                    sem_aceitacao_residencial = VALUES(sem_aceitacao_residencial),
                    formalizados_imobiliaria = VALUES(formalizados_imobiliaria),
                    comunicacao_alto_risco = VALUES(comunicacao_alto_risco),
                    contratos_ksi_sem_amparo = VALUES(contratos_ksi_sem_amparo),
                    contratos_ksi_cobertura_definitiva = VALUES(contratos_ksi_cobertura_definitiva),
                    garantia_porto = VALUES(garantia_porto),
                    garantia_pottencial = VALUES(garantia_pottencial),
                    garantia_too = VALUES(garantia_too),
                    garantia_credaluga = VALUES(garantia_credaluga),
                    garantia_capitalizacao = VALUES(garantia_capitalizacao),
                    variacao_mes_anterior = VALUES(variacao_mes_anterior),
                    solicitacoes_ref_month = VALUES(solicitacoes_ref_month),
                    solicitacoes_concluidas = VALUES(solicitacoes_concluidas),
                    solicitacoes_em_aberto = VALUES(solicitacoes_em_aberto),
                    solicitacoes_canceladas = VALUES(solicitacoes_canceladas),
                    valor_mo_custeado = VALUES(valor_mo_custeado),
                    valor_fatura_atual = VALUES(valor_fatura_atual),
                    percentual_repasse = VALUES(percentual_repasse),
                    updated_at = VALUES(updated_at),
                    updated_by = VALUES(updated_by)';

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
    }

    public function saveMonthlyHistory(int $imobiliariaId, array $months): void
    {
        $pdo = Database::connection();
        $delete = $pdo->prepare('DELETE FROM imobiliaria_kpi_meses WHERE imobiliaria_id = :imobiliaria_id');
        $delete->execute([':imobiliaria_id' => $imobiliariaId]);

        if ($months === []) {
            return;
        }

        $insert = $pdo->prepare(
            'INSERT INTO imobiliaria_kpi_meses (
                imobiliaria_id, ref_month, imoveis_ativos,
                solicitacoes_concluidas, solicitacoes_em_aberto, solicitacoes_canceladas
             ) VALUES (
                :imobiliaria_id, :ref_month, :imoveis_ativos,
                :solicitacoes_concluidas, :solicitacoes_em_aberto, :solicitacoes_canceladas
             )'
        );

        foreach ($months as $month) {
            $refMonth = (string) ($month['ref_month'] ?? '');
            if (!preg_match('/^\d{4}-\d{2}$/', $refMonth)) {
                continue;
            }

            $insert->execute([
                ':imobiliaria_id' => $imobiliariaId,
                ':ref_month' => $refMonth,
                ':imoveis_ativos' => (int) ($month['imoveis_ativos'] ?? 0),
                ':solicitacoes_concluidas' => (int) ($month['solicitacoes_concluidas'] ?? 0),
                ':solicitacoes_em_aberto' => (int) ($month['solicitacoes_em_aberto'] ?? 0),
                ':solicitacoes_canceladas' => (int) ($month['solicitacoes_canceladas'] ?? 0),
            ]);
        }
    }

    public function getMonthlyHistory(int $imobiliariaId, int $limit = 6): array
    {
        $sql = 'SELECT ref_month, imoveis_ativos,
                       solicitacoes_concluidas, solicitacoes_em_aberto, solicitacoes_canceladas
                FROM imobiliaria_kpi_meses
                WHERE imobiliaria_id = :imobiliaria_id
                ORDER BY ref_month DESC
                LIMIT ' . max(1, $limit);
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([':imobiliaria_id' => $imobiliariaId]);
        $rows = array_reverse($stmt->fetchAll());

        return array_map(fn (array $row): array => $this->mapMonthRow($row), $rows);
    }

    /**
     * Lista todos os meses cadastrados (mais recentes primeiro).
     *
     * @return array<int, array<string, mixed>>
     */
    public function listMonths(int $imobiliariaId): array
    {
        $sql = 'SELECT ref_month, imoveis_ativos,
                       solicitacoes_concluidas, solicitacoes_em_aberto, solicitacoes_canceladas
                FROM imobiliaria_kpi_meses
                WHERE imobiliaria_id = :imobiliaria_id
                ORDER BY ref_month DESC';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([':imobiliaria_id' => $imobiliariaId]);

        return array_map(fn (array $row): array => $this->mapMonthRow($row), $stmt->fetchAll());
    }

    public function findMonth(int $imobiliariaId, string $refMonth): ?array
    {
        $sql = 'SELECT ref_month, imoveis_ativos,
                       solicitacoes_concluidas, solicitacoes_em_aberto, solicitacoes_canceladas
                FROM imobiliaria_kpi_meses
                WHERE imobiliaria_id = :imobiliaria_id AND ref_month = :ref_month
                LIMIT 1';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([
            ':imobiliaria_id' => $imobiliariaId,
            ':ref_month' => $refMonth,
        ]);
        $row = $stmt->fetch();

        return $row !== false ? $this->mapMonthRow($row) : null;
    }

    /**
     * Mês que o BI publica para uma imobiliária: o mais recente em ou antes da competência.
     */
    public function findPublishedMonth(int $imobiliariaId, string $competencia): ?array
    {
        if (!preg_match('/^\d{4}-\d{2}$/', $competencia)) {
            return null;
        }

        $this->ensureSchema();
        $sql = 'SELECT ref_month, imoveis_ativos,
                       solicitacoes_concluidas, solicitacoes_em_aberto, solicitacoes_canceladas
                FROM imobiliaria_kpi_meses
                WHERE imobiliaria_id = :imobiliaria_id AND ref_month <= :competencia
                ORDER BY ref_month DESC
                LIMIT 1';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([
            ':imobiliaria_id' => $imobiliariaId,
            ':competencia' => $competencia,
        ]);
        $row = $stmt->fetch();

        return $row !== false ? $this->mapMonthRow($row) : null;
    }

    /**
     * Mesmo recorte de findPublishedMonth, para todas as imobiliárias.
     *
     * @return array<int, array<string, mixed>>
     */
    public function mapPublishedMonths(string $competencia): array
    {
        if (!preg_match('/^\d{4}-\d{2}$/', $competencia)) {
            return [];
        }

        $this->ensureSchema();
        $sql = 'SELECT m.imobiliaria_id, m.ref_month, m.imoveis_ativos,
                       m.solicitacoes_concluidas, m.solicitacoes_em_aberto, m.solicitacoes_canceladas
                FROM imobiliaria_kpi_meses m
                INNER JOIN (
                    SELECT imobiliaria_id, MAX(ref_month) AS ref_month
                    FROM imobiliaria_kpi_meses
                    WHERE ref_month <= :competencia
                    GROUP BY imobiliaria_id
                ) pick ON pick.imobiliaria_id = m.imobiliaria_id AND pick.ref_month = m.ref_month';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([':competencia' => $competencia]);

        $months = [];
        foreach ($stmt->fetchAll() as $row) {
            $months[(int) $row['imobiliaria_id']] = $this->mapMonthRow($row);
        }

        return $months;
    }

    public function upsertMonth(int $imobiliariaId, array $month): void
    {
        $refMonth = (string) ($month['ref_month'] ?? '');
        if (!preg_match('/^\d{4}-\d{2}$/', $refMonth)) {
            throw new \InvalidArgumentException('Mês inválido.');
        }

        $sql = 'INSERT INTO imobiliaria_kpi_meses (
                    imobiliaria_id, ref_month, imoveis_ativos,
                    solicitacoes_concluidas, solicitacoes_em_aberto, solicitacoes_canceladas
                ) VALUES (
                    :imobiliaria_id, :ref_month, :imoveis_ativos,
                    :solicitacoes_concluidas, :solicitacoes_em_aberto, :solicitacoes_canceladas
                )
                ON DUPLICATE KEY UPDATE
                    imoveis_ativos = VALUES(imoveis_ativos),
                    solicitacoes_concluidas = VALUES(solicitacoes_concluidas),
                    solicitacoes_em_aberto = VALUES(solicitacoes_em_aberto),
                    solicitacoes_canceladas = VALUES(solicitacoes_canceladas)';

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([
            ':imobiliaria_id' => $imobiliariaId,
            ':ref_month' => $refMonth,
            ':imoveis_ativos' => (int) ($month['imoveis_ativos'] ?? 0),
            ':solicitacoes_concluidas' => (int) ($month['solicitacoes_concluidas'] ?? 0),
            ':solicitacoes_em_aberto' => (int) ($month['solicitacoes_em_aberto'] ?? 0),
            ':solicitacoes_canceladas' => (int) ($month['solicitacoes_canceladas'] ?? 0),
        ]);
    }

    public function deleteMonth(int $imobiliariaId, string $refMonth): void
    {
        $stmt = Database::connection()->prepare(
            'DELETE FROM imobiliaria_kpi_meses WHERE imobiliaria_id = :imobiliaria_id AND ref_month = :ref_month'
        );
        $stmt->execute([
            ':imobiliaria_id' => $imobiliariaId,
            ':ref_month' => $refMonth,
        ]);
    }

    public function getAggregatedMonthlyHistory(int $limit = 6): array
    {
        $sql = 'SELECT ref_month,
                       SUM(imoveis_ativos) AS imoveis_ativos,
                       SUM(solicitacoes_concluidas) AS solicitacoes_concluidas,
                       SUM(solicitacoes_em_aberto) AS solicitacoes_em_aberto,
                       SUM(solicitacoes_canceladas) AS solicitacoes_canceladas
                FROM imobiliaria_kpi_meses
                GROUP BY ref_month
                ORDER BY ref_month DESC
                LIMIT ' . max(1, $limit);
        $stmt = Database::connection()->query($sql);
        $rows = array_reverse($stmt->fetchAll());

        return array_map(fn (array $row): array => $this->mapMonthRow($row), $rows);
    }

    /**
     * Fatura e percentual de cada imobiliária, para a comissão do valor potencial.
     *
     * @return list<array<string, mixed>>
     */
    public function listFaturaPorImobiliaria(?int $imobiliariaId = null): array
    {
        $this->ensureSchema();
        $table = $this->imobiliariasTable();
        $idCol = $this->imobiliariasIdColumn();
        $nameCol = $this->imobiliariasNameColumn();
        $sql = 'SELECT k.imobiliaria_id,
                       i.`' . $nameCol . '` AS nome,
                       k.imoveis_ativos,
                       k.percentual_repasse,
                       k.valor_fatura_atual
                FROM imobiliaria_kpis k
                INNER JOIN `' . $table . '` i ON i.`' . $idCol . '` = k.imobiliaria_id';
        $params = [];
        if ($imobiliariaId !== null) {
            $sql .= ' WHERE k.imobiliaria_id = :id';
            $params['id'] = $imobiliariaId;
        }
        $sql .= ' ORDER BY nome';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        return is_array($rows) ? $rows : [];
    }

    public function aggregateAll(): ?array
    {
        $this->ensureSchema();
        $sql = 'SELECT
                    SUM(imoveis_ativos) AS imoveis_ativos,
                    SUM(apolice_particular) AS apolice_particular,
                    SUM(seguro_kss) AS seguro_kss,
                    SUM(seguros_convencionais) AS seguros_convencionais,
                    SUM(cobertura_especial_temporaria) AS cobertura_especial_temporaria,
                    SUM(COALESCE(isencao_especial, 0)) AS isencao_especial,
                    SUM(COALESCE(sem_aceitacao_total, 0)) AS sem_aceitacao_total,
                    SUM(COALESCE(sem_aceitacao_comercial, 0)) AS sem_aceitacao_comercial,
                    SUM(COALESCE(sem_aceitacao_residencial, 0)) AS sem_aceitacao_residencial,
                    SUM(COALESCE(formalizados_imobiliaria, 0)) AS formalizados_imobiliaria,
                    SUM(COALESCE(comunicacao_alto_risco, 0)) AS comunicacao_alto_risco,
                    SUM(COALESCE(contratos_ksi_sem_amparo, 0)) AS contratos_ksi_sem_amparo,
                    SUM(COALESCE(contratos_ksi_cobertura_definitiva, 0)) AS contratos_ksi_cobertura_definitiva,
                    SUM(COALESCE(garantia_porto, 0)) AS garantia_porto,
                    SUM(COALESCE(garantia_pottencial, 0)) AS garantia_pottencial,
                    SUM(COALESCE(garantia_too, 0)) AS garantia_too,
                    SUM(COALESCE(garantia_credaluga, 0)) AS garantia_credaluga,
                    SUM(COALESCE(garantia_capitalizacao, 0)) AS garantia_capitalizacao,
                    AVG(variacao_mes_anterior) AS variacao_mes_anterior,
                    SUM(solicitacoes_concluidas) AS solicitacoes_concluidas,
                    SUM(solicitacoes_em_aberto) AS solicitacoes_em_aberto,
                    SUM(solicitacoes_canceladas) AS solicitacoes_canceladas,
                    SUM(COALESCE(valor_mo_custeado, (solicitacoes_concluidas + solicitacoes_em_aberto) * 200)) AS valor_mo_custeado,
                    SUM(COALESCE(valor_fatura_atual, 0)) AS valor_fatura_atual,
                    CASE
                        WHEN SUM(COALESCE(valor_fatura_atual, 0)) > 0
                            THEN ROUND(SUM(COALESCE(valor_fatura_atual, 0) * COALESCE(percentual_repasse, 0)) / SUM(COALESCE(valor_fatura_atual, 0)), 2)
                        ELSE AVG(percentual_repasse)
                    END AS percentual_repasse
                FROM imobiliaria_kpis';

        $stmt = Database::connection()->query($sql);
        $row = $stmt->fetch();

        if ($row === false) {
            return null;
        }

        $imoveis = (int) ($row['imoveis_ativos'] ?? 0);
        $solicitacoesTotal = (int) ($row['solicitacoes_concluidas'] ?? 0)
            + (int) ($row['solicitacoes_em_aberto'] ?? 0)
            + (int) ($row['solicitacoes_canceladas'] ?? 0);

        if ($imoveis === 0 && $solicitacoesTotal === 0) {
            return null;
        }

        return array_merge([
            'imobiliaria_id' => null,
            'imobiliaria_name' => 'Todas as imobiliarias',
            'imoveis_ativos' => $imoveis,
            'apolice_particular' => (int) $row['apolice_particular'],
            'seguro_kss' => (int) $row['seguro_kss'],
            'seguros_convencionais' => (int) $row['seguros_convencionais'],
            'cobertura_especial_temporaria' => (int) $row['cobertura_especial_temporaria'],
            'variacao_mes_anterior' => $row['variacao_mes_anterior'] !== null ? round((float) $row['variacao_mes_anterior'], 2) : null,
            'solicitacoes_ref_month' => date('Y-m'),
            'solicitacoes_concluidas' => (int) $row['solicitacoes_concluidas'],
            'solicitacoes_em_aberto' => (int) $row['solicitacoes_em_aberto'],
            'solicitacoes_canceladas' => (int) $row['solicitacoes_canceladas'],
            'valor_mo_custeado' => isset($row['valor_mo_custeado']) && $row['valor_mo_custeado'] !== null
                ? (float) $row['valor_mo_custeado']
                : null,
        ], $this->mapFaturaFields($row), $this->mapRestricoesFields($row), $this->mapGarantiasFields($row));
    }

    private function mapKpiRow(array $row): array
    {
        $mapped = [
            'id' => isset($row['id']) ? (int) $row['id'] : null,
            'imobiliaria_id' => (int) ($row['imobiliaria_id'] ?? 0),
            'imobiliaria_name' => (string) ($row['imobiliaria_name'] ?? ''),
            'imoveis_ativos' => (int) ($row['imoveis_ativos'] ?? 0),
            'apolice_particular' => (int) ($row['apolice_particular'] ?? 0),
            'seguro_kss' => (int) ($row['seguro_kss'] ?? 0),
            'seguros_convencionais' => (int) ($row['seguros_convencionais'] ?? 0),
            'cobertura_especial_temporaria' => (int) ($row['cobertura_especial_temporaria'] ?? 0),
            'variacao_mes_anterior' => isset($row['variacao_mes_anterior']) && $row['variacao_mes_anterior'] !== null
                ? round((float) $row['variacao_mes_anterior'], 2)
                : null,
            'valor_mo_custeado' => isset($row['valor_mo_custeado']) && $row['valor_mo_custeado'] !== null && $row['valor_mo_custeado'] !== ''
                ? (float) $row['valor_mo_custeado']
                : null,
            'updated_at' => (string) ($row['updated_at'] ?? ''),
        ];

        return array_merge($mapped, $this->mapFaturaFields($row), $this->mapRestricoesFields($row), $this->mapGarantiasFields($row), $this->mapSolicitacoesFields($row));
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, float|null>
     */
    private function mapFaturaFields(array $row): array
    {
        $money = static function (mixed $value): ?float {
            if ($value === null || $value === '') {
                return null;
            }

            return (float) $value;
        };

        return [
            'valor_fatura_atual' => $money($row['valor_fatura_atual'] ?? null),
            'percentual_repasse' => $money($row['percentual_repasse'] ?? null),
        ];
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, int>
     */
    private function mapRestricoesFields(array $row): array
    {
        $defaults = self::defaultRestricoes();

        return [
            'sem_aceitacao_total' => isset($row['sem_aceitacao_total'])
                ? (int) $row['sem_aceitacao_total']
                : $defaults['sem_aceitacao_total'],
            'sem_aceitacao_comercial' => isset($row['sem_aceitacao_comercial'])
                ? (int) $row['sem_aceitacao_comercial']
                : $defaults['sem_aceitacao_comercial'],
            'sem_aceitacao_residencial' => isset($row['sem_aceitacao_residencial'])
                ? (int) $row['sem_aceitacao_residencial']
                : $defaults['sem_aceitacao_residencial'],
            'isencao_especial' => isset($row['isencao_especial'])
                ? (int) $row['isencao_especial']
                : $defaults['isencao_especial'],
            'formalizados_imobiliaria' => isset($row['formalizados_imobiliaria'])
                ? (int) $row['formalizados_imobiliaria']
                : $defaults['formalizados_imobiliaria'],
            'comunicacao_alto_risco' => isset($row['comunicacao_alto_risco'])
                ? (int) $row['comunicacao_alto_risco']
                : $defaults['comunicacao_alto_risco'],
            'contratos_ksi_sem_amparo' => isset($row['contratos_ksi_sem_amparo'])
                ? (int) $row['contratos_ksi_sem_amparo']
                : $defaults['contratos_ksi_sem_amparo'],
            'contratos_ksi_cobertura_definitiva' => isset($row['contratos_ksi_cobertura_definitiva'])
                ? (int) $row['contratos_ksi_cobertura_definitiva']
                : $defaults['contratos_ksi_cobertura_definitiva'],
        ];
    }

    /**
     * @param array<string, mixed> $metrics
     * @return array<string, int>
     */
    private function normalizeRestricoesMetrics(array $metrics): array
    {
        $defaults = self::defaultRestricoes();

        return [
            'sem_aceitacao_total' => max(0, (int) ($metrics['sem_aceitacao_total'] ?? $defaults['sem_aceitacao_total'])),
            'sem_aceitacao_comercial' => max(0, (int) ($metrics['sem_aceitacao_comercial'] ?? $defaults['sem_aceitacao_comercial'])),
            'sem_aceitacao_residencial' => max(0, (int) ($metrics['sem_aceitacao_residencial'] ?? $defaults['sem_aceitacao_residencial'])),
            'isencao_especial' => max(0, (int) ($metrics['isencao_especial'] ?? $defaults['isencao_especial'])),
            'formalizados_imobiliaria' => max(0, (int) ($metrics['formalizados_imobiliaria'] ?? $defaults['formalizados_imobiliaria'])),
            'comunicacao_alto_risco' => max(0, (int) ($metrics['comunicacao_alto_risco'] ?? $defaults['comunicacao_alto_risco'])),
            'contratos_ksi_sem_amparo' => max(0, (int) ($metrics['contratos_ksi_sem_amparo'] ?? $defaults['contratos_ksi_sem_amparo'])),
            'contratos_ksi_cobertura_definitiva' => max(0, (int) ($metrics['contratos_ksi_cobertura_definitiva'] ?? $defaults['contratos_ksi_cobertura_definitiva'])),
        ];
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, int>
     */
    private function mapGarantiasFields(array $row): array
    {
        $defaults = self::defaultGarantias();

        return [
            'garantia_porto' => isset($row['garantia_porto']) ? (int) $row['garantia_porto'] : $defaults['garantia_porto'],
            'garantia_pottencial' => isset($row['garantia_pottencial']) ? (int) $row['garantia_pottencial'] : $defaults['garantia_pottencial'],
            'garantia_too' => isset($row['garantia_too']) ? (int) $row['garantia_too'] : $defaults['garantia_too'],
            'garantia_credaluga' => isset($row['garantia_credaluga']) ? (int) $row['garantia_credaluga'] : $defaults['garantia_credaluga'],
            'garantia_capitalizacao' => isset($row['garantia_capitalizacao']) ? (int) $row['garantia_capitalizacao'] : $defaults['garantia_capitalizacao'],
        ];
    }

    /**
     * @param array<string, mixed> $metrics
     * @return array<string, int>
     */
    private function normalizeGarantiasMetrics(array $metrics): array
    {
        $defaults = self::defaultGarantias();

        return [
            'garantia_porto' => max(0, (int) ($metrics['garantia_porto'] ?? $defaults['garantia_porto'])),
            'garantia_pottencial' => max(0, (int) ($metrics['garantia_pottencial'] ?? $defaults['garantia_pottencial'])),
            'garantia_too' => max(0, (int) ($metrics['garantia_too'] ?? $defaults['garantia_too'])),
            'garantia_credaluga' => max(0, (int) ($metrics['garantia_credaluga'] ?? $defaults['garantia_credaluga'])),
            'garantia_capitalizacao' => max(0, (int) ($metrics['garantia_capitalizacao'] ?? $defaults['garantia_capitalizacao'])),
        ];
    }

    /**
     * @return array<string, int>
     */
    public static function defaultGarantias(): array
    {
        return [
            'garantia_porto' => 0,
            'garantia_pottencial' => 0,
            'garantia_too' => 0,
            'garantia_credaluga' => 0,
            'garantia_capitalizacao' => 0,
        ];
    }

    /**
     * @return array<string, int>
     */
    public static function defaultRestricoes(): array
    {
        return [
            'sem_aceitacao_total' => 50,
            'sem_aceitacao_comercial' => 40,
            'sem_aceitacao_residencial' => 10,
            'isencao_especial' => 0,
            'formalizados_imobiliaria' => 50,
            'comunicacao_alto_risco' => 50,
            'contratos_ksi_sem_amparo' => 0,
            'contratos_ksi_cobertura_definitiva' => 0,
        ];
    }

    private function mapMonthRow(array $row): array
    {
        return array_merge([
            'ref_month' => (string) $row['ref_month'],
            'imoveis_ativos' => (int) ($row['imoveis_ativos'] ?? 0),
        ], $this->mapSolicitacoesFields($row));
    }

    private function mapSolicitacoesFields(array $row): array
    {
        $concluidas = (int) ($row['solicitacoes_concluidas'] ?? 0);
        $emAberto = (int) ($row['solicitacoes_em_aberto'] ?? 0);
        $canceladas = (int) ($row['solicitacoes_canceladas'] ?? 0);

        return [
            'solicitacoes_ref_month' => (string) ($row['solicitacoes_ref_month'] ?? $row['ref_month'] ?? ''),
            'solicitacoes_concluidas' => $concluidas,
            'solicitacoes_em_aberto' => $emAberto,
            'solicitacoes_canceladas' => $canceladas,
            'solicitacoes_total' => $concluidas + $emAberto + $canceladas,
        ];
    }

    private function imobiliariasTable(): string
    {
        return preg_replace('/[^a-zA-Z0-9_]/', '', (string) env('ADMIN_IMOBILIARIAS_TABLE', 'imobiliarias')) ?: 'imobiliarias';
    }

    private function imobiliariasIdColumn(): string
    {
        return preg_replace('/[^a-zA-Z0-9_]/', '', (string) env('ADMIN_IMOBILIARIAS_ID_COLUMN', 'id')) ?: 'id';
    }

    private function imobiliariasNameColumn(): string
    {
        return preg_replace('/[^a-zA-Z0-9_]/', '', (string) env('ADMIN_IMOBILIARIAS_NAME_COLUMN', 'nome_fantasia')) ?: 'nome_fantasia';
    }

    /**
     * Só filtra por tipo quando a coluna existe na tabela de imobiliárias — ela pode
     * ser a própria tabela de usuários (tem tipo) ou um cadastro separado (não tem).
     */
    private function optionalTipoColumn(): ?string
    {
        $column = preg_replace('/[^a-zA-Z0-9_]/', '', (string) env('ADMIN_TIPO_COLUMN', 'tipo'));
        if ($column === '') {
            return null;
        }

        return $this->columnExists($this->imobiliariasTable(), $column) ? $column : null;
    }

    private function columnExists(string $table, string $column): bool
    {
        $sql = 'SELECT 1 FROM information_schema.columns
                WHERE table_schema = DATABASE() AND table_name = :table AND column_name = :column
                LIMIT 1';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([
            ':table' => $table,
            ':column' => $column,
        ]);

        return (bool) $stmt->fetchColumn();
    }

    public function ensureSchema(): void
    {
        static $done = false;
        if ($done) {
            return;
        }

        $definitions = [
            'sem_aceitacao_total' => 'INT UNSIGNED NOT NULL DEFAULT 50',
            'sem_aceitacao_comercial' => 'INT UNSIGNED NOT NULL DEFAULT 40',
            'sem_aceitacao_residencial' => 'INT UNSIGNED NOT NULL DEFAULT 10',
            'isencao_especial' => 'INT UNSIGNED NOT NULL DEFAULT 0',
            'formalizados_imobiliaria' => 'INT UNSIGNED NOT NULL DEFAULT 50',
            'comunicacao_alto_risco' => 'INT UNSIGNED NOT NULL DEFAULT 50',
            'contratos_ksi_sem_amparo' => 'INT UNSIGNED NOT NULL DEFAULT 0',
            'contratos_ksi_cobertura_definitiva' => 'INT UNSIGNED NOT NULL DEFAULT 0',
            'garantia_porto' => 'INT UNSIGNED NOT NULL DEFAULT 0',
            'garantia_pottencial' => 'INT UNSIGNED NOT NULL DEFAULT 0',
            'garantia_too' => 'INT UNSIGNED NOT NULL DEFAULT 0',
            'garantia_credaluga' => 'INT UNSIGNED NOT NULL DEFAULT 0',
            'garantia_capitalizacao' => 'INT UNSIGNED NOT NULL DEFAULT 0',
            'valor_mo_custeado' => 'DECIMAL(12,2) NULL',
            'valor_fatura_atual' => 'DECIMAL(14,2) NULL',
            'percentual_repasse' => 'DECIMAL(5,2) NULL',
        ];

        foreach ($definitions as $column => $definition) {
            if (!$this->columnExists('imobiliaria_kpis', $column)) {
                Database::connection()->exec(
                    "ALTER TABLE imobiliaria_kpis ADD COLUMN `{$column}` {$definition}"
                );
            }
        }

        $done = true;
    }
}
