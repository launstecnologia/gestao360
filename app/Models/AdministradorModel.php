<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use RuntimeException;

/**
 * Gerencia contas de ADMINISTRADOR na tabela de usuarios do Certificado.
 * Admin => tipo = 'administrador' e imobiliaria_id = NULL.
 */
final class AdministradorModel
{
    private const TIPO_ADMIN = 'administrador';

    public function listAdmins(string $search = ''): array
    {
        $table = $this->usersTable();
        $idColumn = $this->requiredColumn('IMOB_ID_COLUMN', 'id');
        $nameColumn = $this->optionalColumn('IMOB_NAME_COLUMN', 'nome');
        $emailColumn = $this->requiredColumn('IMOB_LOGIN_COLUMN', 'email');
        $tipoColumn = $this->requiredColumn('ADMIN_TIPO_COLUMN', 'tipo');
        $statusColumn = $this->optionalColumn('IMOB_STATUS_COLUMN', '');

        $sql = "SELECT * FROM `{$table}` WHERE `{$tipoColumn}` = :tipo";
        $params = [':tipo' => self::TIPO_ADMIN];

        if ($search !== '') {
            $conditions = [];
            if ($nameColumn !== null) {
                $conditions[] = "`{$nameColumn}` LIKE :search";
            }
            $conditions[] = "`{$emailColumn}` LIKE :search";
            $sql .= ' AND (' . implode(' OR ', $conditions) . ')';
            $params[':search'] = '%' . $search . '%';
        }

        $sql .= " ORDER BY `{$idColumn}` DESC";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        return array_map(function (array $row) use ($idColumn, $nameColumn, $emailColumn, $statusColumn): array {
            return [
                'id' => (int) ($row[$idColumn] ?? 0),
                'name' => $nameColumn !== null ? (string) ($row[$nameColumn] ?? '') : '',
                'email' => (string) ($row[$emailColumn] ?? ''),
                'status' => $statusColumn !== null ? (string) ($row[$statusColumn] ?? '') : '',
            ];
        }, $rows);
    }

    public function findById(int $id): ?array
    {
        $table = $this->usersTable();
        $idColumn = $this->requiredColumn('IMOB_ID_COLUMN', 'id');
        $nameColumn = $this->optionalColumn('IMOB_NAME_COLUMN', 'nome');
        $emailColumn = $this->requiredColumn('IMOB_LOGIN_COLUMN', 'email');
        $tipoColumn = $this->requiredColumn('ADMIN_TIPO_COLUMN', 'tipo');
        $statusColumn = $this->optionalColumn('IMOB_STATUS_COLUMN', '');

        $sql = "SELECT * FROM `{$table}` WHERE `{$idColumn}` = :id AND `{$tipoColumn}` = :tipo LIMIT 1";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([':id' => $id, ':tipo' => self::TIPO_ADMIN]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }

        return [
            'id' => (int) ($row[$idColumn] ?? 0),
            'name' => $nameColumn !== null ? (string) ($row[$nameColumn] ?? '') : '',
            'email' => (string) ($row[$emailColumn] ?? ''),
            'status' => $statusColumn !== null ? (string) ($row[$statusColumn] ?? '') : '',
        ];
    }

