<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class GarantiaConsultorModel
{
    /**
     * Período padrão da área de consultores: dia 1 do mês até hoje.
     *
     * @return array{data_de:string,data_ate:string}
     */
    public static function periodoMesAtual(?string $hoje = null): array
    {
        $hoje = $hoje ?? date('Y-m-d');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $hoje)) {
            $hoje = date('Y-m-d');
        }

        return [
            'data_de' => substr($hoje, 0, 8) . '01',
            'data_ate' => $hoje,
        ];
    }

    /**
     * @param array{imobiliaria_id?:int|null,consultor?:string,data_de?:string,data_ate?:string} $filters
     * @return array<int, array<string, mixed>>
     */
    public function list(array $filters = []): array
    {
        $this->ensureSchema();
        $sql = 'SELECT * FROM imobiliaria_kpi_consultores WHERE 1=1';
        $params = [];
        if (!empty($filters['imobiliaria_id'])) {
            $sql .= ' AND imobiliaria_id = :imobiliaria_id';
            $params[':imobiliaria_id'] = (int) $filters['imobiliaria_id'];
        }
        if (!empty($filters['consultor'])) {
            $sql .= ' AND consultor = :consultor';
            $params[':consultor'] = (string) $filters['consultor'];
        }
        if (!empty($filters['data_de'])) {
            $sql .= ' AND ref_date >= :data_de';
            $params[':data_de'] = (string) $filters['data_de'];
        }
        if (!empty($filters['data_ate'])) {
            $sql .= ' AND ref_date <= :data_ate';
            $params[':data_ate'] = (string) $filters['data_ate'];
        }
        $sql .= ' ORDER BY ref_date DESC, consultor ASC';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        return array_map([$this, 'mapRow'], $stmt->fetchAll());
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     * @return array<string, mixed>
     */
    public function summarize(array $rows): array
    {
        $totais = [
            'cotacoes' => 0,
            'cotacoes_individuais' => 0,
            'pre_aprovados' => 0,
            'recusados' => 0,
            'apolices_emitidas' => 0,
            'titulos_capitalizacao' => 0,
            'valor_cotacoes' => 0.0,
            'valor_cotacoes_individuais' => 0.0,
            'valor_pre_aprovados' => 0.0,
            'valor_recusados' => 0.0,
            'valor_apolices' => 0.0,
            'valor_titulos' => 0.0,
        ];
        foreach ($rows as $row) {
            foreach ($totais as $key => $_) {
                $totais[$key] += (float) ($row[$key] ?? 0);
            }
        }

        $cotacoes = max(0, (int) $totais['cotacoes']);
        $valorCotacoes = max(0.0, (float) $totais['valor_cotacoes']);
        $pct = static function (int|float $parte, int|float $base): float {
            return $base > 0 ? round(((float) $parte / (float) $base) * 100, 1) : 0.0;
        };
        $fecha = static function (float $principal, float $complemento, bool $somaFecha): float {
            if (!$somaFecha) {
                return $complemento;
            }

            return round(100 - $principal, 1);
        };

        $pre = (int) $totais['pre_aprovados'];
        $rec = (int) $totais['recusados'];
        $qtdFecha = $cotacoes > 0 && ($pre + $rec) === $cotacoes;
        $pctPre = $pct($pre, $cotacoes);
        $valorPre = (float) $totais['valor_pre_aprovados'];
        $valorRec = (float) $totais['valor_recusados'];
        $valorFecha = $valorCotacoes > 0 && abs(($valorPre + $valorRec) - $valorCotacoes) < 0.02;
        $pctValorPre = $pct($valorPre, $valorCotacoes);

        return [
            'totais' => $totais,
            'percentuais' => [
                'cotacoes' => $cotacoes > 0 ? 100.0 : 0.0,
                'cotacoes_individuais' => $pct((int) $totais['cotacoes_individuais'], $cotacoes),
                'pre_aprovados' => $pctPre,
                'recusados' => $fecha($pctPre, $pct($rec, $cotacoes), $qtdFecha),
                'apolices_emitidas' => $pct((int) $totais['apolices_emitidas'], $cotacoes),
                'titulos_capitalizacao' => $pct((int) $totais['titulos_capitalizacao'], $cotacoes),
                'conversao' => $pct((int) $totais['apolices_emitidas'], $pre),
            ],
            'percentuais_valor' => [
                'cotacoes' => $valorCotacoes > 0 ? 100.0 : 0.0,
                'cotacoes_individuais' => $pct((float) $totais['valor_cotacoes_individuais'], $valorCotacoes),
                'pre_aprovados' => $pctValorPre,
                'recusados' => $fecha($pctValorPre, $pct($valorRec, $valorCotacoes), $valorFecha),
                'apolices_emitidas' => $pct((float) $totais['valor_apolices'], $valorPre),
                'titulos_capitalizacao' => $pct((float) $totais['valor_titulos'], $valorCotacoes),
            ],
        ];
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     * @return array<int, array<string, mixed>>
     */
    public function ranking(array $rows): array
    {
        $byConsultor = [];
        foreach ($rows as $row) {
            $nome = trim((string) ($row['consultor'] ?? '')) ?: 'Sem consultor';
            if (!isset($byConsultor[$nome])) {
                $byConsultor[$nome] = [
                    'consultor' => $nome,
                    'cotacoes' => 0,
                    'cotacoes_individuais' => 0,
                    'pre_aprovados' => 0,
                    'apolices_emitidas' => 0,
                ];
            }
            $byConsultor[$nome]['pre_aprovados'] += (int) ($row['pre_aprovados'] ?? 0);
            $byConsultor[$nome]['apolices_emitidas'] += (int) ($row['apolices_emitidas'] ?? 0);
            $byConsultor[$nome]['cotacoes'] += (int) ($row['cotacoes'] ?? 0);
            $byConsultor[$nome]['cotacoes_individuais'] += (int) ($row['cotacoes_individuais'] ?? $row['cotacoes'] ?? 0);
        }

        $ranking = [];
        foreach ($byConsultor as $item) {
            $base = (int) $item['pre_aprovados'];
            $item['conversao'] = $base > 0
                ? round(((int) $item['apolices_emitidas'] / $base) * 100, 1)
                : 0.0;
            $ranking[] = $item;
        }

        usort($ranking, static function (array $a, array $b): int {
            return $b['conversao'] <=> $a['conversao']
                ?: $b['apolices_emitidas'] <=> $a['apolices_emitidas'];
        });

        return $ranking;
    }

    /**
     * Soma quantidade e valor dos títulos CAP por imobiliária.
     *
     * @param array<int, array<string, mixed>> $rows
     * @param array<int, string> $nomes
     * @return array<int, array{nome:string,qtd:int,valor:float}>
     */
    public function titulosPorImobiliaria(array $rows, array $nomes): array
    {
        $porImobiliaria = [];
        foreach ($rows as $row) {
            $id = (int) ($row['imobiliaria_id'] ?? 0);
            if (!isset($porImobiliaria[$id])) {
                $nome = trim((string) ($nomes[$id] ?? ''));
                if ($nome === '') {
                    $nome = $id > 0 ? 'Imobiliária #' . $id : 'Sem imobiliária';
                }
                $porImobiliaria[$id] = [
                    'nome' => $nome,
                    'qtd' => 0,
                    'valor' => 0.0,
                ];
            }
            $porImobiliaria[$id]['qtd'] += (int) ($row['titulos_capitalizacao'] ?? 0);
            $porImobiliaria[$id]['valor'] += (float) ($row['valor_titulos'] ?? 0);
        }

        $lista = array_values($porImobiliaria);
        usort($lista, static function (array $a, array $b): int {
            return $b['valor'] <=> $a['valor'] ?: $b['qtd'] <=> $a['qtd'];
        });

        return $lista;
    }

    /**
     * @return array<int, string>
     */
    public function listConsultores(?int $imobiliariaId): array
    {
        $this->ensureSchema();
        $sql = 'SELECT DISTINCT consultor FROM imobiliaria_kpi_consultores WHERE consultor <> \'\'';
        $params = [];
        if ($imobiliariaId !== null && $imobiliariaId > 0) {
            $sql .= ' AND imobiliaria_id = :imobiliaria_id';
            $params[':imobiliaria_id'] = $imobiliariaId;
        }
        $sql .= ' ORDER BY consultor ASC';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        return array_map(static fn (array $row): string => (string) $row['consultor'], $stmt->fetchAll());
    }

    public function find(int $id): ?array
    {
        $this->ensureSchema();
        $stmt = Database::connection()->prepare('SELECT * FROM imobiliaria_kpi_consultores WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $this->mapRow($row) : null;
    }

    public function findByKey(int $imobiliariaId, string $consultor, string $refDate): ?array
    {
        $this->ensureSchema();
        $stmt = Database::connection()->prepare(
            'SELECT * FROM imobiliaria_kpi_consultores
             WHERE imobiliaria_id = :imobiliaria_id AND consultor = :consultor AND ref_date = :ref_date
             LIMIT 1'
        );
        $stmt->execute([
            ':imobiliaria_id' => $imobiliariaId,
            ':consultor' => $consultor,
            ':ref_date' => $refDate,
        ]);
        $row = $stmt->fetch();

        return $row !== false ? $this->mapRow($row) : null;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function save(?int $id, array $data): int
    {
        $this->ensureSchema();
        $now = date('Y-m-d H:i:s');
        $params = [
            ':imobiliaria_id' => (int) ($data['imobiliaria_id'] ?? 0),
            ':consultor' => trim((string) ($data['consultor'] ?? '')),
            ':ref_date' => (string) ($data['ref_date'] ?? date('Y-m-d')),
            ':cotacoes' => (int) ($data['cotacoes'] ?? 0),
            ':cotacoes_individuais' => (int) ($data['cotacoes_individuais'] ?? $data['cotacoes'] ?? 0),
            ':pre_aprovados' => (int) ($data['pre_aprovados'] ?? 0),
            ':recusados' => (int) ($data['recusados'] ?? 0),
            ':apolices_emitidas' => (int) ($data['apolices_emitidas'] ?? 0),
            ':titulos_capitalizacao' => (int) ($data['titulos_capitalizacao'] ?? 0),
            ':valor_cotacoes' => (float) ($data['valor_cotacoes'] ?? 0),
            ':valor_cotacoes_individuais' => (float) ($data['valor_cotacoes_individuais'] ?? $data['valor_cotacoes'] ?? 0),
            ':valor_pre_aprovados' => (float) ($data['valor_pre_aprovados'] ?? 0),
            ':valor_recusados' => (float) ($data['valor_recusados'] ?? 0),
            ':valor_apolices' => (float) ($data['valor_apolices'] ?? 0),
            ':valor_titulos' => (float) ($data['valor_titulos'] ?? 0),
            ':updated_at' => $now,
        ];

        if ($id !== null && $id > 0) {
            $params[':id'] = $id;
            Database::connection()->prepare(
                'UPDATE imobiliaria_kpi_consultores SET
                    imobiliaria_id=:imobiliaria_id, consultor=:consultor, ref_date=:ref_date,
                    cotacoes=:cotacoes, cotacoes_individuais=:cotacoes_individuais, pre_aprovados=:pre_aprovados, recusados=:recusados,
                    apolices_emitidas=:apolices_emitidas, titulos_capitalizacao=:titulos_capitalizacao,
                    valor_cotacoes=:valor_cotacoes, valor_cotacoes_individuais=:valor_cotacoes_individuais, valor_pre_aprovados=:valor_pre_aprovados,
                    valor_recusados=:valor_recusados, valor_apolices=:valor_apolices, valor_titulos=:valor_titulos,
                    updated_at=:updated_at
                 WHERE id=:id'
            )->execute($params);

            return $id;
        }

        $params[':created_at'] = $now;
        Database::connection()->prepare(
            'INSERT INTO imobiliaria_kpi_consultores (
                imobiliaria_id, consultor, ref_date, cotacoes, cotacoes_individuais, pre_aprovados, recusados,
                apolices_emitidas, titulos_capitalizacao, valor_cotacoes, valor_cotacoes_individuais, valor_pre_aprovados,
                valor_recusados, valor_apolices, valor_titulos, created_at, updated_at
             ) VALUES (
                :imobiliaria_id, :consultor, :ref_date, :cotacoes, :cotacoes_individuais, :pre_aprovados, :recusados,
                :apolices_emitidas, :titulos_capitalizacao, :valor_cotacoes, :valor_cotacoes_individuais, :valor_pre_aprovados,
                :valor_recusados, :valor_apolices, :valor_titulos, :created_at, :updated_at
             )'
        )->execute($params);

        return (int) Database::connection()->lastInsertId();
    }

    public function delete(int $id): void
    {
        $this->ensureSchema();
        Database::connection()->prepare('DELETE FROM imobiliaria_kpi_consultores WHERE id = :id')->execute([':id' => $id]);
    }

    public function ensureSchema(): void
    {
        static $done = false;
        if ($done) {
            return;
        }

        $pdo = Database::connection();
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS imobiliaria_kpi_consultores (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                imobiliaria_id INT UNSIGNED NOT NULL,
                consultor VARCHAR(120) NOT NULL,
                ref_date DATE NOT NULL,
                cotacoes INT UNSIGNED NOT NULL DEFAULT 0,
                cotacoes_individuais INT UNSIGNED NOT NULL DEFAULT 0,
                pre_aprovados INT UNSIGNED NOT NULL DEFAULT 0,
                recusados INT UNSIGNED NOT NULL DEFAULT 0,
                apolices_emitidas INT UNSIGNED NOT NULL DEFAULT 0,
                titulos_capitalizacao INT UNSIGNED NOT NULL DEFAULT 0,
                valor_cotacoes DECIMAL(14,2) NOT NULL DEFAULT 0,
                valor_cotacoes_individuais DECIMAL(14,2) NOT NULL DEFAULT 0,
                valor_pre_aprovados DECIMAL(14,2) NOT NULL DEFAULT 0,
                valor_recusados DECIMAL(14,2) NOT NULL DEFAULT 0,
                valor_apolices DECIMAL(14,2) NOT NULL DEFAULT 0,
                valor_titulos DECIMAL(14,2) NOT NULL DEFAULT 0,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                KEY idx_kpi_consultores_imob (imobiliaria_id, consultor, ref_date)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
        $this->ensureCotacoesIndividuais($pdo);

        $done = true;

        $count = (int) $pdo->query('SELECT COUNT(*) FROM imobiliaria_kpi_consultores')->fetchColumn();
        if ($count === 0) {
            $this->save(null, [
                'imobiliaria_id' => 1,
                'consultor' => 'Marina Alves',
                'ref_date' => '2026-09-15',
                'cotacoes' => 18,
                'pre_aprovados' => 10,
                'recusados' => 8,
                'apolices_emitidas' => 4,
                'titulos_capitalizacao' => 2,
                'valor_cotacoes' => 54000,
                'valor_pre_aprovados' => 30000,
                'valor_recusados' => 24000,
                'valor_apolices' => 12000,
                'valor_titulos' => 6000,
            ]);
            $this->save(null, [
                'imobiliaria_id' => 1,
                'consultor' => 'Paulo Mendes',
                'ref_date' => '2026-09-15',
                'cotacoes' => 12,
                'pre_aprovados' => 8,
                'recusados' => 4,
                'apolices_emitidas' => 2,
                'titulos_capitalizacao' => 1,
                'valor_cotacoes' => 36000,
                'valor_pre_aprovados' => 24000,
                'valor_recusados' => 12000,
                'valor_apolices' => 6000,
                'valor_titulos' => 3000,
            ]);
            $this->save(null, [
                'imobiliaria_id' => 1,
                'consultor' => 'Juliana Costa',
                'ref_date' => '2026-09-15',
                'cotacoes' => 9,
                'pre_aprovados' => 6,
                'recusados' => 3,
                'apolices_emitidas' => 3,
                'titulos_capitalizacao' => 1,
                'valor_cotacoes' => 27000,
                'valor_pre_aprovados' => 18000,
                'valor_recusados' => 9000,
                'valor_apolices' => 9000,
                'valor_titulos' => 3000,
            ]);
        }
    }

    private function ensureCotacoesIndividuais(\PDO $pdo): void
    {
        $temQtd = $this->columnExists('imobiliaria_kpi_consultores', 'cotacoes_individuais');
        if (!$temQtd) {
            $pdo->exec(
                'ALTER TABLE imobiliaria_kpi_consultores
                 ADD COLUMN cotacoes_individuais INT UNSIGNED NOT NULL DEFAULT 0 AFTER cotacoes'
            );
            $pdo->exec('UPDATE imobiliaria_kpi_consultores SET cotacoes_individuais = cotacoes');
        }
        if (!$this->columnExists('imobiliaria_kpi_consultores', 'valor_cotacoes_individuais')) {
            $pdo->exec(
                'ALTER TABLE imobiliaria_kpi_consultores
                 ADD COLUMN valor_cotacoes_individuais DECIMAL(14,2) NOT NULL DEFAULT 0 AFTER valor_cotacoes'
            );
            $pdo->exec('UPDATE imobiliaria_kpi_consultores SET valor_cotacoes_individuais = valor_cotacoes');
        }
    }

    private function columnExists(string $table, string $column): bool
    {
        $stmt = Database::connection()->prepare(
            'SELECT 1 FROM information_schema.columns
             WHERE table_schema = DATABASE() AND table_name = :table AND column_name = :column
             LIMIT 1'
        );
        $stmt->execute([':table' => $table, ':column' => $column]);

        return (bool) $stmt->fetchColumn();
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function mapRow(array $row): array
    {
        return [
            'id' => (int) $row['id'],
            'imobiliaria_id' => (int) $row['imobiliaria_id'],
            'consultor' => (string) $row['consultor'],
            'ref_date' => (string) $row['ref_date'],
            'cotacoes' => (int) $row['cotacoes'],
            'cotacoes_individuais' => (int) ($row['cotacoes_individuais'] ?? $row['cotacoes']),
            'pre_aprovados' => (int) $row['pre_aprovados'],
            'recusados' => (int) $row['recusados'],
            'apolices_emitidas' => (int) $row['apolices_emitidas'],
            'titulos_capitalizacao' => (int) $row['titulos_capitalizacao'],
            'valor_cotacoes' => (float) $row['valor_cotacoes'],
            'valor_cotacoes_individuais' => (float) ($row['valor_cotacoes_individuais'] ?? $row['valor_cotacoes']),
            'valor_pre_aprovados' => (float) $row['valor_pre_aprovados'],
            'valor_recusados' => (float) $row['valor_recusados'],
            'valor_apolices' => (float) $row['valor_apolices'],
            'valor_titulos' => (float) $row['valor_titulos'],
        ];
    }
}
