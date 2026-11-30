<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use RuntimeException;

final class AdminUserModel
{
    public function listUsers(string $search = '', ?int $imobiliariaId = null): array
    {
        $table = $this->usersTable();
        $idColumn = $this->requiredUsersColumn('ADMIN_USERS_ID_COLUMN', 'IMOB_ID_COLUMN', 'id');
        $nameColumn = $this->optionalUsersColumn('ADMIN_USERS_NAME_COLUMN', 'IMOB_NAME_COLUMN', 'nome');
        $emailColumn = $this->requiredUsersColumn('ADMIN_USERS_EMAIL_COLUMN', 'IMOB_LOGIN_COLUMN', 'email');
        $imobColumn = $this->optionalUsersColumn('ADMIN_USERS_IMOBILIARIA_ID_COLUMN', 'IMOB_COMPANY_ID_COLUMN', 'imobiliaria_id');
        $statusColumn = $this->optionalUsersColumn('ADMIN_USERS_STATUS_COLUMN', 'IMOB_STATUS_COLUMN', '');
        $roleColumn = $this->optionalUsersColumn('ADMIN_USERS_ROLE_COLUMN', 'ADMIN_USERS_ROLE_COLUMN', '');

        $sql = "SELECT * FROM `{$table}` WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $conditions = [];
            if ($nameColumn !== null) {
                $conditions[] = "`{$nameColumn}` LIKE :search";
            }
            $conditions[] = "`{$emailColumn}` LIKE :search";

            $sql .= ' AND (' . implode(' OR ', $conditions) . ')';
            $params[':search'] = '%' . $search . '%';
        }

        if ($imobiliariaId !== null && $imobColumn !== null) {
            $sql .= " AND `{$imobColumn}` = :imobiliaria_id";
            $params[':imobiliaria_id'] = $imobiliariaId;
        }

        $sql .= " ORDER BY `{$idColumn}` DESC";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $imobiliariasById = [];
        foreach ($this->listImobiliarias() as $imobiliaria) {
            $imobiliariasById[(int) $imobiliaria['id']] = (string) $imobiliaria['name'];
        }

