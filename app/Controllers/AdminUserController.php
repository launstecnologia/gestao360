<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\AdminUserModel;
use App\Services\AuthService;
use Throwable;

final class AdminUserController extends Controller
{
    public function __construct(
        private readonly AuthService $authService = new AuthService(),
        private readonly AdminUserModel $adminUserModel = new AdminUserModel(),
    ) {
    }

    public function index(): void
    {
        $this->ensureAdmin();

        $search = trim((string) ($_GET['q'] ?? ''));
        $imobiliariaIdRaw = trim((string) ($_GET['imobiliaria_id'] ?? ''));
        $imobiliariaId = $imobiliariaIdRaw !== '' ? (int) $imobiliariaIdRaw : null;

        try {
            $users = $this->adminUserModel->listUsers($search, $imobiliariaId);
            $imobiliarias = $this->adminUserModel->listImobiliarias();
        } catch (Throwable $exception) {
            app_log('admin.users.index_failed', ['error' => $exception->getMessage()]);
            $users = [];
            $imobiliarias = [];
            $_SESSION['flash_error'] = env('APP_DEBUG', false)
                ? 'Falha ao carregar usuários: ' . $exception->getMessage()
                : 'Não foi possível carregar os usuários agora.';
        }

        $this->view('admin/users/index', [
            'authUser' => $this->authService->user(),
            'users' => $users,
            'imobiliarias' => $imobiliarias,
            'search' => $search,
            'imobiliariaId' => $imobiliariaId,
            'error' => $_SESSION['flash_error'] ?? null,
            'success' => $_SESSION['flash_success'] ?? null,
        ]);

        unset($_SESSION['flash_error'], $_SESSION['flash_success']);
    }

    public function create(): void
    {
        $this->ensureAdmin();

        $this->view('admin/users/form', [
            'authUser' => $this->authService->user(),
            'mode' => 'create',
            'record' => null,
            'imobiliarias' => $this->adminUserModel->listImobiliarias(),
            'error' => $_SESSION['flash_error'] ?? null,
            'success' => $_SESSION['flash_success'] ?? null,
        ]);

        unset($_SESSION['flash_error'], $_SESSION['flash_success']);
    }

    public function store(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $imobiliariaId = $this->nullableInt($_POST['imobiliaria_id'] ?? null);

        if ($email === '' || $password === '') {
            $_SESSION['flash_error'] = 'Preencha e-mail e senha.';
            redirect('/admin/users/create');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash_error'] = 'Informe um e-mail válido.';
            redirect('/admin/users/create');
        }

        if (strlen($password) < 6) {
            $_SESSION['flash_error'] = 'A senha deve ter pelo menos 6 caracteres.';
            redirect('/admin/users/create');
        }

        try {
            $this->adminUserModel->create($name, $email, $password, $imobiliariaId);
            $_SESSION['flash_success'] = 'Usuário criado com sucesso.';
            redirect('/admin/users');
        } catch (Throwable $exception) {
            app_log('admin.users.create_failed', ['email' => $email, 'error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = env('APP_DEBUG', false)
                ? 'Falha ao criar usuário: ' . $exception->getMessage()
                : 'Não foi possível criar o usuário agora.';
            redirect('/admin/users/create');
        }
    }

    public function edit(): void
    {
        $this->ensureAdmin();

        $id = (int) ($_GET['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['flash_error'] = 'Usuário inválido.';
            redirect('/admin/users');
        }

        $record = $this->adminUserModel->findById($id);
        if ($record === null) {
            $_SESSION['flash_error'] = 'Usuário não encontrado.';
            redirect('/admin/users');
        }

        $this->view('admin/users/form', [
            'authUser' => $this->authService->user(),
            'mode' => 'edit',
            'record' => $record,
            'imobiliarias' => $this->adminUserModel->listImobiliarias(),
            'error' => $_SESSION['flash_error'] ?? null,
            'success' => $_SESSION['flash_success'] ?? null,
        ]);

        unset($_SESSION['flash_error'], $_SESSION['flash_success']);
    }

    public function update(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $imobiliariaId = $this->nullableInt($_POST['imobiliaria_id'] ?? null);

        if ($id <= 0 || $email === '') {
            $_SESSION['flash_error'] = 'Dados inválidos para atualizar usuário.';
            redirect('/admin/users');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash_error'] = 'Informe um e-mail válido.';
            redirect('/admin/users/edit?id=' . $id);
        }

        try {
            $this->adminUserModel->update($id, $name, $email, $imobiliariaId);
            $_SESSION['flash_success'] = 'Usuário atualizado com sucesso.';
            redirect('/admin/users/edit?id=' . $id);
        } catch (Throwable $exception) {
            app_log('admin.users.update_failed', ['id' => $id, 'error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = env('APP_DEBUG', false)
                ? 'Falha ao atualizar usuário: ' . $exception->getMessage()
                : 'Não foi possível atualizar o usuário agora.';
            redirect('/admin/users/edit?id=' . $id);
        }
    }

    public function updatePassword(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['password_confirmation'] ?? '');

        if ($id <= 0 || $password === '' || $confirm === '') {
            $_SESSION['flash_error'] = 'Informe a nova senha e a confirmação.';
            redirect('/admin/users/edit?id=' . $id);
        }

        if (strlen($password) < 6) {
            $_SESSION['flash_error'] = 'A senha deve ter pelo menos 6 caracteres.';
            redirect('/admin/users/edit?id=' . $id);
        }

        if (!hash_equals($password, $confirm)) {
            $_SESSION['flash_error'] = 'A confirmação de senha não confere.';
            redirect('/admin/users/edit?id=' . $id);
        }

        try {
            $this->adminUserModel->updatePassword($id, $password);
            $_SESSION['flash_success'] = 'Senha atualizada com sucesso.';
            redirect('/admin/users/edit?id=' . $id);
        } catch (Throwable $exception) {
            app_log('admin.users.update_password_failed', ['id' => $id, 'error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = env('APP_DEBUG', false)
                ? 'Falha ao atualizar senha: ' . $exception->getMessage()
                : 'Não foi possível atualizar a senha agora.';
            redirect('/admin/users/edit?id=' . $id);
        }
    }

    public function delete(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['flash_error'] = 'Usuário inválido para exclusão.';
            redirect('/admin/users');
        }

        $authUser = $this->authService->user();
        if ((int) ($authUser['id'] ?? 0) === $id) {
            $_SESSION['flash_error'] = 'Não é permitido excluir o próprio usuário.';
            redirect('/admin/users');
        }

        try {
            $this->adminUserModel->delete($id);
            $_SESSION['flash_success'] = 'Usuário excluído com sucesso.';
        } catch (Throwable $exception) {
            app_log('admin.users.delete_failed', ['id' => $id, 'error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = env('APP_DEBUG', false)
                ? 'Falha ao excluir usuário: ' . $exception->getMessage()
                : 'Não foi possível excluir o usuário agora.';
        }

        redirect('/admin/users');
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

    private function nullableInt(mixed $value): ?int
    {
        if ($value === null) {
            return null;
        }

        $stringValue = trim((string) $value);
        if ($stringValue === '') {
            return null;
        }

        $intValue = (int) $stringValue;
        return $intValue > 0 ? $intValue : null;
    }
}

