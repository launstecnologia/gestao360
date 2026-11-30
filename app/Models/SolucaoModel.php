<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class SolucaoModel
{
    /** @return array<int, string> */
    public static function categoriasSugeridas(): array
    {
        return ['Seguro', 'Assistência', 'Capitalização', 'Garantia', 'Benefício', 'Outro'];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function listPublished(?int $imobiliariaId = null, ?string $categoria = null): array
    {
        $this->ensureSchema();
        $sql = 'SELECT * FROM portal_solucoes WHERE publicado = 1';
        $params = [];
        if ($imobiliariaId !== null && $imobiliariaId > 0) {
            $sql .= ' AND (imobiliaria_id IS NULL OR imobiliaria_id = :imobiliaria_id)';
            $params[':imobiliaria_id'] = $imobiliariaId;
        }
        if ($categoria !== null && $categoria !== '') {
            if (mb_strtolower($categoria) === 'outro') {
                $sql .= ' AND (categoria IS NULL OR categoria = \'\' OR categoria = :categoria)';
            } else {
                $sql .= ' AND categoria = :categoria';
            }
            $params[':categoria'] = $categoria;
        }
        $sql .= ' ORDER BY ordem ASC, categoria ASC, id DESC';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        return array_map([$this, 'mapRow'], $stmt->fetchAll());
    }

    /**
     * @return array<int, string>
     */
    public function listCategorias(?int $imobiliariaId = null): array
    {
        $this->ensureSchema();
        $sql = 'SELECT DISTINCT categoria FROM portal_solucoes WHERE publicado = 1 AND categoria IS NOT NULL AND categoria <> \'\'';
        $params = [];
        if ($imobiliariaId !== null && $imobiliariaId > 0) {
            $sql .= ' AND (imobiliaria_id IS NULL OR imobiliaria_id = :imobiliaria_id)';
            $params[':imobiliaria_id'] = $imobiliariaId;
        }
        $sql .= ' ORDER BY categoria ASC';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        return array_values(array_filter(array_map(
            static fn (array $row): string => trim((string) ($row['categoria'] ?? '')),
            $stmt->fetchAll()
        )));
    }

    public function listAll(): array
    {
        $this->ensureSchema();
        $stmt = Database::connection()->query('SELECT * FROM portal_solucoes ORDER BY ordem ASC, id DESC');

        return array_map([$this, 'mapRow'], $stmt->fetchAll());
    }

    public function find(int $id): ?array
    {
        $this->ensureSchema();
        $stmt = Database::connection()->prepare('SELECT * FROM portal_solucoes WHERE id = :id LIMIT 1');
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
        Database::connection()->prepare(
            'INSERT INTO portal_solucoes (
                imobiliaria_id, titulo, subtitulo, descricao, categoria, icone, link_url, texto_botao,
                arquivo_nome, arquivo_path, imagens, publicado, ordem, created_at, updated_at
             ) VALUES (
                :imobiliaria_id, :titulo, :subtitulo, :descricao, :categoria, :icone, :link_url, :texto_botao,
                :arquivo_nome, :arquivo_path, :imagens, :publicado, :ordem, :created_at, :updated_at
             )'
        )->execute($this->bind($data, $now, $now));

        return (int) Database::connection()->lastInsertId();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(int $id, array $data): void
    {
        $this->ensureSchema();
        $params = $this->bind($data, null, date('Y-m-d H:i:s'));
        unset($params[':created_at']);
        $params[':id'] = $id;
        Database::connection()->prepare(
            'UPDATE portal_solucoes SET
                imobiliaria_id=:imobiliaria_id, titulo=:titulo, subtitulo=:subtitulo, descricao=:descricao,
                categoria=:categoria, icone=:icone, link_url=:link_url, texto_botao=:texto_botao,
                arquivo_nome=:arquivo_nome, arquivo_path=:arquivo_path, imagens=:imagens,
                publicado=:publicado, ordem=:ordem, updated_at=:updated_at
             WHERE id=:id'
        )->execute($params);
    }

    public function delete(int $id): void
    {
        $this->ensureSchema();
        Database::connection()->prepare('DELETE FROM portal_solucoes WHERE id = :id')->execute([':id' => $id]);
    }

    public function storageDir(): string
    {
        $dir = dirname(__DIR__, 2) . '/storage/solucoes';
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

        Database::connection()->exec(
            "CREATE TABLE IF NOT EXISTS portal_solucoes (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                imobiliaria_id INT UNSIGNED NULL,
                titulo VARCHAR(180) NOT NULL,
                descricao TEXT NULL,
                arquivo_nome VARCHAR(255) NULL,
                arquivo_path VARCHAR(255) NULL,
                publicado TINYINT(1) NOT NULL DEFAULT 1,
                ordem INT NOT NULL DEFAULT 0,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                KEY idx_portal_solucoes_pub (publicado, ordem, id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
        $this->ensureExtraColumns();

        $done = true;

        $count = (int) Database::connection()->query('SELECT COUNT(*) FROM portal_solucoes')->fetchColumn();
        if ($count === 0) {
            $this->create([
                'imobiliaria_id' => null,
                'titulo' => 'Seguro residencial complementar',
                'descricao' => 'Cobertura extra para conteúdo, vidros e responsabilidade civil, oferecida à carteira da imobiliária.',
                'categoria' => 'Seguro',
                'icone' => 'fa-house-chimney',
                'publicado' => 1,
                'ordem' => 1,
            ]);
            $this->create([
                'imobiliaria_id' => null,
                'titulo' => 'Assistência pet e chaveiro',
                'descricao' => 'Pacote de benefícios para inquilinos, com acionamento direto pelo Assist 360.',
                'categoria' => 'Assistência',
                'icone' => 'fa-screwdriver-wrench',
                'publicado' => 1,
                'ordem' => 2,
            ]);
            $this->create([
                'imobiliaria_id' => null,
                'titulo' => 'Título de capitalização',
                'descricao' => 'Alternativa de garantia locatícia com título CAP, para oferecer ao locatário na hora da contratação.',
                'categoria' => 'Capitalização',
                'icone' => 'fa-stamp',
                'publicado' => 1,
                'ordem' => 3,
            ]);
        }
    }

    private function ensureExtraColumns(): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT 1 FROM information_schema.columns
             WHERE table_schema = DATABASE() AND table_name = :table AND column_name = :column
             LIMIT 1'
        );
        foreach ([
            'categoria' => 'VARCHAR(80) NULL AFTER descricao',
            'icone' => 'VARCHAR(60) NULL AFTER categoria',
            'link_url' => 'VARCHAR(255) NULL AFTER icone',
            'subtitulo' => 'VARCHAR(180) NULL AFTER titulo',
            'texto_botao' => 'VARCHAR(80) NULL AFTER link_url',
            'imagens' => 'TEXT NULL AFTER arquivo_path',
        ] as $column => $ddl) {
            $stmt->execute([':table' => 'portal_solucoes', ':column' => $column]);
            if (!$stmt->fetchColumn()) {
                $pdo->exec('ALTER TABLE portal_solucoes ADD COLUMN ' . $column . ' ' . $ddl);
            }
        }
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function mapRow(array $row): array
    {
        return [
            'id' => (int) $row['id'],
            'imobiliaria_id' => isset($row['imobiliaria_id']) && $row['imobiliaria_id'] !== null ? (int) $row['imobiliaria_id'] : null,
            'titulo' => (string) $row['titulo'],
            'subtitulo' => trim((string) ($row['subtitulo'] ?? '')) ?: null,
            'descricao' => $row['descricao'],
            'categoria' => trim((string) ($row['categoria'] ?? '')) ?: 'Outro',
            'icone' => $this->normalizeIcon((string) ($row['icone'] ?? '')),
            'link_url' => $this->normalizeUrl($row['link_url'] ?? null),
            'texto_botao' => trim((string) ($row['texto_botao'] ?? '')) ?: null,
            'imagens' => $this->decodeImagens($row['imagens'] ?? null),
            'arquivo_nome' => $row['arquivo_nome'],
            'arquivo_path' => $row['arquivo_path'],
            'publicado' => (int) ($row['publicado'] ?? 0) === 1,
            'ordem' => (int) ($row['ordem'] ?? 0),
            'updated_at' => (string) ($row['updated_at'] ?? ''),
        ];
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function bind(array $data, ?string $createdAt, string $updatedAt): array
    {
        $params = [
            ':imobiliaria_id' => !empty($data['imobiliaria_id']) ? (int) $data['imobiliaria_id'] : null,
            ':titulo' => (string) ($data['titulo'] ?? ''),
            ':subtitulo' => trim((string) ($data['subtitulo'] ?? '')) ?: null,
            ':descricao' => $data['descricao'] ?? null,
            ':categoria' => trim((string) ($data['categoria'] ?? '')) ?: 'Outro',
            ':icone' => $this->normalizeIcon((string) ($data['icone'] ?? '')),
            ':link_url' => $this->normalizeUrl($data['link_url'] ?? null),
            ':texto_botao' => trim((string) ($data['texto_botao'] ?? '')) ?: null,
            ':arquivo_nome' => $data['arquivo_nome'] ?? null,
            ':arquivo_path' => $data['arquivo_path'] ?? null,
            ':imagens' => $this->encodeImagens($data['imagens'] ?? []),
            ':publicado' => !empty($data['publicado']) ? 1 : 0,
            ':ordem' => (int) ($data['ordem'] ?? 0),
            ':updated_at' => $updatedAt,
        ];
        if ($createdAt !== null) {
            $params[':created_at'] = $createdAt;
        }

        return $params;
    }

    private function normalizeIcon(string $icon): string
    {
        $icon = strtolower(trim($icon));
        if (preg_match('/^fa-[a-z0-9-]+$/', $icon) === 1) {
            return $icon;
        }

        return 'fa-box-open';
    }

    /**
     * @return array<int, array{nome: string, path: string}>
     */
    private function decodeImagens(mixed $raw): array
    {
        if (!is_string($raw) || trim($raw) === '') {
            return [];
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return [];
        }
        $items = [];
        foreach ($decoded as $item) {
            if (!is_array($item)) {
                continue;
            }
            $path = (string) ($item['path'] ?? '');
            if ($path === '' || str_contains($path, '..') || str_contains($path, '/') || str_contains($path, '\\')) {
                continue;
            }
            $items[] = [
                'nome' => (string) ($item['nome'] ?? 'foto'),
                'path' => $path,
            ];
        }

        return $items;
    }

    /**
     * @param mixed $imagens
     */
    private function encodeImagens(mixed $imagens): ?string
    {
        $items = $this->decodeImagens(is_string($imagens) ? $imagens : json_encode(is_array($imagens) ? $imagens : []));
        if ($items === []) {
            return null;
        }

        return json_encode($items, JSON_UNESCAPED_UNICODE);
    }

    private function normalizeUrl(mixed $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }
        if (!preg_match('#^https?://#i', $url)) {
            $url = 'https://' . $url;
        }

        return filter_var($url, FILTER_VALIDATE_URL) ? $url : null;
    }
}
