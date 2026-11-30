<?php

declare(strict_types=1);

/**
 * Cria colunas do BI (fatura incêndio + M.O. Assist 360) se ainda não existirem.
 * Uso (na raiz do site): php database/run_migration_bi_dash_geral.php
 */

use App\Core\Database;
use App\Core\Env;

$basePath = dirname(__DIR__);
require_once $basePath . '/app/Core/helpers.php';
require_once $basePath . '/app/Core/autoload.php';

Env::load($basePath . '/.env');

$columns = [
    'valor_mo_custeado' => 'DECIMAL(12,2) NULL',
    'valor_fatura_atual' => 'DECIMAL(14,2) NULL',
    'percentual_repasse' => 'DECIMAL(5,2) NULL',
];

try {
    $pdo = Database::connection();
} catch (Throwable $e) {
    fwrite(STDERR, 'Erro ao conectar: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$exists = $pdo->prepare(
    'SELECT 1 FROM information_schema.columns
     WHERE table_schema = DATABASE() AND table_name = :table AND column_name = :column
     LIMIT 1'
);

foreach ($columns as $column => $definition) {
    $exists->execute([':table' => 'imobiliaria_kpis', ':column' => $column]);
    if ($exists->fetchColumn()) {
        echo "SKIP: coluna {$column} já existe." . PHP_EOL;
        continue;
    }

    $pdo->exec("ALTER TABLE imobiliaria_kpis ADD COLUMN `{$column}` {$definition}");
    echo "OK: coluna {$column} criada." . PHP_EOL;
}

echo 'Migração concluída.' . PHP_EOL;
