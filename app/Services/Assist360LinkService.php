<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use PDO;
use Throwable;

final class Assist360LinkService
{
    /**
     * Link público para o inquilino pedir assistência na imobiliária logada.
     *
     * @param array<string, mixed> $user
     */
    public function tenantSolicitarUrl(array $user): ?string
    {
        $instancia = $this->instancia($user);
        if ($instancia === null) {
            return null;
        }

        $base = rtrim((string) env('ASSIST360_PUBLIC_URL', 'https://assist360.ksssolucoes.com.br'), '/');
        if ($base === '') {
            return null;
        }

        return $base . '/' . rawurlencode($instancia);
    }

    /**
     * @param array<string, mixed> $user
     */
    public function instancia(array $user): ?string
    {
        $fromSession = $this->sanitizeInstancia((string) ($user['instancia'] ?? ''));
        if ($fromSession !== null) {
            return $fromSession;
        }

        $imobiliariaId = (int) ($user['imobiliaria_id'] ?? 0);
        $userId = (int) ($user['id'] ?? 0);

        foreach (array_unique(array_filter([$imobiliariaId, $userId])) as $id) {
            $fromDb = $this->lookupInstancia((int) $id);
            if ($fromDb !== null) {
                return $fromDb;
            }
        }

        if (!empty($user['is_admin']) && $imobiliariaId <= 0) {
            return null;
        }

        return $this->slugify((string) ($user['name'] ?? ''));
    }

    public function lookupInstancia(int $id): ?string
    {
        if ($id <= 0) {
            return null;
        }

        try {
            $table = $this->identifier((string) env('IMOB_TABLE', 'imobiliarias'));
            $idColumn = $this->identifier((string) env('IMOB_ID_COLUMN', 'id'));
            $pdo = Database::connection();
            $this->ensureInstanciaColumn($pdo, $table);
            if (!$this->columnExists($pdo, $table, 'instancia')) {
                return null;
            }

            $stmt = $pdo->prepare("SELECT `instancia` FROM `{$table}` WHERE `{$idColumn}` = :id LIMIT 1");
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $found = is_array($row) ? $this->sanitizeInstancia((string) ($row['instancia'] ?? '')) : null;
            if ($found !== null) {
                return $found;
            }

            $companyColumn = $this->identifier((string) env('IMOB_COMPANY_ID_COLUMN', 'imobiliaria_id'));
            if ($companyColumn !== $idColumn && $this->columnExists($pdo, $table, $companyColumn)) {
                $stmt = $pdo->prepare(
                    "SELECT `instancia` FROM `{$table}` WHERE `{$companyColumn}` = :id LIMIT 1"
                );
                $stmt->execute([':id' => $id]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                if (is_array($row)) {
                    return $this->sanitizeInstancia((string) ($row['instancia'] ?? ''));
                }
            }

            return null;
        } catch (Throwable) {
            return null;
        }
    }

    public function sanitizeInstancia(string $value): ?string
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9_-]+/', '', $value) ?? '';

        return $value !== '' ? $value : null;
    }

    private function slugify(string $name): ?string
    {
        $name = trim($name);
        if ($name === '') {
            return null;
        }

        $ascii = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $name);
        if (is_string($ascii) && $ascii !== '') {
            $name = $ascii;
        }

        $name = strtolower($name);
        $name = str_replace([' imoveis', ' imóveis', ' imobiliaria', ' imobiliária'], 'imobiliaria', $name);
        $slug = preg_replace('/[^a-z0-9]+/', '', $name) ?? '';

        return $slug !== '' ? $slug : null;
    }

    private function ensureInstanciaColumn(PDO $pdo, string $table): void
    {
        if ($this->columnExists($pdo, $table, 'instancia')) {
            return;
        }

        try {
            $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `instancia` VARCHAR(100) NULL");
        } catch (Throwable) {
            // Sem permissão de ALTER: segue com slug do nome.
        }
    }

    private function columnExists(PDO $pdo, string $table, string $column): bool
    {
        $stmt = $pdo->prepare(
            'SELECT 1 FROM information_schema.columns
             WHERE table_schema = DATABASE() AND table_name = :table AND column_name = :column
             LIMIT 1'
        );
        $stmt->execute([':table' => $table, ':column' => $column]);

        return (bool) $stmt->fetchColumn();
    }

    private function identifier(string $value): string
    {
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $value)) {
            return 'imobiliarias';
        }

        return $value;
    }
}
