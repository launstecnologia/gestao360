<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Services\AuthService;
use App\Services\PasswordResetService;
use Throwable;

final class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService = new AuthService(),
        private readonly PasswordResetService $passwordResetService = new PasswordResetService(),
    ) {
    }

    public function showLogin(): void
    {
        if ($this->authService->check()) {
            redirect('/dashboard');
        }

        $this->view('auth/login', [
            'error' => $_SESSION['flash_error'] ?? null,
            'success' => $_SESSION['flash_success'] ?? null,
        ]);

        unset($_SESSION['flash_error'], $_SESSION['flash_success']);
    }

    public function login(): void
    {
        if (!$this->csrfIsValid($_POST['_csrf'] ?? null)) {
            http_response_code(419);
            echo 'CSRF inválido';
            return;
        }

        $login = trim((string) ($_POST['login'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($login === '' || $password === '') {
            $_SESSION['flash_error'] = 'Informe login e senha.';
            redirect('/');
        }

        try {
            $authenticated = $this->authService->attempt($login, $password);
        } catch (Throwable $exception) {
            app_log('auth.login_failed', [
                'login' => $login,
                'error' => $exception->getMessage(),
            ]);
            $_SESSION['flash_error'] = env('APP_DEBUG', false)
                ? 'Erro de configuração do banco/tabela: ' . $exception->getMessage()
                : 'Não foi possível autenticar agora. Verifique a configuração e tente novamente.';
            redirect('/');
        }

        if (!$authenticated) {
            $_SESSION['flash_error'] = 'Credenciais inválidas.';
            redirect('/');
        }

        session_regenerate_id(true);
        redirect('/dashboard');
    }

    public function showForgotPassword(): void
    {
        $this->view('auth/forgot-password', [
            'error' => $_SESSION['flash_error'] ?? null,
            'success' => $_SESSION['flash_success'] ?? null,
        ]);

        unset($_SESSION['flash_error'], $_SESSION['flash_success']);
    }

    public function sendResetLink(): void
    {
        if (!$this->csrfIsValid($_POST['_csrf'] ?? null)) {
            http_response_code(419);
            echo 'CSRF inválido';
            return;
        }

        $email = trim((string) ($_POST['email'] ?? ''));
        if ($email === '') {
            $_SESSION['flash_error'] = 'Informe o e-mail para recuperação.';
            redirect('/forgot-password');
        }

        try {
            $this->passwordResetService->requestReset($email);
            $_SESSION['flash_success'] = 'Se o e-mail existir, enviaremos um link de recuperação.';
        } catch (Throwable $exception) {
            app_log('auth.password_reset_request_failed', [
                'email' => $email,
                'error' => $exception->getMessage(),
            ]);
            $_SESSION['flash_error'] = env('APP_DEBUG', false)
                ? 'Falha ao enviar e-mail: ' . $exception->getMessage()
                : 'Não foi possível enviar o e-mail agora. Tente novamente em instantes.';
        }

        redirect('/forgot-password');
    }

    public function showResetPassword(): void
    {
        $token = trim((string) ($_GET['token'] ?? ''));
        $tokenIsValid = $this->passwordResetService->tokenLooksValid($token);

        $this->view('auth/reset-password', [
            'token' => $token,
            'tokenIsValid' => $tokenIsValid,
            'error' => $_SESSION['flash_error'] ?? null,
            'success' => $_SESSION['flash_success'] ?? null,
        ]);

        unset($_SESSION['flash_error'], $_SESSION['flash_success']);
    }

    public function resetPassword(): void
    {
        if (!$this->csrfIsValid($_POST['_csrf'] ?? null)) {
            http_response_code(419);
            echo 'CSRF inválido';
            return;
        }

        $token = trim((string) ($_POST['token'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');

        if ($password === '' || $passwordConfirmation === '') {
            $_SESSION['flash_error'] = 'Preencha a nova senha e a confirmação.';
            redirect('/reset-password?token=' . urlencode($token));
        }

        if (strlen($password) < 8) {
            $_SESSION['flash_error'] = 'A senha deve ter pelo menos 8 caracteres.';
            redirect('/reset-password?token=' . urlencode($token));
        }

        if (!hash_equals($password, $passwordConfirmation)) {
            $_SESSION['flash_error'] = 'A confirmação de senha não confere.';
            redirect('/reset-password?token=' . urlencode($token));
        }

        try {
            $updated = $this->passwordResetService->resetPassword($token, $password);
        } catch (Throwable $exception) {
            $_SESSION['flash_error'] = env('APP_DEBUG', false)
                ? 'Falha ao redefinir senha: ' . $exception->getMessage()
                : 'Não foi possível redefinir sua senha no momento.';
            redirect('/reset-password?token=' . urlencode($token));
        }

        if (!$updated) {
            $_SESSION['flash_error'] = 'Link inválido ou expirado. Solicite um novo e-mail de recuperação.';
            redirect('/forgot-password');
        }

        $_SESSION['flash_success'] = 'Senha redefinida com sucesso. Faça login com a nova senha.';
        redirect('/');
    }

    public function logout(): void
    {
        if (!$this->csrfIsValid($_POST['_csrf'] ?? null)) {
            http_response_code(419);
            echo 'CSRF inválido';
            return;
        }

        $this->authService->logout();
        redirect('/');
    }
}
