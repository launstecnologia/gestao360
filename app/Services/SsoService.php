<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\SsoNonceModel;

final class SsoService
{
    public function __construct(
        private readonly SsoNonceModel $nonceModel = new SsoNonceModel()
    ) {
    }

    public function buildRedirect(string $target, array $user): string
    {
        $target = strtolower($target);
        $audience = $this->audienceFromTarget($target);
        $callbackUrl = $this->callbackFromTarget($target);

        if ($callbackUrl === '') {
            throw new \RuntimeException('URL de callback nao configurada para este destino.');
        }

        $ttl = (int) env('SSO_TOKEN_TTL_SECONDS', 60);
        $now = time();
        $exp = $now + $ttl;
        $jti = bin2hex(random_bytes(16));
        $userId = (string) ($user['id'] ?? '');
        $imobiliariaId = (string) ($user['imobiliaria_id'] ?? '');
        $isAdmin = $this->isAdminUser($user);
        $subject = $this->subjectFromTarget($target, $userId, $imobiliariaId, $isAdmin);

        $payload = [
            'iss' => (string) env('SSO_ISSUER', 'imobiliaria.ksssolucoes.com.br'),
            'aud' => $audience,
            'sub' => $subject,
            'user_id' => $userId,
            'imobiliaria_id' => $imobiliariaId,
            'is_admin' => $isAdmin,
            'name' => (string) ($user['name'] ?? 'Imobiliaria'),
            'login' => (string) ($user['login'] ?? ''),
            'iat' => $now,
            'exp' => $exp,
            'jti' => $jti,
        ];

        $token = $this->sign($payload);
        $this->nonceModel->store($jti, $audience, $exp);

        $separator = str_contains($callbackUrl, '?') ? '&' : '?';
        return $callbackUrl . $separator . 'token=' . urlencode($token);
    }

    private function audienceFromTarget(string $target): string
    {
        return match ($target) {
            'assist360' => (string) env('SSO_AUDIENCE_ASSIST360', 'assist360'),
            'certificado' => (string) env('SSO_AUDIENCE_CERTIFICADO', 'certificado'),
            default => throw new \InvalidArgumentException('Destino SSO invalido.'),
        };
    }

    private function subjectFromTarget(string $target, string $userId, string $imobiliariaId, bool $isAdmin): string
    {
        return match ($target) {
            'assist360' => $this->subjectForAssist($imobiliariaId, $userId, $isAdmin),
            'certificado' => $this->subjectForCertificado($userId, $imobiliariaId, $isAdmin),
            default => '',
        };
    }

    private function subjectForAssist(string $imobiliariaId, string $userId, bool $isAdmin): string
    {
        if ($imobiliariaId !== '' && $imobiliariaId !== '0') {
            return $imobiliariaId;
        }

        // Administradores não têm imobiliária vinculada: o subject passa a ser o
        // próprio usuário e o Assist reconhece o acesso pelo claim is_admin.
        if ($isAdmin) {
            return $userId !== '' && $userId !== '0' ? $userId : 'admin';
        }

        throw new \RuntimeException('Seu usuário não está vinculado a uma imobiliária para acesso ao Assist 360.');
    }

    private function subjectForCertificado(string $userId, string $imobiliariaId, bool $isAdmin): string
    {
        if ($userId !== '' && $userId !== '0') {
            return $userId;
        }

        if ($imobiliariaId !== '' && $imobiliariaId !== '0') {
            return $imobiliariaId;
        }

        return $isAdmin ? 'admin' : '';
    }

    private function isAdminUser(array $user): bool
    {
        if (!empty($user['is_admin'])) {
            return true;
        }

        return strtolower(trim((string) ($user['tipo'] ?? ''))) === 'administrador';
    }

    private function callbackFromTarget(string $target): string
    {
        return match ($target) {
            'assist360' => trim((string) env('SSO_TARGET_ASSIST360_URL', '')),
            'certificado' => trim((string) env('SSO_TARGET_CERTIFICADO_URL', '')),
            default => '',
        };
    }

    private function sign(array $payload): string
    {
        $header = ['alg' => 'HS256', 'typ' => 'JWT'];

        $headerJson = json_encode($header, JSON_UNESCAPED_SLASHES);
        $payloadJson = json_encode($payload, JSON_UNESCAPED_SLASHES);

        if ($headerJson === false || $payloadJson === false) {
            throw new \RuntimeException('Falha ao gerar token SSO.');
        }

        $headerB64 = $this->base64UrlEncode($headerJson);
        $payloadB64 = $this->base64UrlEncode($payloadJson);
        $signature = hash_hmac('sha256', "{$headerB64}.{$payloadB64}", (string) env('SSO_HMAC_SECRET', ''), true);

        return $headerB64 . '.' . $payloadB64 . '.' . $this->base64UrlEncode($signature);
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