    public function emailExists(string $email, ?int $ignoreId = null): bool
    {
        $table = $this->usersTable();
        $idColumn = $this->requiredColumn('IMOB_ID_COLUMN', 'id');
        $emailColumn = $this->requiredColumn('IMOB_LOGIN_COLUMN', 'email');

        $sql = "SELECT COUNT(*) FROM `{$table}` WHERE `{$emailColumn}` = :email";
        $params = [':email' => $email];

        if ($ignoreId !== null) {
            $sql .= " AND `{$idColumn}` <> :ignore_id";
            $params[':ignore_id'] = $ignoreId;
        }

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(string $name, string $email, string $password): int
    {
        $table = $this->usersTable();
        $nameColumn = $this->optionalColumn('IMOB_NAME_COLUMN', 'nome');
        $emailColumn = $this->requiredColumn('IMOB_LOGIN_COLUMN', 'email');
        $passwordColumn = $this->requiredColumn('IMOB_PASSWORD_COLUMN', 'password_hash');
        $tipoColumn = $this->requiredColumn('ADMIN_TIPO_COLUMN', 'tipo');
        $imobColumn = $this->optionalColumn('IMOB_COMPANY_ID_COLUMN', 'imobiliaria_id');
        $statusColumn = $this->optionalColumn('IMOB_STATUS_COLUMN', '');

        $columns = [];
        $placeholders = [];
        $params = [];

        if ($nameColumn !== null) {
            $columns[] = "`{$nameColumn}`";
            $placeholders[] = ':name';
            $params[':name'] = $name;
        }

        $columns[] = "`{$emailColumn}`";
        $placeholders[] = ':email';
        $params[':email'] = $email;

        $columns[] = "`{$passwordColumn}`";
        $placeholders[] = ':password';
        $params[':password'] = $this->encodePassword($password);

        $columns[] = "`{$tipoColumn}`";
        $placeholders[] = ':tipo';
        $params[':tipo'] = self::TIPO_ADMIN;

        // Administrador nunca fica vinculado a uma imobiliaria.
        if ($imobColumn !== null) {
            $columns[] = "`{$imobColumn}`";
            $placeholders[] = ':imobiliaria_id';
            $params[':imobiliaria_id'] = null;
        }

        if ($statusColumn !== null) {
            $defaultStatus = trim((string) env('ADMIN_USERS_DEFAULT_STATUS', ''));
            if ($defaultStatus !== '') {
                $columns[] = "`{$statusColumn}`";
                $placeholders[] = ':status';
                $params[':status'] = $defaultStatus;
            }
        }

        $sql = "INSERT INTO `{$table}` (" . implode(', ', $columns) . ') VALUES (' . implode(', ', $placeholders) . ')';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        return (int) Database::connection()->lastInsertId();
    }

    public function update(int $id, string $name, string $email): void
    {
        $table = $this->usersTable();
        $idColumn = $this->requiredColumn('IMOB_ID_COLUMN', 'id');
        $nameColumn = $this->optionalColumn('IMOB_NAME_COLUMN', 'nome');
        $emailColumn = $this->requiredColumn('IMOB_LOGIN_COLUMN', 'email');
        $tipoColumn = $this->requiredColumn('ADMIN_TIPO_COLUMN', 'tipo');

        $sets = [];
        $params = [':id' => $id, ':tipo' => self::TIPO_ADMIN];

        if ($nameColumn !== null) {
            $sets[] = "`{$nameColumn}` = :name";
            $params[':name'] = $name;
        }

        $sets[] = "`{$emailColumn}` = :email";
        $params[':email'] = $email;

        $sql = "UPDATE `{$table}` SET " . implode(', ', $sets) . " WHERE `{$idColumn}` = :id AND `{$tipoColumn}` = :tipo";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
    }

    public function updatePassword(int $id, string $password): void
    {
        $table = $this->usersTable();
        $idColumn = $this->requiredColumn('IMOB_ID_COLUMN', 'id');
        $passwordColumn = $this->requiredColumn('IMOB_PASSWORD_COLUMN', 'password_hash');
        $tipoColumn = $this->requiredColumn('ADMIN_TIPO_COLUMN', 'tipo');

        $sql = "UPDATE `{$table}` SET `{$passwordColumn}` = :password WHERE `{$idColumn}` = :id AND `{$tipoColumn}` = :tipo";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':password' => $this->encodePassword($password),
            ':tipo' => self::TIPO_ADMIN,
        ]);
    }

    public function delete(int $id): void
    {
        $table = $this->usersTable();
        $idColumn = $this->requiredColumn('IMOB_ID_COLUMN', 'id');
        $tipoColumn = $this->requiredColumn('ADMIN_TIPO_COLUMN', 'tipo');

        $sql = "DELETE FROM `{$table}` WHERE `{$idColumn}` = :id AND `{$tipoColumn}` = :tipo";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([':id' => $id, ':tipo' => self::TIPO_ADMIN]);
    }

    private function encodePassword(string $plainPassword): string
    {
        $mode = strtolower((string) env('IMOB_PASSWORD_MODE', 'password_hash'));

        return match ($mode) {
            'password_hash' => password_hash($plainPassword, PASSWORD_BCRYPT),
            'md5' => md5($plainPassword),
            'sha1' => sha1($plainPassword),
            'plain' => $plainPassword,
            default => throw new RuntimeException('Modo de senha invalido na configuracao.'),
        };
    }

    private function usersTable(): string
    {
        return $this->identifier((string) env('ADMIN_USERS_TABLE', (string) env('IMOB_TABLE', 'users')));
    }

    private function requiredColumn(string $env, string $default): string
    {
        $column = $this->identifier((string) env($env, $default));
        $table = $this->usersTable();

        if (!$this->columnExists($table, $column)) {
            throw new RuntimeException("Coluna obrigatoria {$column} nao encontrada na tabela {$table}.");
        }

        return $column;
    }

    private function optionalColumn(string $env, string $default): ?string
    {
        $configured = trim((string) env($env, $default));
        if ($configured === '') {
            return null;
        }

        $column = $this->identifier($configured);
        $table = $this->usersTable();

        if (!$this->columnExists($table, $column)) {
            return null;
        }

        return $column;
    }

    private function columnExists(string $table, string $column): bool
    {
        $sql = 'SELECT 1 FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = :table AND column_name = :column LIMIT 1';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([
            ':table' => $table,
            ':column' => $column,
        ]);

        return (bool) $stmt->fetchColumn();
    }

    private function identifier(string $value): string
    {
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $value)) {
            throw new RuntimeException('Identificador SQL invalido na configuracao.');
        }

        return $value;
    }
}
