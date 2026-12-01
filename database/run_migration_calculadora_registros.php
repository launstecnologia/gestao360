<?php

declare(strict_types=1);

/**
 * Cria as tabelas calculadora_links e calculadora_registros (se ainda não existirem).
 * Uso (na raiz do site): php database/run_migration_calculadora_registros.php
 */

use App\Core\Database;
use App\Core\Env;

$basePath = dirname(__DIR__);
require_once $basePath . '/app/Core/helpers.php';
require_once $basePath . '/app/Core/autoload.php';

Env::load($basePath . '/.env');

$sql = file_get_contents($basePath . '/database/migrations/add_calculadora_links_registros.sql');
if ($sql === false) {
    fwrite(STDERR, 'Não foi possível ler a migration SQL.' . PHP_EOL);
    exit(1);
}

try {
    $pdo = Database::connection();
    $pdo->exec($sql);
    echo 'OK: tabelas calculadora_links e calculadora_registros prontas.' . PHP_EOL;
    echo 'Migração concluída.' . PHP_EOL;
} catch (Throwable $e) {
    fwrite(STDERR, 'Erro: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}
