<?php

declare(strict_types=1);

/**
 * Cria a tabela portal_comunicacoes se ainda não existir.
 * Uso (na raiz do site): php database/run_migration_portal_comunicacoes.php
 */

use App\Core\Database;
use App\Core\Env;

$basePath = dirname(__DIR__);
require_once $basePath . '/app/Core/helpers.php';
require_once $basePath . '/app/Core/autoload.php';

Env::load($basePath . '/.env');

$sql = file_get_contents($basePath . '/database/migrations/add_portal_comunicacoes.sql');
if ($sql === false) {
    fwrite(STDERR, 'Não foi possível ler a migration SQL.' . PHP_EOL);
    exit(1);
}

try {
    $pdo = Database::connection();
    $exists = $pdo->prepare(
        'SELECT 1 FROM information_schema.tables
         WHERE table_schema = DATABASE() AND table_name = :table
         LIMIT 1'
    );
    $exists->execute([':table' => 'portal_comunicacoes']);
    if ($exists->fetchColumn()) {
        echo 'SKIP: tabela portal_comunicacoes já existe.' . PHP_EOL;
        echo 'Migração concluída.' . PHP_EOL;
        exit(0);
    }

    $pdo->exec($sql);
    echo 'OK: tabela portal_comunicacoes criada.' . PHP_EOL;
    echo 'Migração concluída.' . PHP_EOL;
} catch (Throwable $e) {
    fwrite(STDERR, 'Erro: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}
