<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class SinistroModel
{
    public const PRODUTOS = ['incendio', 'garantias', 'capitalizacao'];
    public const PUBLICOS = [
        'incendio' => ['imobiliaria', 'inquilinos', 'prestadores'],
        'garantias' => ['imobiliaria', 'inquilinos'],
        'capitalizacao' => ['imobiliaria', 'inquilinos'],
    ];
    public const ICONES = [
        'fa-fire' => 'Chama',
        'fa-handshake' => 'Acordo',
        'fa-stamp' => 'Selo',
        'fa-shield-halved' => 'Escudo',
        'fa-house' => 'Imóvel',
        'fa-car' => 'Veículo',
        'fa-umbrella' => 'Guarda-chuva',
        'fa-briefcase' => 'Maleta',
        'fa-file-shield' => 'Documento',
        'fa-folder' => 'Pasta',
    ];
    public const CORES = ['rose', 'violet', 'amber', 'sky', 'emerald', 'slate'];
    public const STATUS = ['aberto', 'cancelado', 'indenizado'];
    public const TITULO_STATUS = ['cancelado', 'resgatado'];

    public function listSinistros(?int $imobiliariaId, ?string $produto = null): array
    {
        $this->ensureSchema();
        $sql = 'SELECT * FROM portal_sinistros WHERE 1=1';
        $params = [];
        if ($imobiliariaId !== null && $imobiliariaId > 0) {
            $sql .= ' AND imobiliaria_id = :imobiliaria_id';
            $params[':imobiliaria_id'] = $imobiliariaId;
        }
        if ($produto !== null && $produto !== '') {
            $sql .= ' AND produto = :produto';
            $params[':produto'] = $produto;
        }
        $sql .= ' ORDER BY data_abertura DESC, id DESC';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        return array_map([$this, 'mapSinistro'], $stmt->fetchAll());
    }

    public function listTitulos(?int $imobiliariaId): array
    {
        $this->ensureSchema();
        $sql = 'SELECT * FROM portal_titulos_capitalizacao WHERE 1=1';
        $params = [];
        if ($imobiliariaId !== null && $imobiliariaId > 0) {
            $sql .= ' AND imobiliaria_id = :imobiliaria_id';
            $params[':imobiliaria_id'] = $imobiliariaId;
        }
        $sql .= ' ORDER BY COALESCE(data_resgate, data_cancelamento) DESC, id DESC';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        return array_map([$this, 'mapTitulo'], $stmt->fetchAll());
    }

    /**
     * @return array<string, array<string, array<string, mixed>>>
     */
    public function orientacoesPorProduto(): array
    {
        $this->ensureSchema();
        $stmt = Database::connection()->query('SELECT * FROM portal_sinistro_orientacoes');
        $grouped = [];
        foreach ($stmt->fetchAll() as $row) {
            $produto = (string) ($row['produto'] ?? '');
            $publico = (string) ($row['publico'] ?? '');
            $grouped[$produto][$publico] = $this->mapOrientacao($row);
        }

        return $grouped;
    }

    public function findSinistro(int $id): ?array
    {
        $this->ensureSchema();
        $stmt = Database::connection()->prepare('SELECT * FROM portal_sinistros WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $this->mapSinistro($row) : null;
    }

    public function findTitulo(int $id): ?array
    {
        $this->ensureSchema();
        $stmt = Database::connection()->prepare('SELECT * FROM portal_titulos_capitalizacao WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $this->mapTitulo($row) : null;
    }

    public function findByChave(int $imobiliariaId, string $contratoKsi, string $produto): ?array
    {
        $this->ensureSchema();
        $stmt = Database::connection()->prepare(
            'SELECT * FROM portal_sinistros
             WHERE imobiliaria_id = :imobiliaria_id
               AND contrato_ksi = :contrato_ksi
               AND produto = :produto
             LIMIT 1'
        );
        $stmt->execute([
            ':imobiliaria_id' => $imobiliariaId,
            ':contrato_ksi' => $contratoKsi,
            ':produto' => $produto,
        ]);
        $row = $stmt->fetch();

        return $row !== false ? $this->mapSinistro($row) : null;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function saveSinistro(?int $id, array $data): int
    {
        $this->ensureSchema();
        $now = date('Y-m-d H:i:s');
        $params = [
            ':imobiliaria_id' => (int) ($data['imobiliaria_id'] ?? 0),
            ':produto' => $this->produtoSinistro((string) ($data['produto'] ?? '')),
            ':status' => in_array($data['status'] ?? '', self::STATUS, true) ? $data['status'] : 'aberto',
            ':contrato_ksi' => (string) ($data['contrato_ksi'] ?? ''),
            ':inquilino' => (string) ($data['inquilino'] ?? ''),
            ':endereco' => (string) ($data['endereco'] ?? ''),
            ':cobertura' => (string) ($data['cobertura'] ?? ''),
            ':valor_reclamado' => $data['valor_reclamado'] ?? null,
            ':valor_indenizado' => $data['valor_indenizado'] ?? null,
            ':beneficiario' => (string) ($data['beneficiario'] ?? ''),
            ':data_reclamacao' => $data['data_reclamacao'] ?: null,
            ':data_abertura' => $data['data_abertura'] ?: null,
            ':data_indenizacao' => $data['data_indenizacao'] ?: null,
            ':observacoes' => $data['observacoes'] ?? null,
            ':updated_at' => $now,
        ];

        if ($id !== null && $id > 0) {
            $params[':id'] = $id;
            Database::connection()->prepare(
                'UPDATE portal_sinistros SET
                    imobiliaria_id=:imobiliaria_id, produto=:produto, status=:status, contrato_ksi=:contrato_ksi,
                    inquilino=:inquilino, endereco=:endereco, cobertura=:cobertura,
                    valor_reclamado=:valor_reclamado, valor_indenizado=:valor_indenizado, beneficiario=:beneficiario,
                    data_reclamacao=:data_reclamacao, data_abertura=:data_abertura, data_indenizacao=:data_indenizacao,
                    observacoes=:observacoes, updated_at=:updated_at
                 WHERE id=:id'
            )->execute($params);

            return $id;
        }

        $params[':created_at'] = $now;
        Database::connection()->prepare(
            'INSERT INTO portal_sinistros (
                imobiliaria_id, produto, status, contrato_ksi, inquilino, endereco, cobertura,
                valor_reclamado, valor_indenizado, beneficiario, data_reclamacao, data_abertura,
                data_indenizacao, observacoes, created_at, updated_at
             ) VALUES (
                :imobiliaria_id, :produto, :status, :contrato_ksi, :inquilino, :endereco, :cobertura,
                :valor_reclamado, :valor_indenizado, :beneficiario, :data_reclamacao, :data_abertura,
                :data_indenizacao, :observacoes, :created_at, :updated_at
             )'
        )->execute($params);

        return (int) Database::connection()->lastInsertId();
    }

    public function deleteSinistro(int $id): void
    {
        $this->ensureSchema();
        Database::connection()->prepare('DELETE FROM portal_sinistros WHERE id = :id')->execute([':id' => $id]);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function saveTitulo(?int $id, array $data): int
    {
        $this->ensureSchema();
        $now = date('Y-m-d H:i:s');
        $params = [
            ':imobiliaria_id' => (int) ($data['imobiliaria_id'] ?? 0),
            ':status' => in_array($data['status'] ?? '', self::TITULO_STATUS, true) ? $data['status'] : 'cancelado',
            ':contrato_ksi' => (string) ($data['contrato_ksi'] ?? ''),
            ':valor' => $data['valor'] ?? 0,
            ':beneficiario' => (string) ($data['beneficiario'] ?? ''),
            ':data_cancelamento' => $data['data_cancelamento'] ?: null,
            ':data_resgate' => $data['data_resgate'] ?: null,
            ':observacoes' => $data['observacoes'] ?? null,
            ':updated_at' => $now,
        ];

        if ($id !== null && $id > 0) {
            $params[':id'] = $id;
            Database::connection()->prepare(
                'UPDATE portal_titulos_capitalizacao SET
                    imobiliaria_id=:imobiliaria_id, status=:status, contrato_ksi=:contrato_ksi, valor=:valor,
                    beneficiario=:beneficiario, data_cancelamento=:data_cancelamento, data_resgate=:data_resgate,
                    observacoes=:observacoes, updated_at=:updated_at
                 WHERE id=:id'
            )->execute($params);

            return $id;
        }

        $params[':created_at'] = $now;
        Database::connection()->prepare(
            'INSERT INTO portal_titulos_capitalizacao (
                imobiliaria_id, status, contrato_ksi, valor, beneficiario,
                data_cancelamento, data_resgate, observacoes, created_at, updated_at
             ) VALUES (
                :imobiliaria_id, :status, :contrato_ksi, :valor, :beneficiario,
                :data_cancelamento, :data_resgate, :observacoes, :created_at, :updated_at
             )'
        )->execute($params);

        return (int) Database::connection()->lastInsertId();
    }

    public function deleteTitulo(int $id): void
    {
        $this->ensureSchema();
        Database::connection()->prepare('DELETE FROM portal_titulos_capitalizacao WHERE id = :id')->execute([':id' => $id]);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function upsertOrientacao(array $data): void
    {
        $this->ensureSchema();
        $now = date('Y-m-d H:i:s');
        Database::connection()->prepare(
            'INSERT INTO portal_sinistro_orientacoes (
                produto, publico, titulo, corpo, arquivo_nome, arquivo_path, created_at, updated_at
             ) VALUES (
                :produto, :publico, :titulo, :corpo, :arquivo_nome, :arquivo_path, :created_at, :updated_at
             )
             ON DUPLICATE KEY UPDATE
                titulo = VALUES(titulo),
                corpo = VALUES(corpo),
                arquivo_nome = COALESCE(VALUES(arquivo_nome), arquivo_nome),
                arquivo_path = COALESCE(VALUES(arquivo_path), arquivo_path),
                updated_at = VALUES(updated_at)'
        )->execute([
            ':produto' => $data['produto'],
            ':publico' => $data['publico'],
            ':titulo' => $data['titulo'] ?? 'Orientações',
            ':corpo' => $data['corpo'] ?? null,
            ':arquivo_nome' => $data['arquivo_nome'] ?? null,
            ':arquivo_path' => $data['arquivo_path'] ?? null,
            ':created_at' => $now,
            ':updated_at' => $now,
        ]);
    }

    public function findOrientacao(string $produto, string $publico): ?array
    {
        $this->ensureSchema();
        $stmt = Database::connection()->prepare(
            'SELECT * FROM portal_sinistro_orientacoes WHERE produto = :produto AND publico = :publico LIMIT 1'
        );
        $stmt->execute([':produto' => $produto, ':publico' => $publico]);
        $row = $stmt->fetch();

        return $row !== false ? $this->mapOrientacao($row) : null;
    }

    public function findOrientacaoById(int $id): ?array
    {
        $this->ensureSchema();
        $stmt = Database::connection()->prepare('SELECT * FROM portal_sinistro_orientacoes WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $this->mapOrientacao($row) : null;
    }

    /**
     * @return string slug criado
     */
    public function createOrientacao(string $produto, string $titulo, ?string $corpo, ?string $arquivoNome, ?string $arquivoPath): string
    {
        $titulo = trim($titulo) !== '' ? trim($titulo) : 'Orientações';
        $slug = $this->slugOrientacao($produto, $titulo);
        $this->upsertOrientacao([
            'produto' => $produto,
            'publico' => $slug,
            'titulo' => $titulo,
            'corpo' => $corpo,
            'arquivo_nome' => $arquivoNome,
            'arquivo_path' => $arquivoPath,
        ]);

        return $slug;
    }

    public function deleteOrientacao(int $id): void
    {
        $this->ensureSchema();
        Database::connection()->prepare('DELETE FROM portal_sinistro_orientacoes WHERE id = :id')->execute([':id' => $id]);
    }

    public function storageDir(): string
    {
        $dir = dirname(__DIR__, 2) . '/storage/sinistros';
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
            "CREATE TABLE IF NOT EXISTS portal_sinistros (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                imobiliaria_id INT UNSIGNED NOT NULL,
                produto ENUM('incendio','garantias') NOT NULL DEFAULT 'incendio',
                status ENUM('aberto','cancelado','indenizado') NOT NULL DEFAULT 'aberto',
                contrato_ksi VARCHAR(80) NOT NULL DEFAULT '',
                inquilino VARCHAR(180) NOT NULL DEFAULT '',
                endereco VARCHAR(255) NOT NULL DEFAULT '',
                cobertura VARCHAR(180) NOT NULL DEFAULT '',
                valor_reclamado DECIMAL(14,2) NULL,
                valor_indenizado DECIMAL(14,2) NULL,
                beneficiario VARCHAR(180) NOT NULL DEFAULT '',
                data_reclamacao DATE NULL,
                data_abertura DATE NULL,
                data_indenizacao DATE NULL,
                observacoes TEXT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                KEY idx_portal_sinistros_imob (imobiliaria_id, produto, status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS portal_titulos_capitalizacao (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                imobiliaria_id INT UNSIGNED NOT NULL,
                status ENUM('cancelado','resgatado') NOT NULL DEFAULT 'cancelado',
                contrato_ksi VARCHAR(80) NOT NULL DEFAULT '',
                valor DECIMAL(14,2) NOT NULL DEFAULT 0,
                beneficiario VARCHAR(180) NOT NULL DEFAULT '',
                data_cancelamento DATE NULL,
                data_resgate DATE NULL,
                observacoes TEXT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                KEY idx_portal_titulos_imob (imobiliaria_id, status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS portal_sinistro_orientacoes (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                produto ENUM('incendio','garantias','capitalizacao') NOT NULL,
                publico ENUM('imobiliaria','inquilinos','prestadores') NOT NULL,
                titulo VARCHAR(180) NOT NULL DEFAULT 'Orientações',
                corpo TEXT NULL,
                arquivo_nome VARCHAR(255) NULL,
                arquivo_path VARCHAR(255) NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                UNIQUE KEY uq_portal_sinistro_orientacao (produto, publico)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
        $this->ensureCorpoColumn($pdo);
        $pdo->exec("ALTER TABLE portal_sinistros MODIFY produto VARCHAR(60) NOT NULL DEFAULT 'incendio'");
        $pdo->exec('ALTER TABLE portal_sinistro_orientacoes MODIFY produto VARCHAR(60) NOT NULL');
        $pdo->exec('ALTER TABLE portal_sinistro_orientacoes MODIFY publico VARCHAR(60) NOT NULL');
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS portal_sinistro_modulos (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                slug VARCHAR(60) NOT NULL,
                nome VARCHAR(120) NOT NULL,
                resumo VARCHAR(255) NOT NULL DEFAULT '',
                icone VARCHAR(40) NOT NULL DEFAULT 'fa-folder',
                cor VARCHAR(20) NOT NULL DEFAULT 'rose',
                layout VARCHAR(20) NOT NULL DEFAULT 'sinistro',
                publicos TEXT NOT NULL,
                ordem INT NOT NULL DEFAULT 0,
                protegido TINYINT(1) NOT NULL DEFAULT 0,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                UNIQUE KEY uq_sinistro_modulo_slug (slug)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS portal_sinistro_pagina (
                id TINYINT UNSIGNED PRIMARY KEY,
                intro TEXT NOT NULL,
                updated_at DATETIME NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $done = true;
        $this->seedModulos();
        $this->seedPagina();

        $pdo->exec(
            "DELETE FROM portal_sinistros
             WHERE contrato_ksi IN ('KSI-10234', 'KSI-8871')
               AND inquilino IN ('Ana Souza', 'Carlos Lima')"
        );
        $pdo->exec(
            "DELETE FROM portal_titulos_capitalizacao
             WHERE contrato_ksi IN ('CAP-441', 'CAP-442')
               AND beneficiario IN ('Maria Oliveira', 'Imobiliária KSS')"
        );

        $this->seedDefaultOrientacoes();
    }

    private function ensureCorpoColumn(\PDO $pdo): void
    {
        $stmt = $pdo->prepare(
            'SELECT 1 FROM information_schema.columns
             WHERE table_schema = DATABASE() AND table_name = :table AND column_name = :column
             LIMIT 1'
        );
        $stmt->execute([':table' => 'portal_sinistro_orientacoes', ':column' => 'corpo']);
        if (!$stmt->fetchColumn()) {
            $pdo->exec('ALTER TABLE portal_sinistro_orientacoes ADD COLUMN corpo TEXT NULL AFTER titulo');
        }
    }

    private function seedDefaultOrientacoes(): void
    {
        foreach ($this->defaultOrientacoes() as $item) {
            $atual = $this->findOrientacao($item['produto'], $item['publico']);
            if ($atual !== null && trim((string) ($atual['corpo'] ?? '')) !== '') {
                continue;
            }

            $this->upsertOrientacao([
                'produto' => $item['produto'],
                'publico' => $item['publico'],
                'titulo' => $item['titulo'],
                'corpo' => $item['corpo'],
                'arquivo_nome' => $atual['arquivo_nome'] ?? null,
                'arquivo_path' => $atual['arquivo_path'] ?? null,
            ]);
        }
    }

    /**
     * @return array<int, array{produto:string,publico:string,titulo:string,corpo:string}>
     */
    private function defaultOrientacoes(): array
    {
        return [
            [
                'produto' => 'incendio',
                'publico' => 'imobiliaria',
                'titulo' => 'Orientações para a imobiliária',
                'corpo' => "Comunique o sinistro imediatamente à KSS e registre a ocorrência no contrato KSI.\n\nReúna fotos do local, boletim de ocorrência (quando houver), relação de bens atingidos e orçamentos. Não autorize reparos definitivos antes da orientação da seguradora.\n\nToda a tratativa, documentos e prazos ficam nas ocorrências do contrato no KSI.",
            ],
            [
                'produto' => 'incendio',
                'publico' => 'inquilinos',
                'titulo' => 'Orientações para o inquilino',
                'corpo' => "Avise a imobiliária assim que possível e preserve o local, sem descartar bens danificados.\n\nFotografe os danos, separe notas fiscais e documentos pessoais e aguarde as instruções para vistoria.\n\nNão contrate consertos por conta própria até a autorização da seguradora.",
            ],
            [
                'produto' => 'incendio',
                'publico' => 'prestadores',
                'titulo' => 'Orientações para prestadores',
                'corpo' => "Atue somente após autorização da KSS ou da seguradora.\n\nRegistre fotos antes e depois do serviço, orçamento detalhado e relatório do atendimento.\n\nQualquer alteração de escopo precisa ser alinhada antes da execução.",
            ],
            [
                'produto' => 'garantias',
                'publico' => 'imobiliaria',
                'titulo' => 'Orientações para a imobiliária',
                'corpo' => "Para acionar a garantia, abra a ocorrência no contrato KSI e envie o contrato, comprovantes de cobrança, notificações ao inquilino e o valor em aberto.\n\nA KSS conduz a montagem dos documentos, as tratativas com a seguradora e o acompanhamento até a indenização.\n\nMantenha o histórico atualizado nas ocorrências do KSI.",
            ],
            [
                'produto' => 'garantias',
                'publico' => 'inquilinos',
                'titulo' => 'Orientações para o inquilino',
                'corpo' => "O acionamento da garantia é feito pela imobiliária. Se for contatado, envie documentos e esclarecimentos solicitados o quanto antes.\n\nMantenha o diálogo pela imobiliária ou pelo canal indicado na ocorrência do contrato.\n\nNão ignore notificações: prazos e informações incompletas podem atrasar a análise.",
            ],
            [
                'produto' => 'capitalizacao',
                'publico' => 'imobiliaria',
                'titulo' => 'Orientações para a imobiliária',
                'corpo' => "Títulos cancelados e resgatados devem ser acompanhados neste módulo, com valor, beneficiário e datas.\n\nPara solicitar cancelamento ou resgate, registre a ocorrência no contrato KSI e anexe o comprovante do título e os dados do beneficiário.\n\nA KSS faz a tratativa até a liquidação do título.",
            ],
            [
                'produto' => 'capitalizacao',
                'publico' => 'inquilinos',
                'titulo' => 'Orientações para o inquilino',
                'corpo' => "O título de capitalização vinculado ao contrato pode ser cancelado ou resgatado conforme as regras do produto.\n\nA imobiliária e a KSS conduzem o processo. Quando solicitado, envie documento de identificação e dados bancários do beneficiário.\n\nO acompanhamento fica nas ocorrências do contrato no KSI.",
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function listModulos(): array
    {
        $this->ensureSchema();
        $stmt = Database::connection()->query('SELECT * FROM portal_sinistro_modulos ORDER BY ordem ASC, id ASC');

        return array_map([$this, 'mapModulo'], $stmt->fetchAll());
    }

    public function findModulo(string $slug): ?array
    {
        $this->ensureSchema();
        $stmt = Database::connection()->prepare('SELECT * FROM portal_sinistro_modulos WHERE slug = :slug LIMIT 1');
        $stmt->execute([':slug' => $slug]);
        $row = $stmt->fetch();

        return $row !== false ? $this->mapModulo($row) : null;
    }

    public function findModuloById(int $id): ?array
    {
        $this->ensureSchema();
        $stmt = Database::connection()->prepare('SELECT * FROM portal_sinistro_modulos WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $this->mapModulo($row) : null;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function saveModulo(?int $id, array $data): string
    {
        $this->ensureSchema();
        $now = date('Y-m-d H:i:s');
        $nome = trim((string) ($data['nome'] ?? ''));
        if ($nome === '') {
            throw new \InvalidArgumentException('Informe o nome do módulo.');
        }
        $publicos = $this->normalizarPublicos($data['publicos'] ?? []);
        if ($publicos === []) {
            throw new \InvalidArgumentException('Informe ao menos um público.');
        }
        $icone = array_key_exists((string) ($data['icone'] ?? ''), self::ICONES) ? (string) $data['icone'] : 'fa-folder';
        $cor = in_array($data['cor'] ?? '', self::CORES, true) ? (string) $data['cor'] : 'rose';
        $resumo = mb_substr(trim((string) ($data['resumo'] ?? '')), 0, 255);
        $atual = $id !== null && $id > 0 ? $this->findModuloById($id) : null;
        $layout = $atual['layout'] ?? 'sinistro';
        $slug = $atual['slug'] ?? $this->slugDisponivel($nome);
        $ordem = $atual['ordem'] ?? ((int) Database::connection()->query('SELECT COALESCE(MAX(ordem), 0) + 1 FROM portal_sinistro_modulos')->fetchColumn());
        $protegido = (int) ($atual['protegido'] ?? 0);

        if ($atual !== null) {
            Database::connection()->prepare(
                'UPDATE portal_sinistro_modulos SET
                    nome=:nome, resumo=:resumo, icone=:icone, cor=:cor, publicos=:publicos, updated_at=:updated_at
                 WHERE id=:id'
            )->execute([
                ':nome' => $nome,
                ':resumo' => $resumo,
                ':icone' => $icone,
                ':cor' => $cor,
                ':publicos' => json_encode($publicos, JSON_UNESCAPED_UNICODE),
                ':updated_at' => $now,
                ':id' => $id,
            ]);

            return $slug;
        }

        Database::connection()->prepare(
            'INSERT INTO portal_sinistro_modulos (
                slug, nome, resumo, icone, cor, layout, publicos, ordem, protegido, created_at, updated_at
             ) VALUES (
                :slug, :nome, :resumo, :icone, :cor, :layout, :publicos, :ordem, :protegido, :created_at, :updated_at
             )'
        )->execute([
            ':slug' => $slug,
            ':nome' => $nome,
            ':resumo' => $resumo,
            ':icone' => $icone,
            ':cor' => $cor,
            ':layout' => $layout,
            ':publicos' => json_encode($publicos, JSON_UNESCAPED_UNICODE),
            ':ordem' => $ordem,
            ':protegido' => $protegido,
            ':created_at' => $now,
            ':updated_at' => $now,
        ]);

        return $slug;
    }

    public function deleteModulo(int $id): void
    {
        $this->ensureSchema();
        $modulo = $this->findModuloById($id);
        if ($modulo === null || !empty($modulo['protegido'])) {
            return;
        }
        $pdo = Database::connection();
        $pdo->prepare('DELETE FROM portal_sinistro_orientacoes WHERE produto = :produto')->execute([':produto' => $modulo['slug']]);
        $pdo->prepare('DELETE FROM portal_sinistros WHERE produto = :produto')->execute([':produto' => $modulo['slug']]);
        $pdo->prepare('DELETE FROM portal_sinistro_modulos WHERE id = :id AND protegido = 0')->execute([':id' => $id]);
    }

    /**
     * @return array{intro:string}
     */
    public function pagina(): array
    {
        $this->ensureSchema();
        $stmt = Database::connection()->query('SELECT intro FROM portal_sinistro_pagina WHERE id = 1 LIMIT 1');
        $intro = $stmt->fetchColumn();

        return ['intro' => is_string($intro) ? $intro : ''];
    }

    public function savePagina(string $intro): void
    {
        $this->ensureSchema();
        $intro = trim($intro);
        if ($intro === '') {
            throw new \InvalidArgumentException('Informe o texto de abertura.');
        }
        Database::connection()->prepare(
            'INSERT INTO portal_sinistro_pagina (id, intro, updated_at) VALUES (1, :intro, :updated_at)
             ON DUPLICATE KEY UPDATE intro = VALUES(intro), updated_at = VALUES(updated_at)'
        )->execute([
            ':intro' => $intro,
            ':updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    private function produtoSinistro(string $produto): string
    {
        $modulo = $this->findModulo($produto);

        return ($modulo !== null && ($modulo['layout'] ?? '') === 'sinistro') ? (string) $modulo['slug'] : 'incendio';
    }

    private function seedModulos(): void
    {
        $padroes = [
            ['incendio', 'Seguro Incêndio', 'Orientações para imobiliária, inquilinos e prestadores.', 'fa-fire', 'rose', 'sinistro', [['slug' => 'imobiliaria', 'label' => 'Imobiliária'], ['slug' => 'inquilinos', 'label' => 'Inquilinos'], ['slug' => 'prestadores', 'label' => 'Prestadores']], 1],
            ['garantias', 'Garantias', 'Orientações para imobiliária e inquilinos.', 'fa-handshake', 'violet', 'sinistro', [['slug' => 'imobiliaria', 'label' => 'Imobiliária'], ['slug' => 'inquilinos', 'label' => 'Inquilinos']], 2],
            ['capitalizacao', 'Capitalização', 'Orientações para imobiliária e inquilinos.', 'fa-stamp', 'amber', 'titulo', [['slug' => 'imobiliaria', 'label' => 'Imobiliária'], ['slug' => 'inquilinos', 'label' => 'Inquilinos']], 3],
        ];
        $stmt = Database::connection()->prepare('SELECT id FROM portal_sinistro_modulos WHERE slug = :slug LIMIT 1');
        $insert = Database::connection()->prepare(
            'INSERT INTO portal_sinistro_modulos (
                slug, nome, resumo, icone, cor, layout, publicos, ordem, protegido, created_at, updated_at
             ) VALUES (
                :slug, :nome, :resumo, :icone, :cor, :layout, :publicos, :ordem, 1, :created_at, :updated_at
             )'
        );
        $now = date('Y-m-d H:i:s');
        foreach ($padroes as $item) {
            $stmt->execute([':slug' => $item[0]]);
            if ($stmt->fetchColumn()) {
                continue;
            }
            $insert->execute([
                ':slug' => $item[0],
                ':nome' => $item[1],
                ':resumo' => $item[2],
                ':icone' => $item[3],
                ':cor' => $item[4],
                ':layout' => $item[5],
                ':publicos' => json_encode($item[6], JSON_UNESCAPED_UNICODE),
                ':ordem' => $item[7],
                ':created_at' => $now,
                ':updated_at' => $now,
            ]);
        }
    }

    private function seedPagina(): void
    {
        $stmt = Database::connection()->query('SELECT id FROM portal_sinistro_pagina WHERE id = 1 LIMIT 1');
        if ($stmt->fetchColumn()) {
            return;
        }
        $intro = "Nosso time cuidará de todo o processo, desde a montagem e organização dos documentos necessários, acompanhamento, tratativas e argumentações com a seguradora e segurado, até a indenização. Toda comunicação e processos ficam dentro do KSI (ocorrências do contrato).\n\nSeguem abaixo algumas orientações importantes para a imobiliária, inquilino e prestadores de acordo com o produto que precisar ser sinistrado.";
        $this->savePagina($intro);
    }

    /**
     * @param mixed $publicos
     * @return array<int, array{slug:string,label:string}>
     */
    private function normalizarPublicos(mixed $publicos): array
    {
        if (!is_array($publicos)) {
            return [];
        }
        $saida = [];
        $usados = [];
        foreach ($publicos as $item) {
            if (!is_array($item)) {
                continue;
            }
            $label = trim((string) ($item['label'] ?? ''));
            if ($label === '') {
                continue;
            }
            $slug = $this->slugify((string) ($item['slug'] ?? ''));
            if ($slug === '' || isset($usados[$slug])) {
                $slug = $this->slugify($label);
            }
            if ($slug === '' || isset($usados[$slug])) {
                continue;
            }
            $usados[$slug] = true;
            $saida[] = ['slug' => $slug, 'label' => mb_substr($label, 0, 80)];
        }

        return $saida;
    }

    private function slugOrientacao(string $produto, string $titulo): string
    {
        $base = $this->slugify($titulo);
        if ($base === '') {
            $base = 'orientacao';
        }
        $base = 'ori-' . mb_substr($base, 0, 40);
        $slug = $base;
        $n = 2;
        while ($this->findOrientacao($produto, $slug) !== null) {
            $slug = mb_substr($base, 0, 50) . '-' . $n;
            $n++;
        }

        return mb_substr($slug, 0, 60);
    }

    private function slugDisponivel(string $nome): string
    {
        $base = $this->slugify($nome);
        if ($base === '') {
            $base = 'modulo';
        }
        $slug = $base;
        $n = 2;
        while ($this->findModulo($slug) !== null) {
            $slug = $base . '-' . $n;
            $n++;
        }

        return mb_substr($slug, 0, 60);
    }

    private function slugify(string $value): string
    {
        $value = mb_strtolower(trim($value));
        $value = strtr($value, [
            'á' => 'a', 'à' => 'a', 'ã' => 'a', 'â' => 'a',
            'é' => 'e', 'ê' => 'e',
            'í' => 'i',
            'ó' => 'o', 'ô' => 'o', 'õ' => 'o',
            'ú' => 'u',
            'ç' => 'c',
        ]);
        $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? $value;

        return trim($value, '-');
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function mapModulo(array $row): array
    {
        $publicos = json_decode((string) ($row['publicos'] ?? '[]'), true);

        return [
            'id' => (int) $row['id'],
            'slug' => (string) $row['slug'],
            'nome' => (string) $row['nome'],
            'resumo' => (string) $row['resumo'],
            'icone' => (string) $row['icone'],
            'cor' => (string) $row['cor'],
            'layout' => (string) $row['layout'],
            'publicos' => is_array($publicos) ? $publicos : [],
            'ordem' => (int) $row['ordem'],
            'protegido' => (int) $row['protegido'] === 1,
        ];
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function mapSinistro(array $row): array
    {
        return [
            'id' => (int) $row['id'],
            'imobiliaria_id' => (int) $row['imobiliaria_id'],
            'produto' => (string) $row['produto'],
            'status' => (string) $row['status'],
            'contrato_ksi' => (string) $row['contrato_ksi'],
            'inquilino' => (string) $row['inquilino'],
            'endereco' => (string) $row['endereco'],
            'cobertura' => (string) $row['cobertura'],
            'valor_reclamado' => $row['valor_reclamado'] !== null ? (float) $row['valor_reclamado'] : null,
            'valor_indenizado' => $row['valor_indenizado'] !== null ? (float) $row['valor_indenizado'] : null,
            'beneficiario' => (string) $row['beneficiario'],
            'data_reclamacao' => $row['data_reclamacao'],
            'data_abertura' => $row['data_abertura'],
            'data_indenizacao' => $row['data_indenizacao'],
            'observacoes' => $row['observacoes'],
        ];
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function mapTitulo(array $row): array
    {
        return [
            'id' => (int) $row['id'],
            'imobiliaria_id' => (int) $row['imobiliaria_id'],
            'status' => (string) $row['status'],
            'contrato_ksi' => (string) $row['contrato_ksi'],
            'valor' => (float) $row['valor'],
            'beneficiario' => (string) $row['beneficiario'],
            'data_cancelamento' => $row['data_cancelamento'],
            'data_resgate' => $row['data_resgate'],
            'observacoes' => $row['observacoes'],
        ];
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function mapOrientacao(array $row): array
    {
        return [
            'id' => (int) $row['id'],
            'produto' => (string) $row['produto'],
            'publico' => (string) $row['publico'],
            'titulo' => (string) $row['titulo'],
            'corpo' => $row['corpo'] ?? null,
            'arquivo_nome' => $row['arquivo_nome'],
            'arquivo_path' => $row['arquivo_path'],
        ];
    }
}
