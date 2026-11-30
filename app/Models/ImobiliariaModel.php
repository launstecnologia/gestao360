<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class ImobiliariaModel
{
    public function findByLogin(string $login): ?array
    {
        $table = $this->identifier((string) env('IMOB_TABLE', 'imobiliarias'));
        $loginColumn = $this->identifier((string) env('IMOB_LOGIN_COLUMN', 'email'));
        $statusColumn = trim((string) env('IMOB_STATUS_COLUMN', 'status'));
        $activeValue = (string) env('IMOB_ACTIVE_VALUE', 'ativo');

        $sql = "SELECT * FROM `{$table}` WHERE `{$loginColumn}` = :login";
        $params = [':login' => $login];

        if ($statusColumn !== '' && $activeValue !== '') {
            $statusColumn = $this->identifier($statusColumn);
            $sql .= " AND `{$statusColumn}` = :status";
            $params[':status'] = $activeValue;
        }

        $sql .= ' LIMIT 1';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function updateLastLogin(int|string $id): void
    {
        $table = $this->identifier((string) env('IMOB_TABLE', 'imobiliarias'));
        $idColumn = $this->identifier((string) env('IMOB_ID_COLUMN', 'id'));
        $lastLoginColumn = trim((string) env('IMOB_LAST_LOGIN_COLUMN', ''));

        if ($lastLoginColumn === '') {
            return;
        }

        $lastLoginColumn = $this->identifier($lastLoginColumn);
        $sql = "UPDATE `{$table}` SET `{$lastLoginColumn}` = NOW() WHERE `{$idColumn}` = :id";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([':id' => $id]);
    }

    public function updatePasswordById(int|string $id, string $plainPassword): void
    {
        $table = $this->identifier((string) env('IMOB_TABLE', 'imobiliarias'));
        $idColumn = $this->identifier((string) env('IMOB_ID_COLUMN', 'id'));
        $passwordColumn = $this->identifier((string) env('IMOB_PASSWORD_COLUMN', 'senha'));
        $mode = strtolower((string) env('IMOB_PASSWORD_MODE', 'password_hash'));

        $passwordValue = match ($mode) {
            'password_hash' => password_hash($plainPassword, PASSWORD_BCRYPT),
            'md5' => md5($plainPassword),
            'sha1' => sha1($plainPassword),
            'plain' => $plainPassword,
            default => throw new \RuntimeException('Modo de senha inválido para atualização.'),
        };

        $sql = "UPDATE `{$table}` SET `{$passwordColumn}` = :password WHERE `{$idColumn}` = :id";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([
            ':password' => $passwordValue,
            ':id' => $id,
        ]);
    }

    private function identifier(string $value): string
    {
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $value)) {
            throw new \InvalidArgumentException('Identificador SQL invalido na configuracao.');
        }

        return $value;
    }
}
