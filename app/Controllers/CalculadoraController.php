<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\CalculadoraModel;
use App\Services\AuthService;
use Throwable;

/**
 * Calculadora por link público (sem login) e registros das simulações enviadas por ele.
 */
final class CalculadoraController extends Controller
{
    private const MAX_BYTES_REGISTRO = 1100000;
    private const MAX_BYTES_PROPOSTA = 1000000;

    public function __construct(
        private readonly AuthService $authService = new AuthService(),
        private readonly CalculadoraModel $model = new CalculadoraModel(),
    ) {
    }

    /** GET /calculadora/publica?token=... — só a calculadora, sem login. */
    public function publica(): void
    {
        $token = (string) ($_GET['token'] ?? '');
        $link = $this->resolverLink($token);
        if ($link === null) {
            http_response_code(404);
            echo 'Página não encontrada.';
            return;
        }

        header('Cache-Control: no-store, max-age=0');
        header('X-Robots-Tag: noindex, nofollow');

        $this->view('admin/kpis/calculadora', [
            'authUser' => null,
            'publico' => true,
            'publicoToken' => $token,
        ]);
    }

    /** POST /calculadora/registrar — recebe a simulação (JSON) de um link público. */
    public function registrar(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');

        $raw = file_get_contents('php://input') ?: '';
        if (strlen($raw) > self::MAX_BYTES_REGISTRO) {
            $this->json(413, ['ok' => false, 'erro' => 'Registro grande demais.']);
            return;
        }

        $body = json_decode($raw, true);
        if (!is_array($body)) {
            $this->json(400, ['ok' => false, 'erro' => 'Dados inválidos.']);
            return;
        }

        $link = $this->resolverLink((string) ($body['token'] ?? ''));
        if ($link === null) {
            $this->json(404, ['ok' => false, 'erro' => 'Link inválido ou desativado.']);
            return;
        }

        $simUuid = (string) ($body['sim_uuid'] ?? '');
        if (preg_match('/^[A-Za-z0-9_-]{1,64}$/', $simUuid) !== 1) {
            $this->json(400, ['ok' => false, 'erro' => 'Identificador da simulação inválido.']);
            return;
        }

        $payload = $body['payload'] ?? null;
        if (!is_array($payload)) {
            $this->json(400, ['ok' => false, 'erro' => 'Simulação sem dados.']);
            return;
        }

        $fields = is_array($payload['fields'] ?? null) ? $payload['fields'] : [];
        $imobiliaria = trim(mb_substr((string) ($fields['agency'] ?? ''), 0, 190));

        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false) {
            $this->json(400, ['ok' => false, 'erro' => 'Simulação inválida.']);
            return;
        }

        // Proposta gerada ("Gerar proposta"), enviada junto com a simulação.
        $proposta = $body['proposta_html'] ?? null;
        if ($proposta !== null && (!is_string($proposta) || strlen($proposta) > self::MAX_BYTES_PROPOSTA)) {
            $this->json(413, ['ok' => false, 'erro' => 'Proposta inválida ou grande demais.']);
            return;
        }

        try {
            $this->model->salvarRegistro(
                (int) $link['id'],
                $simUuid,
                $imobiliaria !== '' ? $imobiliaria : null,
                $json,
                $this->ip(),
                $_SERVER['HTTP_USER_AGENT'] ?? null,
            );
            if (is_string($proposta) && $proposta !== '') {
                $this->model->salvarProposta((int) $link['id'], $simUuid, $proposta);
            }
        } catch (Throwable $exception) {
            app_log('calculadora.registrar_failed', ['error' => $exception->getMessage()]);
            $this->json(500, ['ok' => false, 'erro' => 'Não foi possível gravar agora.']);
            return;
        }

