<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ImobiliariaModel;

final class AuthService
{
    public function __construct(
        private readonly ImobiliariaModel $imobiliariaModel = new ImobiliariaModel()
    ) {
    }

    public function attempt(string $login, string $password): bool
    {
        $user = $this->imobiliariaModel->findByLogin($login);
        if (!$user) {
            return false;
        }

        $passwordColumn = (string) env('IMOB_PASSWORD_COLUMN', 'senha');
        $idColumn = (string) env('IMOB_ID_COLUMN', 'id');
        $nameColumn = (string) env('IMOB_NAME_COLUMN', 'nome_fantasia');
        $companyIdColumn = (string) env('IMOB_COMPANY_ID_COLUMN', 'imobiliaria_id');

        $storedPassword = (string) ($user[$passwordColumn] ?? '');
        if (!$this->verifyPassword($password, $storedPassword)) {
            return false;
        }

        $tipo = strtolower(trim((string) ($user['tipo'] ?? '')));
        $instancia = strtolower(trim((string) ($user['instancia'] ?? '')));
        $instancia = preg_replace('/[^a-z0-9_-]+/', '', $instancia) ?? '';

        $_SESSION['auth'] = [
            'id' => $user[$idColumn],
            'name' => $user[$nameColumn] ?? 'Imobiliaria',
            'login' => $login,
            'imobiliaria_id' => $user[$companyIdColumn] ?? null,
            'instancia' => $instancia !== '' ? $instancia : null,
            'tipo' => $tipo,
            'is_admin' => $this->resolveAdminFlag($login, $tipo),
            'logged_at' => date('c'),
        ];

        $this->imobiliariaModel->updateLastLogin((int) $user[$idColumn]);
        return true;
    }

    public function check(): bool
    {
        return isset($_SESSION['auth']['id']);
    }

    public function logout(): void
    {
        unset($_SESSION['auth']);
        session_regenerate_id(true);
    }

    public function user(): ?array
    {
        return $_SESSION['auth'] ?? null;
    }

    private function verifyPassword(string $inputPassword, string $storedPassword): bool
    {
        $mode = strtolower((string) env('IMOB_PASSWORD_MODE', 'password_hash'));

        return match ($mode) {
            'password_hash' => password_verify($inputPassword, $storedPassword),
            'md5' => hash_equals(strtolower($storedPassword), md5($inputPassword)),
            'sha1' => hash_equals(strtolower($storedPassword), sha1($inputPassword)),
            'plain' => hash_equals($storedPassword, $inputPassword),
            default => false,
        };
    }

    /**
     * Um usuário é admin quando é 'administrador' no Certificado (users.tipo)
     * ou quando o e-mail está listado em ADMIN_EMAILS.
     */
    private function resolveAdminFlag(string $login, string $tipo): bool
    {
        if ($tipo === 'administrador') {
            return true;
        }

        return $this->isAdminLogin($login);
    }

    private function isAdminLogin(string $login): bool
    {
        $configured = (string) env('ADMIN_EMAILS', 'lucas@launs.com.br');
        $items = array_filter(array_map(
            static fn (string $value): string => strtolower(trim($value)),
            explode(',', $configured)
        ));

        if ($items === []) {
            return false;
        }

        return in_array(strtolower(trim($login)), $items, true);
    }
}
