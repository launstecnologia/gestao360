<?php

declare(strict_types=1);

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use RuntimeException;
use Throwable;

final class MailerService
{
    public function __construct()
    {
        require_once __DIR__ . '/../Lib/PHPMailer/src/Exception.php';
        require_once __DIR__ . '/../Lib/PHPMailer/src/SMTP.php';
        require_once __DIR__ . '/../Lib/PHPMailer/src/PHPMailer.php';
    }

    public function sendHtml(string $toEmail, string $toName, string $subject, string $htmlBody, string $altBody): void
    {
        $mail = new PHPMailer(true);
        $mail->CharSet = 'UTF-8';
        $mail->isSMTP();

        $mail->Host = (string) env('MAIL_HOST', '');
        $mail->Port = (int) env('MAIL_PORT', 587);
        $mail->Timeout = (int) env('MAIL_TIMEOUT', 20);
        $mail->SMTPDebug = (int) env('MAIL_DEBUG_LEVEL', 0);
        $mail->Debugoutput = static function (string $message, int $level): void {
            app_log('mail.smtp_debug', [
                'level' => $level,
                'message' => trim($message),
            ]);
        };

        if ($mail->Host === '') {
            throw new RuntimeException('MAIL_HOST não configurado.');
        }

        $smtpAuth = filter_var((string) env('MAIL_SMTP_AUTH', 'true'), FILTER_VALIDATE_BOOL);
        $mail->SMTPAuth = $smtpAuth;
        if ($smtpAuth) {
            $mail->Username = (string) env('MAIL_USERNAME', '');
            $mail->Password = (string) env('MAIL_PASSWORD', '');
        }

        $encryption = strtolower((string) env('MAIL_ENCRYPTION', 'tls'));
        if ($encryption === 'ssl') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } elseif ($encryption === 'none') {
            $mail->SMTPSecure = '';
            $mail->SMTPAutoTLS = false;
        } else {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        }

        $fromEmail = (string) env('MAIL_FROM_EMAIL', 'no-reply@ksssolucoes.com.br');
        $fromName = (string) env('MAIL_FROM_NAME', 'Portal Imobiliária KSS');
        $mail->Helo = (string) env('MAIL_HELO', parse_url((string) env('APP_URL', ''), PHP_URL_HOST) ?: 'ksssolucoes.com.br');
        $mail->Sender = (string) env('MAIL_RETURN_PATH', $fromEmail);

        $mail->setFrom($fromEmail, $fromName);
        $mail->addAddress($toEmail, $toName);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $htmlBody;
        $mail->AltBody = $altBody;

        try {
            $mail->send();
        } catch (Throwable $exception) {
            app_log('mail.send_failed', [
                'to' => $toEmail,
                'subject' => $subject,
                'host' => $mail->Host,
                'port' => $mail->Port,
                'smtp_auth' => $mail->SMTPAuth,
                'secure' => $mail->SMTPSecure,
                'from' => $fromEmail,
                'sender' => $mail->Sender,
                'error' => $exception->getMessage(),
            ]);
            throw $exception;
        }
    }
}
