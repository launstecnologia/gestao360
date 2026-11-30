<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class ComunicacaoModel
{
    public function listPublished(?string $busca = null): array
    {
        $this->ensureSchema();
        $sql = 'SELECT * FROM portal_comunicacoes WHERE publicado = 1';
        $params = [];
        $filtro = $this->buscaSql($busca);
        if ($filtro !== null) {
            $sql .= $filtro['sql'];
            $params = $filtro['params'];
        }
        $sql .= ' ORDER BY destaque DESC, ordem ASC, id DESC';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        return array_map([$this, 'mapRow'], $stmt->fetchAll());
    }

    public function listAll(): array
    {
        $this->ensureSchema();
        $stmt = Database::connection()->query(
            'SELECT * FROM portal_comunicacoes
             ORDER BY destaque DESC, ordem ASC, id DESC'
        );

        return array_map([$this, 'mapRow'], $stmt->fetchAll());
    }

    public function find(int $id): ?array
    {
        $this->ensureSchema();
        $stmt = Database::connection()->prepare(
            'SELECT * FROM portal_comunicacoes WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $this->mapRow($row) : null;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): int
    {
        $this->ensureSchema();
        $now = date('Y-m-d H:i:s');
        $stmt = Database::connection()->prepare(
            'INSERT INTO portal_comunicacoes (
                tipo, titulo, corpo, arquivo_nome, arquivo_path,
                publicado, ordem, destaque, template_key, created_by, created_at, updated_at
             ) VALUES (
                :tipo, :titulo, :corpo, :arquivo_nome, :arquivo_path,
                :publicado, :ordem, :destaque, :template_key, :created_by, :created_at, :updated_at
             )'
        );
        $stmt->execute($this->bindParams($data, $now, $now));

        return (int) Database::connection()->lastInsertId();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(int $id, array $data): void
    {
        $this->ensureSchema();
        $stmt = Database::connection()->prepare(
            'UPDATE portal_comunicacoes SET
                tipo = :tipo,
                titulo = :titulo,
                corpo = :corpo,
                arquivo_nome = :arquivo_nome,
                arquivo_path = :arquivo_path,
                publicado = :publicado,
                ordem = :ordem,
                destaque = :destaque,
                template_key = :template_key,
                updated_at = :updated_at
             WHERE id = :id'
        );
        $params = $this->bindParams($data, null, date('Y-m-d H:i:s'));
        unset($params[':created_by'], $params[':created_at']);
        $params[':id'] = $id;
        $stmt->execute($params);
    }

    public function delete(int $id): void
    {
        $this->ensureSchema();
        $stmt = Database::connection()->prepare('DELETE FROM portal_comunicacoes WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    public function storageDir(): string
    {
        $dir = dirname(__DIR__, 2) . '/storage/comunicacoes';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        return $dir;
    }

    public function absolutePath(string $storedName): string
    {
        return $this->storageDir() . DIRECTORY_SEPARATOR . $storedName;
    }

    public function ensureSchema(): void
    {
        static $done = false;
        if ($done) {
            return;
        }

        $pdo = Database::connection();
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS portal_comunicacoes (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                tipo ENUM('texto', 'pdf') NOT NULL DEFAULT 'texto',
                titulo VARCHAR(255) NOT NULL,
                corpo TEXT NULL,
                arquivo_nome VARCHAR(255) NULL,
                arquivo_path VARCHAR(255) NULL,
                publicado TINYINT(1) NOT NULL DEFAULT 1,
                ordem INT NOT NULL DEFAULT 0,
                destaque TINYINT(1) NOT NULL DEFAULT 0,
                template_key VARCHAR(80) NULL,
                created_by INT UNSIGNED NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                KEY idx_portal_comunicacoes_publicado (publicado, ordem, id),
                UNIQUE KEY uq_portal_comunicacoes_template (template_key)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
        $this->ensureExtraColumns($pdo);
        $done = true;
        $this->seedDefaultComunicados();
    }

    /**
     * @return array{sql: string, params: array<string, string>}|null
     */
    private function buscaSql(?string $busca): ?array
    {
        $q = trim((string) $busca);
        if ($q === '') {
            return null;
        }

        return [
            'sql' => ' AND (titulo LIKE :q OR IFNULL(corpo, \'\') LIKE :q2)',
            'params' => [
                ':q' => '%' . $q . '%',
                ':q2' => '%' . $q . '%',
            ],
        ];
    }

    private function ensureExtraColumns(\PDO $pdo): void
    {
        $stmt = $pdo->prepare(
            'SELECT 1 FROM information_schema.columns
             WHERE table_schema = DATABASE() AND table_name = :table AND column_name = :column
             LIMIT 1'
        );
        foreach (['destaque' => 'TINYINT(1) NOT NULL DEFAULT 0 AFTER ordem', 'template_key' => 'VARCHAR(80) NULL AFTER destaque'] as $column => $ddl) {
            $stmt->execute([':table' => 'portal_comunicacoes', ':column' => $column]);
            if (!$stmt->fetchColumn()) {
                $pdo->exec('ALTER TABLE portal_comunicacoes ADD COLUMN ' . $column . ' ' . $ddl);
            }
        }
    }

    private function seedDefaultComunicados(): void
    {
        foreach ($this->defaultComunicados() as $item) {
            if ($this->findByTemplateKey($item['template_key']) !== null) {
                continue;
            }
            $this->create($item);
        }
    }

    public function findByTemplateKey(string $key): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT * FROM portal_comunicacoes WHERE template_key = :key LIMIT 1'
        );
        $stmt->execute([':key' => $key]);
        $row = $stmt->fetch();

        return $row !== false ? $this->mapRow($row) : null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function defaultComunicados(): array
    {
        return [
            [
                'tipo' => 'texto',
                'template_key' => 'tabela-precificacao',
                'destaque' => 1,
                'publicado' => true,
                'ordem' => 10,
                'titulo' => 'Tabela de precificação do Seguro Incêndio',
                'corpo' => 'Modelo para o inquilino da Imobiliária KSS, com a tabela de coberturas e a forma de cobrança do Seguro Incêndio em destaque.',
            ],
            [
                'tipo' => 'texto',
                'template_key' => 'seguro-incendio',
                'destaque' => 0,
                'publicado' => true,
                'ordem' => 20,
                'titulo' => 'Seguro Incêndio: o que está coberto no seu contrato',
                'corpo' => 'Carta da Imobiliária KSS explicando ao inquilino o Seguro Incêndio, as coberturas e o papel da KSS.',
            ],
            [
                'tipo' => 'texto',
                'template_key' => 'assistencia-360',
                'destaque' => 0,
                'publicado' => true,
                'ordem' => 30,
                'titulo' => 'Assistência 360: como pedir manutenção do imóvel',
                'corpo' => 'Orientações da Imobiliária KSS para o inquilino acionar manutenções pelo Assist 360.',
            ],
            [
                'tipo' => 'texto',
                'template_key' => 'sinistro-inquilino',
                'destaque' => 0,
                'publicado' => true,
                'ordem' => 40,
                'titulo' => 'Se acontecer um sinistro: passo a passo para o inquilino',
                'corpo' => 'Comunicado da Imobiliária KSS com o que o inquilino deve fazer em caso de sinistro.',
            ],
        ];
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function mapRow(array $row): array
    {
        return [
            'id' => (int) $row['id'],
            'tipo' => (string) ($row['tipo'] ?? 'texto'),
            'titulo' => (string) ($row['titulo'] ?? ''),
            'corpo' => $row['corpo'] !== null ? (string) $row['corpo'] : null,
            'arquivo_nome' => $row['arquivo_nome'] !== null ? (string) $row['arquivo_nome'] : null,
            'arquivo_path' => $row['arquivo_path'] !== null ? (string) $row['arquivo_path'] : null,
            'publicado' => (int) ($row['publicado'] ?? 0) === 1,
            'ordem' => (int) ($row['ordem'] ?? 0),
            'destaque' => (int) ($row['destaque'] ?? 0) === 1,
            'template_key' => !empty($row['template_key']) ? (string) $row['template_key'] : null,
            'created_by' => isset($row['created_by']) && $row['created_by'] !== null ? (int) $row['created_by'] : null,
            'created_at' => (string) ($row['created_at'] ?? ''),
            'updated_at' => (string) ($row['updated_at'] ?? ''),
        ];
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function bindParams(array $data, ?string $createdAt, string $updatedAt): array
    {
        $params = [
            ':tipo' => in_array($data['tipo'] ?? '', ['texto', 'pdf'], true) ? $data['tipo'] : 'texto',
            ':titulo' => (string) ($data['titulo'] ?? ''),
            ':corpo' => $data['corpo'] ?? null,
            ':arquivo_nome' => $data['arquivo_nome'] ?? null,
            ':arquivo_path' => $data['arquivo_path'] ?? null,
            ':publicado' => !empty($data['publicado']) ? 1 : 0,
            ':ordem' => (int) ($data['ordem'] ?? 0),
            ':destaque' => !empty($data['destaque']) ? 1 : 0,
            ':template_key' => ($data['template_key'] ?? null) !== null && $data['template_key'] !== ''
                ? (string) $data['template_key']
                : null,
            ':updated_at' => $updatedAt,
        ];

        if ($createdAt !== null) {
            $params[':created_by'] = $data['created_by'] ?? null;
            $params[':created_at'] = $createdAt;
        }

        return $params;
    }
}
