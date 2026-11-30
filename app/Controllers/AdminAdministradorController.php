<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\AdministradorModel;
use App\Services\AuthService;
use Throwable;

final class AdminAdministradorController extends Controller
{
    public function __construct(
        private readonly AuthService $authService = new AuthService(),
        private readonly AdministradorModel $administradorModel = new AdministradorModel(),
    ) {
    }

    public function index(): void
    {
        $this->ensureAdmin();

        $search = trim((string) ($_GET['q'] ?? ''));

        try {
            $admins = $this->administradorModel->listAdmins($search);
        } catch (Throwable $exception) {
            app_log('admin.admins.index_failed', ['error' => $exception->getMessage()]);
            $admins = [];
            $_SESSION['flash_error'] = env('APP_DEBUG', false)
                ? 'Falha ao carregar administradores: ' . $exception->getMessage()
                : 'Não foi possível carregar os administradores agora.';
        }

        $this->view('admin/admins/index', [
            'authUser' => $this->authService->user(),
            'admins' => $admins,
            'search' => $search,
            'error' => $_SESSION['flash_error'] ?? null,
            'success' => $_SESSION['flash_success'] ?? null,
        ]);

        unset($_SESSION['flash_error'], $_SESSION['flash_success']);
    }

    public function create(): void
    {
        $this->ensureAdmin();

        $this->view('admin/admins/form', [
            'authUser' => $this->authService->user(),
            'mode' => 'create',
            'record' => null,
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

        if ($email === '' || $password === '') {
            $_SESSION['flash_error'] = 'Preencha e-mail e senha.';
            redirect('/admin/admins/create');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash_error'] = 'Informe um e-mail válido.';
            redirect('/admin/admins/create');
        }

        if (strlen($password) < 6) {
            $_SESSION['flash_error'] = 'A senha deve ter pelo menos 6 caracteres.';
            redirect('/admin/admins/create');
        }

        try {
            if ($this->administradorModel->emailExists($email)) {
                $_SESSION['flash_error'] = 'Já existe um usuário com este e-mail.';
                redirect('/admin/admins/create');
            }

            $this->administradorModel->create($name, $email, $password);
            $_SESSION['flash_success'] = 'Administrador criado com sucesso.';
            redirect('/admin/admins');
        } catch (Throwable $exception) {
            app_log('admin.admins.create_failed', ['email' => $email, 'error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = env('APP_DEBUG', false)
                ? 'Falha ao criar administrador: ' . $exception->getMessage()
                : 'Não foi possível criar o administrador agora.';
            redirect('/admin/admins/create');
        }
    }

    public function edit(): void
    {
        $this->ensureAdmin();

        $id = (int) ($_GET['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['flash_error'] = 'Administrador inválido.';
            redirect('/admin/admins');
        }

        $record = $this->administradorModel->findById($id);
        if ($record === null) {
            $_SESSION['flash_error'] = 'Administrador não encontrado.';
            redirect('/admin/admins');
        }

        $this->view('admin/admins/form', [
            'authUser' => $this->authService->user(),
            'mode' => 'edit',
            'record' => $record,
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

        if ($id <= 0 || $email === '') {
            $_SESSION['flash_error'] = 'Dados inválidos para atualizar administrador.';
            redirect('/admin/admins');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash_error'] = 'Informe um e-mail válido.';
            redirect('/admin/admins/edit?id=' . $id);
        }

        try {
            if ($this->administradorModel->emailExists($email, $id)) {
                $_SESSION['flash_error'] = 'Já existe outro usuário com este e-mail.';
                redirect('/admin/admins/edit?id=' . $id);
            }

            $this->administradorModel->update($id, $name, $email);
            $_SESSION['flash_success'] = 'Administrador atualizado com sucesso.';
            redirect('/admin/admins/edit?id=' . $id);
        } catch (Throwable $exception) {
            app_log('admin.admins.update_failed', ['id' => $id, 'error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = env('APP_DEBUG', false)
                ? 'Falha ao atualizar administrador: ' . $exception->getMessage()
                : 'Não foi possível atualizar o administrador agora.';
            redirect('/admin/admins/edit?id=' . $id);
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
            redirect('/admin/admins/edit?id=' . $id);
        }

        if (strlen($password) < 6) {
            $_SESSION['flash_error'] = 'A senha deve ter pelo menos 6 caracteres.';
            redirect('/admin/admins/edit?id=' . $id);
        }

        if (!hash_equals($password, $confirm)) {
            $_SESSION['flash_error'] = 'A confirmação de senha não confere.';
            redirect('/admin/admins/edit?id=' . $id);
        }

        try {
            $this->administradorModel->updatePassword($id, $password);
            $_SESSION['flash_success'] = 'Senha atualizada com sucesso.';
            redirect('/admin/admins/edit?id=' . $id);
        } catch (Throwable $exception) {
            app_log('admin.admins.update_password_failed', ['id' => $id, 'error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = env('APP_DEBUG', false)
                ? 'Falha ao atualizar senha: ' . $exception->getMessage()
                : 'Não foi possível atualizar a senha agora.';
            redirect('/admin/admins/edit?id=' . $id);
        }
    }

    public function delete(): void
    {
        $this->ensureAdmin();
        $this->ensureCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['flash_error'] = 'Administrador inválido para exclusão.';
            redirect('/admin/admins');
        }

        $authUser = $this->authService->user();
        if ((int) ($authUser['id'] ?? 0) === $id) {
            $_SESSION['flash_error'] = 'Não é permitido excluir o próprio usuário.';
            redirect('/admin/admins');
        }

        try {
            $this->administradorModel->delete($id);
            $_SESSION['flash_success'] = 'Administrador excluído com sucesso.';
        } catch (Throwable $exception) {
            app_log('admin.admins.delete_failed', ['id' => $id, 'error' => $exception->getMessage()]);
            $_SESSION['flash_error'] = env('APP_DEBUG', false)
                ? 'Falha ao excluir administrador: ' . $exception->getMessage()
                : 'Não foi possível excluir o administrador agora.';
        }

        redirect('/admin/admins');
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