        return array_map(function (array $row) use ($idColumn, $nameColumn, $emailColumn, $imobColumn, $statusColumn, $roleColumn, $imobiliariasById): array {
            $imobId = $imobColumn !== null && isset($row[$imobColumn]) ? (int) $row[$imobColumn] : null;

            return [
                'id' => (int) ($row[$idColumn] ?? 0),
                'name' => $nameColumn !== null ? (string) ($row[$nameColumn] ?? '') : '',
                'email' => (string) ($row[$emailColumn] ?? ''),
                'imobiliaria_id' => $imobId,
                'imobiliaria_name' => $imobId !== null ? ($imobiliariasById[$imobId] ?? ('Imobiliária #' . $imobId)) : '-',
                'status' => $statusColumn !== null ? (string) ($row[$statusColumn] ?? '') : '',
                'role' => $roleColumn !== null ? (string) ($row[$roleColumn] ?? '') : '',
            ];
        }, $rows);
    }

    public function listImobiliarias(): array
    {
        $table = $this->identifier((string) env('ADMIN_IMOBILIARIAS_TABLE', 'imobiliarias'));
        $idColumn = $this->identifier((string) env('ADMIN_IMOBILIARIAS_ID_COLUMN', 'id'));
        $nameColumn = $this->identifier((string) env('ADMIN_IMOBILIARIAS_NAME_COLUMN', 'nome_fantasia'));

        if ($this->tableExists($table) && $this->columnExists($table, $idColumn) && $this->columnExists($table, $nameColumn)) {
            // O filtro de tipo só faz sentido quando a tabela de imobiliárias é a própria tabela de usuários.
            $tipoColumn = trim((string) env('ADMIN_TIPO_COLUMN', 'tipo'));
            $where = '';
            if ($tipoColumn !== '') {
                $tipoColumn = $this->identifier($tipoColumn);
                if ($this->columnExists($table, $tipoColumn)) {
                    $where = " WHERE `{$tipoColumn}` <> 'administrador'";
                }
            }
            $sql = "SELECT `{$idColumn}` AS id, `{$nameColumn}` AS name FROM `{$table}`{$where} ORDER BY `{$nameColumn}` ASC";
            $stmt = Database::connection()->query($sql);
            $rows = $stmt->fetchAll();
            if ($rows !== []) {
                return array_map(static fn (array $row): array => [
                    'id' => (int) $row['id'],
                    'name' => (string) $row['name'],
                ], $rows);
            }
        }

        $usersTable = $this->usersTable();
        $imobColumn = $this->optionalUsersColumn('ADMIN_USERS_IMOBILIARIA_ID_COLUMN', 'IMOB_COMPANY_ID_COLUMN', 'imobiliaria_id');
        if ($imobColumn === null) {
            return [];
        }

        $sql = "SELECT DISTINCT `{$imobColumn}` AS id FROM `{$usersTable}` WHERE `{$imobColumn}` IS NOT NULL ORDER BY `{$imobColumn}`";
        $stmt = Database::connection()->query($sql);
        $rows = $stmt->fetchAll();

        return array_map(static fn (array $row): array => [
            'id' => (int) $row['id'],
            'name' => 'Imobiliária #' . (int) $row['id'],
        ], $rows);
    }

    public function findById(int $id): ?array
    {
        $table = $this->usersTable();
        $idColumn = $this->requiredUsersColumn('ADMIN_USERS_ID_COLUMN', 'IMOB_ID_COLUMN', 'id');
        $nameColumn = $this->optionalUsersColumn('ADMIN_USERS_NAME_COLUMN', 'IMOB_NAME_COLUMN', 'nome');
        $emailColumn = $this->requiredUsersColumn('ADMIN_USERS_EMAIL_COLUMN', 'IMOB_LOGIN_COLUMN', 'email');
        $imobColumn = $this->optionalUsersColumn('ADMIN_USERS_IMOBILIARIA_ID_COLUMN', 'IMOB_COMPANY_ID_COLUMN', 'imobiliaria_id');
        $statusColumn = $this->optionalUsersColumn('ADMIN_USERS_STATUS_COLUMN', 'IMOB_STATUS_COLUMN', '');
        $roleColumn = $this->optionalUsersColumn('ADMIN_USERS_ROLE_COLUMN', 'ADMIN_USERS_ROLE_COLUMN', '');

        $sql = "SELECT * FROM `{$table}` WHERE `{$idColumn}` = :id LIMIT 1";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }

        return [
            'id' => (int) ($row[$idColumn] ?? 0),
            'name' => $nameColumn !== null ? (string) ($row[$nameColumn] ?? '') : '',
            'email' => (string) ($row[$emailColumn] ?? ''),
            'imobiliaria_id' => $imobColumn !== null && isset($row[$imobColumn]) ? (int) $row[$imobColumn] : null,
            'status' => $statusColumn !== null ? (string) ($row[$statusColumn] ?? '') : '',
            'role' => $roleColumn !== null ? (string) ($row[$roleColumn] ?? '') : '',
        ];
    }

    public function create(string $name, string $email, string $password, ?int $imobiliariaId): int
    {
        $table = $this->usersTable();
        $nameColumn = $this->optionalUsersColumn('ADMIN_USERS_NAME_COLUMN', 'IMOB_NAME_COLUMN', 'nome');
        $emailColumn = $this->requiredUsersColumn('ADMIN_USERS_EMAIL_COLUMN', 'IMOB_LOGIN_COLUMN', 'email');
        $passwordColumn = $this->requiredUsersColumn('ADMIN_USERS_PASSWORD_COLUMN', 'IMOB_PASSWORD_COLUMN', 'password_hash');
        $imobColumn = $this->optionalUsersColumn('ADMIN_USERS_IMOBILIARIA_ID_COLUMN', 'IMOB_COMPANY_ID_COLUMN', 'imobiliaria_id');
        $roleColumn = $this->optionalUsersColumn('ADMIN_USERS_ROLE_COLUMN', 'ADMIN_USERS_ROLE_COLUMN', '');
        $statusColumn = $this->optionalUsersColumn('ADMIN_USERS_STATUS_COLUMN', 'IMOB_STATUS_COLUMN', '');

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

        if ($imobColumn !== null) {
            $columns[] = "`{$imobColumn}`";
            $placeholders[] = ':imobiliaria_id';
            $params[':imobiliaria_id'] = $imobiliariaId;
        }

        if ($roleColumn !== null) {
            $columns[] = "`{$roleColumn}`";
            $placeholders[] = ':role';
            $params[':role'] = (string) env('ADMIN_USERS_DEFAULT_ROLE', 'imobiliaria');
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

    public function update(int $id, string $name, string $email, ?int $imobiliariaId): void
    {
        $table = $this->usersTable();
        $idColumn = $this->requiredUsersColumn('ADMIN_USERS_ID_COLUMN', 'IMOB_ID_COLUMN', 'id');
        $nameColumn = $this->optionalUsersColumn('ADMIN_USERS_NAME_COLUMN', 'IMOB_NAME_COLUMN', 'nome');
        $emailColumn = $this->requiredUsersColumn('ADMIN_USERS_EMAIL_COLUMN', 'IMOB_LOGIN_COLUMN', 'email');
        $imobColumn = $this->optionalUsersColumn('ADMIN_USERS_IMOBILIARIA_ID_COLUMN', 'IMOB_COMPANY_ID_COLUMN', 'imobiliaria_id');

        $sets = [];
        $params = [':id' => $id];

        if ($nameColumn !== null) {
            $sets[] = "`{$nameColumn}` = :name";
            $params[':name'] = $name;
        }

        $sets[] = "`{$emailColumn}` = :email";
        $params[':email'] = $email;

        if ($imobColumn !== null) {
            $sets[] = "`{$imobColumn}` = :imobiliaria_id";
            $params[':imobiliaria_id'] = $imobiliariaId;
        }

        $sql = "UPDATE `{$table}` SET " . implode(', ', $sets) . " WHERE `{$idColumn}` = :id";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
    }

    public function updatePassword(int $id, string $password): void
    {
        $table = $this->usersTable();
        $idColumn = $this->requiredUsersColumn('ADMIN_USERS_ID_COLUMN', 'IMOB_ID_COLUMN', 'id');
        $passwordColumn = $this->requiredUsersColumn('ADMIN_USERS_PASSWORD_COLUMN', 'IMOB_PASSWORD_COLUMN', 'password_hash');

        $sql = "UPDATE `{$table}` SET `{$passwordColumn}` = :password WHERE `{$idColumn}` = :id";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':password' => $this->encodePassword($password),
        ]);
    }

    public function delete(int $id): void
    {
        $table = $this->usersTable();
        $idColumn = $this->requiredUsersColumn('ADMIN_USERS_ID_COLUMN', 'IMOB_ID_COLUMN', 'id');

        $sql = "DELETE FROM `{$table}` WHERE `{$idColumn}` = :id";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([':id' => $id]);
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

    private function requiredUsersColumn(string $primaryEnv, string $fallbackEnv, string $default): string
    {
        $column = $this->identifier((string) env($primaryEnv, (string) env($fallbackEnv, $default)));
        $table = $this->usersTable();

        if (!$this->columnExists($table, $column)) {
            throw new RuntimeException("Coluna obrigatoria {$column} nao encontrada na tabela {$table}.");
        }

        return $column;
    }

    private function optionalUsersColumn(string $primaryEnv, string $fallbackEnv, string $default): ?string
    {
        $configured = trim((string) env($primaryEnv, (string) env($fallbackEnv, $default)));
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

    private function tableExists(string $table): bool
    {
        $sql = 'SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = :table LIMIT 1';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([':table' => $table]);
        return (bool) $stmt->fetchColumn();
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