        $this->json(200, ['ok' => true]);
    }

    /** GET /admin/calculadora/proposta?id=N — abre a proposta guardada, sem executar scripts. */
    public function proposta(): void
    {
        $this->ensureAdmin();

        $html = null;
        try {
            $html = $this->model->buscarProposta((int) ($_GET['id'] ?? 0));
        } catch (Throwable $exception) {
            app_log('calculadora.proposta_failed', ['error' => $exception->getMessage()]);
        }

        if ($html === null) {
            http_response_code(404);
            echo 'Proposta não encontrada.';
            return;
        }

        header('Content-Type: text/html; charset=utf-8');
        header('Content-Security-Policy: sandbox');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: no-store');
        echo $html;
    }

    /** GET /admin/calculadora/registros — links e simulações recebidas. */
    public function registros(): void
    {
        $this->ensureAdmin();

        $linkSel = (int) ($_GET['link'] ?? -1);
        $registros = [];
        $erro = null;
        try {
            $links = $this->model->listarLinks();
            if ($linkSel === CalculadoraModel::LINK_GERAL || $linkSel > 0) {
                $registros = $this->model->listarRegistros($linkSel);
            }
        } catch (Throwable $exception) {
            app_log('calculadora.registros_failed', ['error' => $exception->getMessage()]);
            $links = [];
            $erro = 'Não foi possível carregar os registros. Rode a migração database/run_migration_calculadora_registros.php.';
        }

        $this->view('admin/calculadora/registros', [
            'authUser' => $this->authService->user(),
            'links' => $links,
            'linkSel' => $linkSel,
            'registros' => $registros,
            'csrf' => $_SESSION['_csrf'] ?? '',
            'erro' => $erro,
            'success' => $_SESSION['flash_success'] ?? null,
            'error' => $_SESSION['flash_error'] ?? null,
        ]);

        unset($_SESSION['flash_success'], $_SESSION['flash_error']);
    }

    /** POST /admin/calculadora/links/criar */
    public function criarLink(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();

        $nome = trim(mb_substr((string) ($_POST['nome'] ?? ''), 0, 160));
        if (mb_strlen($nome) < 2) {
            $_SESSION['flash_error'] = 'Informe o nome da imobiliária (mínimo 2 letras).';
            redirect('/admin/calculadora/registros');
        }

        try {
            $criado = $this->model->criarLink($nome);
            $_SESSION['flash_success'] = 'Link criado para ' . $nome . '.';
            redirect('/admin/calculadora/registros?link=' . $criado['id']);
        } catch (Throwable $exception) {
            app_log('calculadora.criar_link_failed', ['error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = 'Não foi possível criar o link agora.';
            redirect('/admin/calculadora/registros');
        }
    }

    /** POST /admin/calculadora/links/ativo — liga ou desliga um link. */
    public function alternarLink(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $ativo = ($_POST['ativo'] ?? '') === '1';
        if ($id > 0) {
            $this->model->definirAtivo($id, $ativo);
            $_SESSION['flash_success'] = $ativo ? 'Link ativado.' : 'Link desativado: quem tiver o endereço não consegue mais usar.';
        }
        redirect('/admin/calculadora/registros?link=' . $id);
    }

    /** Link geral (.env) ou link cadastrado e ativo. Null = não aceito. */
    private function resolverLink(string $token): ?array
    {
        if ($token === '') {
            return null;
        }

        $geral = trim((string) env('CALCULADORA_PUBLIC_TOKEN', ''));
        if ($geral !== '' && hash_equals($geral, $token)) {
            return ['id' => CalculadoraModel::LINK_GERAL, 'nome' => 'Link geral', 'ativo' => 1];
        }

        try {
            $link = $this->model->findLinkByToken($token);
        } catch (Throwable $exception) {
            app_log('calculadora.resolver_failed', ['error' => $exception->getMessage()]);
            return null;
        }

        return ($link !== null && $link['ativo'] === 1) ? $link : null;
    }

    private function json(int $status, array $dados): void
    {
        http_response_code($status);
        echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    }

    private function ip(): ?string
    {
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
        return $ip !== '' ? mb_substr($ip, 0, 45) : null;
    }

    private function ensureAdmin(): void
    {
        $user = $this->authService->user();
        if (!$this->authService->check() || !($user['is_admin'] ?? false)) {
            http_response_code(403);
            echo 'Acesso negado.';
            exit;
        }
    }

    private function ensureCsrf(): void
    {
        if (!$this->csrfIsValid($_POST['_csrf'] ?? null)) {
            http_response_code(419);
            echo 'CSRF inválido';
            exit;
        }
    }
}
