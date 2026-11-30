<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class ContratoSemAceitacaoModel
{
    /**
     * @param array{tipo?:?string,notificado?:?bool,q?:string} $filters
     * @return list<array<string, mixed>>
     */
    public function list(?int $imobiliariaId, array $filters = []): array
    {
        $this->ensureSchema();
        $sql = 'SELECT * FROM portal_contratos_sem_aceitacao WHERE 1=1';
        $params = [];
        if ($imobiliariaId !== null && $imobiliariaId > 0) {
            $sql .= ' AND imobiliaria_id = :imobiliaria_id';
            $params[':imobiliaria_id'] = $imobiliariaId;
        }

        $tipo = $filters['tipo'] ?? null;
        if (in_array($tipo, ['residencial', 'comercial'], true)) {
            $sql .= ' AND tipo = :tipo';
            $params[':tipo'] = $tipo;
        }

        if (array_key_exists('notificado', $filters) && $filters['notificado'] !== null) {
            $sql .= ' AND notificado = :notificado';
            $params[':notificado'] = !empty($filters['notificado']) ? 1 : 0;
        }

        $q = trim((string) ($filters['q'] ?? ''));
        if ($q !== '') {
            $like = '%' . $q . '%';
            $sql .= ' AND (contrato_ksi LIKE :q_contrato OR inquilino LIKE :q_inquilino OR endereco LIKE :q_endereco)';
            $params[':q_contrato'] = $like;
            $params[':q_inquilino'] = $like;
            $params[':q_endereco'] = $like;
        }

        $sql .= ' ORDER BY tipo, inquilino';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        return array_map([$this, 'mapRow'], $stmt->fetchAll());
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
            ':contrato_ksi' => (string) ($data['contrato_ksi'] ?? ''),
            ':inquilino' => (string) ($data['inquilino'] ?? ''),
            ':endereco' => (string) ($data['endereco'] ?? ''),
            ':tipo' => in_array($data['tipo'] ?? '', ['residencial', 'comercial'], true) ? $data['tipo'] : 'residencial',
            ':notificado' => !empty($data['notificado']) ? 1 : 0,
            ':observacoes' => $data['observacoes'] ?? null,
            ':updated_at' => $now,
        ];

        if ($id !== null && $id > 0) {
            $params[':id'] = $id;
            Database::connection()->prepare(
                'UPDATE portal_contratos_sem_aceitacao SET
                    imobiliaria_id=:imobiliaria_id, contrato_ksi=:contrato_ksi, inquilino=:inquilino,
                    endereco=:endereco, tipo=:tipo, notificado=:notificado, observacoes=:observacoes,
                    updated_at=:updated_at
                 WHERE id=:id'
            )->execute($params);

            return $id;
        }

        $params[':created_at'] = $now;
        Database::connection()->prepare(
            'INSERT INTO portal_contratos_sem_aceitacao (
                imobiliaria_id, contrato_ksi, inquilino, endereco, tipo, notificado, observacoes, created_at, updated_at
             ) VALUES (
                :imobiliaria_id, :contrato_ksi, :inquilino, :endereco, :tipo, :notificado, :observacoes, :created_at, :updated_at
             )'
        )->execute($params);

        return (int) Database::connection()->lastInsertId();
    }

    public function delete(int $id): void
    {
        $this->ensureSchema();
        Database::connection()->prepare('DELETE FROM portal_contratos_sem_aceitacao WHERE id = :id')->execute([':id' => $id]);
    }

    public function find(int $id): ?array
    {
        $this->ensureSchema();
        $stmt = Database::connection()->prepare('SELECT * FROM portal_contratos_sem_aceitacao WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $this->mapRow($row) : null;
    }

    public function findByContrato(int $imobiliariaId, string $contratoKsi): ?array
    {
        $this->ensureSchema();
        $stmt = Database::connection()->prepare(
            'SELECT * FROM portal_contratos_sem_aceitacao
             WHERE imobiliaria_id = :imobiliaria_id AND contrato_ksi = :contrato_ksi
             LIMIT 1'
        );
        $stmt->execute([
            ':imobiliaria_id' => $imobiliariaId,
            ':contrato_ksi' => $contratoKsi,
        ]);
        $row = $stmt->fetch();

        return $row !== false ? $this->mapRow($row) : null;
    }

    public function ensureSchema(): void
    {
        static $done = false;
        if ($done) {
            return;
        }

        $pdo = Database::connection();
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS portal_contratos_sem_aceitacao (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                imobiliaria_id INT UNSIGNED NOT NULL,
                contrato_ksi VARCHAR(80) NOT NULL DEFAULT '',
                inquilino VARCHAR(180) NOT NULL DEFAULT '',
                endereco VARCHAR(255) NOT NULL DEFAULT '',
                tipo ENUM('residencial','comercial') NOT NULL DEFAULT 'residencial',
                notificado TINYINT(1) NOT NULL DEFAULT 0,
                observacoes TEXT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                KEY idx_sem_aceitacao_imob (imobiliaria_id, tipo)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $done = true;

        $count = (int) $pdo->query('SELECT COUNT(*) FROM portal_contratos_sem_aceitacao')->fetchColumn();
        if ($count === 0) {
            $this->save(null, [
                'imobiliaria_id' => 1,
                'contrato_ksi' => 'KSI-5501',
                'inquilino' => 'Roberto Dias',
                'endereco' => 'Rua XV de Novembro, 88',
                'tipo' => 'residencial',
                'notificado' => 1,
                'observacoes' => 'Alto risco de alagamento.',
            ]);
            $this->save(null, [
                'imobiliaria_id' => 1,
                'contrato_ksi' => 'KSI-5502',
                'inquilino' => 'Padaria Central Ltda',
                'endereco' => 'Av. das Indústrias, 900',
                'tipo' => 'comercial',
                'notificado' => 1,
                'observacoes' => 'Atividade comercial sem aceitação.',
            ]);
            $this->save(null, [
                'imobiliaria_id' => 1,
                'contrato_ksi' => 'KSI-5503',
                'inquilino' => 'Fernanda Ribeiro',
                'endereco' => 'Travessa das Flores, 12',
                'tipo' => 'residencial',
                'notificado' => 0,
                'observacoes' => 'Aguardando comunicação à imobiliária.',
            ]);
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
            'imobiliaria_id' => (int) $row['imobiliaria_id'],
            'contrato_ksi' => (string) $row['contrato_ksi'],
            'inquilino' => (string) $row['inquilino'],
            'endereco' => (string) $row['endereco'],
            'tipo' => (string) $row['tipo'],
            'notificado' => (int) ($row['notificado'] ?? 0) === 1,
            'observacoes' => $row['observacoes'],
        ];
    }
}
