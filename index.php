<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\AdminUserController;
use App\Controllers\AdminAdministradorController;
use App\Controllers\AdminKpiController;
use App\Controllers\CalculadoraController;
use App\Controllers\AdminPlanilhaController;
use App\Controllers\AdminComunicacaoController;
use App\Controllers\AdminSinistroController;
use App\Controllers\AdminSolucaoController;
use App\Controllers\AdminGarantiaController;
use App\Controllers\AdminMidiaController;
use App\Controllers\ComunicacaoController;
use App\Controllers\DashboardController;
use App\Controllers\GarantiaController;
use App\Controllers\MidiaController;
use App\Controllers\SinistroController;
use App\Controllers\SolucaoController;
use App\Core\App;
use App\Core\Env;
use App\Core\Router;

require_once __DIR__ . '/app/Core/helpers.php';
require_once __DIR__ . '/app/Core/autoload.php';

Env::load(__DIR__ . '/.env');
date_default_timezone_set(env('APP_TIMEZONE', 'America/Sao_Paulo'));

App::bootstrap();

$router = new Router();

$router->get('/', [AuthController::class, 'showLogin']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/forgot-password', [AuthController::class, 'showForgotPassword']);
$router->post('/forgot-password', [AuthController::class, 'sendResetLink']);
$router->get('/reset-password', [AuthController::class, 'showResetPassword']);
$router->post('/reset-password', [AuthController::class, 'resetPassword']);

$router->get('/dashboard', [DashboardController::class, 'index']);
$router->get('/dashboard/bi', [DashboardController::class, 'bi']);
$router->get('/dashboard/beneficios', [DashboardController::class, 'beneficios']);
$router->get('/dashboard/comunicacoes', [ComunicacaoController::class, 'index']);
$router->get('/dashboard/comunicacoes/arquivo', [ComunicacaoController::class, 'download']);
$router->get('/dashboard/sinistros', [SinistroController::class, 'index']);
$router->get('/dashboard/sinistros/arquivo', [SinistroController::class, 'arquivo']);
$router->get('/dashboard/solucoes', [SolucaoController::class, 'index']);
$router->get('/dashboard/solucoes/arquivo', [SolucaoController::class, 'arquivo']);
$router->get('/dashboard/solucoes/imagem', [SolucaoController::class, 'imagem']);
$router->get('/dashboard/midia', [MidiaController::class, 'show']);
$router->get('/dashboard/garantias', [GarantiaController::class, 'index']);
$router->get('/dashboard/assistencia', [DashboardController::class, 'assistencia']);
$router->get('/dashboard/sem-aceitacao', [DashboardController::class, 'semAceitacao']);
$router->get('/dashboard/kpis', [DashboardController::class, 'legacyKpisRedirect']);
$router->get('/sso/start', [DashboardController::class, 'startSso']);

$router->post('/admin/midia', [AdminMidiaController::class, 'store']);

$router->get('/admin/users', [AdminUserController::class, 'index']);
$router->get('/admin/users/create', [AdminUserController::class, 'create']);
$router->post('/admin/users/create', [AdminUserController::class, 'store']);
$router->get('/admin/users/edit', [AdminUserController::class, 'edit']);
$router->post('/admin/users/edit', [AdminUserController::class, 'update']);
$router->post('/admin/users/password', [AdminUserController::class, 'updatePassword']);
$router->post('/admin/users/delete', [AdminUserController::class, 'delete']);

$router->get('/admin/admins', [AdminAdministradorController::class, 'index']);
$router->get('/admin/admins/create', [AdminAdministradorController::class, 'create']);
$router->post('/admin/admins/create', [AdminAdministradorController::class, 'store']);
$router->get('/admin/admins/edit', [AdminAdministradorController::class, 'edit']);
$router->post('/admin/admins/edit', [AdminAdministradorController::class, 'update']);
$router->post('/admin/admins/password', [AdminAdministradorController::class, 'updatePassword']);
$router->post('/admin/admins/delete', [AdminAdministradorController::class, 'delete']);

$router->get('/admin/bi', [AdminKpiController::class, 'index']);
$router->get('/admin/simulacao', [AdminKpiController::class, 'simulacao']);
$router->get('/admin/calculadora', [AdminKpiController::class, 'calculadora']);
$router->get('/simular', [AdminKpiController::class, 'calculadoraIntro']);
$router->get('/calculadora/publica', [CalculadoraController::class, 'publica']);
$router->post('/calculadora/registrar', [CalculadoraController::class, 'registrar']);
$router->get('/admin/calculadora/registros', [CalculadoraController::class, 'registros']);
$router->get('/admin/calculadora/proposta', [CalculadoraController::class, 'proposta']);
$router->post('/admin/calculadora/links/criar', [CalculadoraController::class, 'criarLink']);
$router->post('/admin/calculadora/links/ativo', [CalculadoraController::class, 'alternarLink']);
$router->get('/admin/enquadramento', [AdminKpiController::class, 'enquadramento']);
$router->get('/admin/enquadramento/conteudo', [AdminKpiController::class, 'enquadramentoConteudo']);
$router->get('/admin/bi/edit', [AdminKpiController::class, 'edit']);
$router->post('/admin/bi/edit', [AdminKpiController::class, 'update']);
$router->post('/admin/bi/assist', [AdminKpiController::class, 'updateAssist']);
$router->post('/admin/bi/fatura', [AdminKpiController::class, 'updateFatura']);
$router->post('/admin/bi/delete-month', [AdminKpiController::class, 'deleteMonth']);
$router->post('/admin/bi/sync-solicitacoes', [AdminKpiController::class, 'syncSolicitacoes']);
$router->get('/admin/bi/importar', [AdminPlanilhaController::class, 'form']);
$router->post('/admin/bi/importar', [AdminPlanilhaController::class, 'store']);
$router->post('/admin/bi/importar/reverter', [AdminPlanilhaController::class, 'reverter']);
$router->get('/admin/bi/importar/modelo', [AdminPlanilhaController::class, 'modelo']);
$router->post('/api/planilha', [AdminPlanilhaController::class, 'api']);

$router->get('/admin/kpis', [AdminKpiController::class, 'legacyIndexRedirect']);
$router->get('/admin/kpis/edit', [AdminKpiController::class, 'legacyEditRedirect']);
$router->post('/admin/kpis/edit', [AdminKpiController::class, 'update']);
$router->post('/admin/kpis/sync-solicitacoes', [AdminKpiController::class, 'syncSolicitacoes']);

$router->get('/admin/comunicacoes', [AdminComunicacaoController::class, 'index']);
$router->get('/admin/comunicacoes/create', [AdminComunicacaoController::class, 'create']);
$router->post('/admin/comunicacoes/create', [AdminComunicacaoController::class, 'store']);
$router->get('/admin/comunicacoes/lote', [AdminComunicacaoController::class, 'lote']);
$router->post('/admin/comunicacoes/lote', [AdminComunicacaoController::class, 'storeLote']);
$router->get('/admin/comunicacoes/edit', [AdminComunicacaoController::class, 'edit']);
$router->post('/admin/comunicacoes/edit', [AdminComunicacaoController::class, 'update']);
$router->post('/admin/comunicacoes/delete', [AdminComunicacaoController::class, 'delete']);

$router->get('/admin/sinistros', [AdminSinistroController::class, 'index']);
$router->get('/admin/sinistros/form', [AdminSinistroController::class, 'form']);
$router->post('/admin/sinistros/store', [AdminSinistroController::class, 'store']);
$router->post('/admin/sinistros/delete', [AdminSinistroController::class, 'delete']);
$router->post('/admin/sinistros/orientacao', [AdminSinistroController::class, 'orientacao']);
$router->post('/admin/sinistros/orientacao/nova', [AdminSinistroController::class, 'novaOrientacao']);
$router->post('/admin/sinistros/orientacao/delete', [AdminSinistroController::class, 'deleteOrientacao']);
$router->post('/admin/sinistros/pagina', [AdminSinistroController::class, 'pagina']);
$router->post('/admin/sinistros/modulo', [AdminSinistroController::class, 'modulo']);
$router->post('/admin/sinistros/modulo/delete', [AdminSinistroController::class, 'deleteModulo']);

$router->get('/admin/solucoes', [AdminSolucaoController::class, 'index']);
$router->get('/admin/solucoes/create', [AdminSolucaoController::class, 'form']);
$router->get('/admin/solucoes/edit', [AdminSolucaoController::class, 'form']);
$router->post('/admin/solucoes/store', [AdminSolucaoController::class, 'store']);
$router->post('/admin/solucoes/delete', [AdminSolucaoController::class, 'delete']);

$router->get('/admin/garantias', [AdminGarantiaController::class, 'index']);
$router->get('/admin/garantias/form', [AdminGarantiaController::class, 'form']);
$router->post('/admin/garantias/store', [AdminGarantiaController::class, 'store']);
$router->post('/admin/garantias/delete', [AdminGarantiaController::class, 'delete']);
$router->post('/admin/garantias/contratos', [AdminGarantiaController::class, 'storeContrato']);
$router->post('/admin/garantias/contratos/delete', [AdminGarantiaController::class, 'deleteContrato']);

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
