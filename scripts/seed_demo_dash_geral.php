<?php

declare(strict_types=1);

/**
 * Aplica os números do DASH GERAL KSS (01.09.2026) na imobiliária Demo (id=1).
 *
 * Uso: php scripts/seed_demo_dash_geral.php
 */

use App\Core\Env;
use App\Models\KpiModel;

require_once dirname(__DIR__) . '/app/Core/helpers.php';
require_once dirname(__DIR__) . '/app/Core/autoload.php';

Env::load(dirname(__DIR__) . '/.env');
date_default_timezone_set(env('APP_TIMEZONE', 'America/Sao_Paulo'));

$imobiliariaId = 1;
$refMonth = '2026-09';

$metrics = [
    'imoveis_ativos' => 1000,
    'apolice_particular' => 50,
    'seguro_kss' => 750,
    'seguros_convencionais' => 50,
    'cobertura_especial_temporaria' => 100,
    'sem_aceitacao_total' => 50,
    'sem_aceitacao_comercial' => 40,
    'sem_aceitacao_residencial' => 10,
    'formalizados_imobiliaria' => 50,
    'comunicacao_alto_risco' => 50,
    'contratos_ksi_sem_amparo' => 0,
    'contratos_ksi_cobertura_definitiva' => 0,
    'garantia_porto' => 300,
    'garantia_pottencial' => 200,
    'garantia_too' => 100,
    'garantia_credaluga' => 80,
    'garantia_capitalizacao' => 50,
    'variacao_mes_anterior' => null,
    'solicitacoes_ref_month' => $refMonth,
    'solicitacoes_concluidas' => 30,
    'solicitacoes_em_aberto' => 15,
    'solicitacoes_canceladas' => 0,
];

$model = new KpiModel();
$model->upsert($imobiliariaId, $metrics, 0);
$model->upsertMonth($imobiliariaId, [
    'ref_month' => $refMonth,
    'imoveis_ativos' => 1000,
    'solicitacoes_concluidas' => 30,
    'solicitacoes_em_aberto' => 15,
    'solicitacoes_canceladas' => 0,
]);

fwrite(STDOUT, "DASH GERAL demo (imobiliaria_id={$imobiliariaId}, {$refMonth}) atualizado.\n");
