<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class PlanilhaImportacaoModel
{
    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): int
    {
        $this->ensureSchema();
        Database::connection()->prepare(
            'INSERT INTO portal_planilha_importacoes (
                arquivo, bi_qtd, garantias_qtd, contratos_qtd, sinistros_qtd, itens, avisos, created_at
             ) VALUES (
                :arquivo, :bi_qtd, :garantias_qtd, :contratos_qtd, :sinistros_qtd, :itens, :avisos, :created_at
             )'
        )->execute([
            ':arquivo' => (string) ($data['arquivo'] ?? 'planilha.xlsx'),
            ':bi_qtd' => (int) ($data['bi_qtd'] ?? 0),
            ':garantias_qtd' => (int) ($data['garantias_qtd'] ?? 0),
            ':contratos_qtd' => (int) ($data['contratos_qtd'] ?? 0),
            ':sinistros_qtd' => (int) ($data['sinistros_qtd'] ?? 0),
            ':itens' => json_encode($data['itens'] ?? [], JSON_UNESCAPED_UNICODE) ?: '[]',
            ':avisos' => json_encode($data['avisos'] ?? [], JSON_UNESCAPED_UNICODE) ?: '[]',
            ':created_at' => date('Y-m-d H:i:s'),
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function list(int $limit = 30): array
    {
        $this->ensureSchema();
        $stmt = Database::connection()->prepare(
            'SELECT * FROM portal_planilha_importacoes ORDER BY id DESC LIMIT ' . max(1, $limit)
        );
        $stmt->execute();

        return array_map([$this, 'mapRow'], $stmt->fetchAll());
    }

    public function find(int $id): ?array
    {
        $this->ensureSchema();
        $stmt = Database::connection()->prepare(
            'SELECT * FROM portal_planilha_importacoes WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $this->mapRow($row) : null;
    }

    public function markReverted(int $id): void
    {
        $this->ensureSchema();
        Database::connection()->prepare(
            'UPDATE portal_planilha_importacoes SET reverted_at = :reverted_at WHERE id = :id AND reverted_at IS NULL'
        )->execute([
            ':id' => $id,
            ':reverted_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function ensureSchema(): void
    {
        static $done = false;
        if ($done) {
            return;
        }

        Database::connection()->exec(
            "CREATE TABLE IF NOT EXISTS portal_planilha_importacoes (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                arquivo VARCHAR(255) NOT NULL,
                bi_qtd INT UNSIGNED NOT NULL DEFAULT 0,
                garantias_qtd INT UNSIGNED NOT NULL DEFAULT 0,
                contratos_qtd INT UNSIGNED NOT NULL DEFAULT 0,
                sinistros_qtd INT UNSIGNED NOT NULL DEFAULT 0,
                itens LONGTEXT NOT NULL,
                avisos TEXT NULL,
                created_at DATETIME NOT NULL,
                reverted_at DATETIME NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
        $stmt = Database::connection()->prepare(
            'SELECT 1 FROM information_schema.columns
             WHERE table_schema = DATABASE() AND table_name = :table AND column_name = :column
             LIMIT 1'
        );
        $stmt->execute([
            ':table' => 'portal_planilha_importacoes',
            ':column' => 'sinistros_qtd',
        ]);
        if (!$stmt->fetchColumn()) {
            Database::connection()->exec(
                'ALTER TABLE portal_planilha_importacoes ADD COLUMN sinistros_qtd INT UNSIGNED NOT NULL DEFAULT 0 AFTER contratos_qtd'
            );
        }
        $done = true;
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function mapRow(array $row): array
    {
        $itens = json_decode((string) ($row['itens'] ?? '[]'), true);
        $avisos = json_decode((string) ($row['avisos'] ?? '[]'), true);

        return [
            'id' => (int) $row['id'],
            'arquivo' => (string) $row['arquivo'],
            'bi_qtd' => (int) $row['bi_qtd'],
            'garantias_qtd' => (int) $row['garantias_qtd'],
            'contratos_qtd' => (int) $row['contratos_qtd'],
            'sinistros_qtd' => (int) ($row['sinistros_qtd'] ?? 0),
            'itens' => is_array($itens) ? $itens : [],
            'avisos' => is_array($avisos) ? $avisos : [],
            'created_at' => (string) $row['created_at'],
            'reverted_at' => $row['reverted_at'] !== null ? (string) $row['reverted_at'] : null,
        ];
    }
}
