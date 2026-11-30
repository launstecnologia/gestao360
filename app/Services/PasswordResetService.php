<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ImobiliariaModel;
use App\Models\PasswordResetModel;

final class PasswordResetService
{
    public function __construct(
        private readonly ImobiliariaModel $imobiliariaModel = new ImobiliariaModel(),
        private readonly PasswordResetModel $passwordResetModel = new PasswordResetModel(),
        private readonly MailerService $mailerService = new MailerService(),
    ) {
    }

    public function requestReset(string $email): void
    {
        $user = $this->imobiliariaModel->findByLogin($email);
        if (!$user) {
            return;
        }

        $idColumn = (string) env('IMOB_ID_COLUMN', 'id');
        $nameColumn = (string) env('IMOB_NAME_COLUMN', 'nome');
        $loginColumn = (string) env('IMOB_LOGIN_COLUMN', 'email');

        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);
        $ttl = (int) env('PASSWORD_RESET_TTL_SECONDS', 3600);
        $expiresAt = time() + $ttl;

        $userId = (int) ($user[$idColumn] ?? 0);
        if ($userId <= 0) {
            return;
        }

        $this->passwordResetModel->invalidateAllFromUser($userId);
        $this->passwordResetModel->create($userId, (string) $user[$loginColumn], $tokenHash, $expiresAt);

        $appUrl = rtrim((string) env('APP_URL', ''), '/');
        if ($appUrl === '') {
            throw new \RuntimeException('APP_URL não configurado para gerar link de recuperação.');
        }

        $resetLink = $appUrl . '/reset-password?token=' . urlencode($token);
        $name = (string) ($user[$nameColumn] ?? 'Cliente');

        $subject = 'Recuperação de senha - Portal Imobiliária KSS';
        $html = $this->buildEmailTemplate($name, $resetLink, $ttl);
        $alt = "Olá, {$name}.\n\nPara redefinir sua senha, acesse: {$resetLink}\n\nEste link expira em " . (int) floor($ttl / 60) . " minutos.";

        $this->mailerService->sendHtml((string) $user[$loginColumn], $name, $subject, $html, $alt);
    }

    public function resetPassword(string $token, string $newPassword): bool
    {
        if ($token === '') {
            return false;
        }

        $tokenHash = hash('sha256', $token);
        $row = $this->passwordResetModel->findValidByHash($tokenHash);
        if (!$row) {
            return false;
        }

        $userId = (int) ($row['user_id'] ?? 0);
        if ($userId <= 0) {
            return false;
        }

        $this->imobiliariaModel->updatePasswordById($userId, $newPassword);
        $this->passwordResetModel->markUsed((int) $row['id']);
        return true;
    }

    public function tokenLooksValid(string $token): bool
    {
        if ($token === '') {
            return false;
        }

        $tokenHash = hash('sha256', $token);
        return $this->passwordResetModel->findValidByHash($tokenHash) !== null;
    }

    private function buildEmailTemplate(string $name, string $resetLink, int $ttlSeconds): string
    {
        $ttlMinutes = (int) floor($ttlSeconds / 60);
        $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        $safeLink = htmlspecialchars($resetLink, ENT_QUOTES, 'UTF-8');

        return <<<HTML
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recuperação de senha</title>
</head>
<body style="margin:0;padding:0;background:#f2f6e8;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
  <table width="100%" cellpadding="0" cellspacing="0" style="padding:24px 12px;">
    <tr>
      <td align="center">
        <table width="100%" cellpadding="0" cellspacing="0" style="max-width:620px;background:#ffffff;border-radius:18px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,0.08);">
          <tr>
            <td style="background:linear-gradient(135deg,#86a516,#9fbe1f);padding:28px 30px;color:#ffffff;">
              <p style="margin:0;font-size:12px;letter-spacing:2px;text-transform:uppercase;opacity:0.9;">Portal Imobiliária KSS</p>
              <h1 style="margin:10px 0 0;font-size:30px;line-height:1.1;">Recuperação de Senha</h1>
            </td>
          </tr>
          <tr>
            <td style="padding:28px 30px;">
              <p style="margin:0 0 14px;font-size:16px;line-height:1.6;">Olá, <strong>{$safeName}</strong>.</p>
              <p style="margin:0 0 20px;font-size:16px;line-height:1.6;">Recebemos uma solicitação para redefinir sua senha. Clique no botão abaixo para continuar:</p>

              <p style="margin:0 0 24px;">
                <a href="{$safeLink}" style="display:inline-block;background:#9fbe1f;color:#ffffff;text-decoration:none;font-weight:700;padding:14px 22px;border-radius:10px;font-size:16px;">Redefinir Minha Senha</a>
              </p>

              <p style="margin:0 0 8px;font-size:14px;line-height:1.6;color:#4b5563;">Este link expira em <strong>{$ttlMinutes} minutos</strong>.</p>
              <p style="margin:0;font-size:14px;line-height:1.6;color:#4b5563;">Se você não solicitou, pode ignorar este e-mail com segurança.</p>
            </td>
          </tr>
          <tr>
            <td style="padding:18px 30px;background:#f8faf2;font-size:12px;color:#6b7280;line-height:1.6;">
              KSS Soluções e Seguros<br>
              Este é um e-mail automático, por favor não responda.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
HTML;
    }
}
