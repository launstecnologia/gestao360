<?php

declare(strict_types=1);

namespace App\Services;

final class SolicitacaoApiService
{
    public function isConfigured(): bool
    {
        return trim((string) env('SOLICITACOES_API_URL', '')) !== '';
    }

    private ?string $lastError = null;

    public function getLastError(): ?string
    {
        return $this->lastError;
    }

    /**
     * @return array{concluidas:int,em_aberto:int,canceladas:int}|null
     */
    public function fetchMonthly(int $imobiliariaId, string $refMonth): ?array
    {
        $payload = $this->fetchPayload($imobiliariaId, $refMonth, false);
        if ($payload === null) {
            return null;
        }

        return [
            'concluidas' => (int) ($payload['concluidas'] ?? 0),
            'em_aberto' => (int) ($payload['em_aberto'] ?? 0),
            'canceladas' => (int) ($payload['canceladas'] ?? 0),
        ];
    }

    /**
     * Dados completos para o Dashboard (totais, lista e histórico).
     *
     * @return array<string,mixed>|null
     */
    public function fetchDashboard(?int $imobiliariaId, string $refMonth): ?array
    {
        return $this->fetchPayload($imobiliariaId, $refMonth, true);
    }

    /**
     * @return array<string,mixed>|null
     */
    private function fetchPayload(?int $imobiliariaId, string $refMonth, bool $withDetails): ?array
    {
        $this->lastError = null;
        $baseUrl = trim((string) env('SOLICITACOES_API_URL', ''));
        if ($baseUrl === '' || !preg_match('/^\d{4}-\d{2}$/', $refMonth)) {
            $this->lastError = 'URL da API ou mês de referência inválido.';

            return null;
        }

        $headers = [
            'Accept: application/json',
            'mes_ref: ' . $refMonth,
        ];

        if ($imobiliariaId !== null && $imobiliariaId > 0) {
            $headers[] = 'id_imobiliaria: ' . $imobiliariaId;
        }

        if ($withDetails) {
            $headers[] = 'include_list: 1';
            $headers[] = 'include_history: 1';
            $headers[] = 'history_months: ' . max(1, min(12, (int) env('SOLICITACOES_API_HISTORY_MONTHS', 6)));
        } else {
            $headers[] = 'include_list: 0';
            $headers[] = 'include_history: 0';
        }

        $token = trim((string) env('SOLICITACOES_API_TOKEN', ''));
        if ($token !== '') {
            $headers[] = 'Authorization: Bearer ' . $token;
        }

        $url = rtrim($baseUrl, '/');

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => implode("\r\n", $headers),
                'timeout' => (int) env('SOLICITACOES_API_TIMEOUT', 15),
                'ignore_errors' => true,
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
            ],
        ]);

        $body = @file_get_contents($url, false, $context);
        $statusLine = (string) (($GLOBALS['http_response_header'][0] ?? '') ?: '');
        if ($body === false || $body === '') {
            $this->lastError = 'Falha de conexão com a API' . ($statusLine !== '' ? ' (' . $statusLine . ')' : '') . '.';
            app_log('solicitacoes.api_fetch_failed', [
                'imobiliaria_id' => $imobiliariaId,
                'ref_month' => $refMonth,
                'url' => $url,
                'status' => $statusLine,
            ]);

            return null;
        }

        $responseHeaders = $this->parseResponseHeaders($GLOBALS['http_response_header'] ?? []);

        $payload = json_decode($body, true);
        if (!is_array($payload)) {
            $this->lastError = 'Resposta da API não é JSON válido.';
            app_log('solicitacoes.api_invalid_json', [
                'imobiliaria_id' => $imobiliariaId,
                'ref_month' => $refMonth,
                'body_preview' => substr($body, 0, 200),
            ]);

            return null;
        }

        if (($payload['success'] ?? true) === false) {
            $message = trim((string) ($payload['message'] ?? 'Erro desconhecido na API'));
            $this->lastError = $message;
            app_log('solicitacoes.api_error_response', [
                'imobiliaria_id' => $imobiliariaId,
                'ref_month' => $refMonth,
                'message' => $message,
                'status' => $statusLine,
            ]);

            return null;
        }

        $data = isset($payload['data']) && is_array($payload['data']) ? $payload['data'] : $payload;

        $concluidas = $this->pickIntFromSources([$responseHeaders, $data], ['solicitacoes_concluidas', 'concluidas', 'concluida']);
        $aberto = $this->pickIntFromSources([$responseHeaders, $data], ['solicitacoes_aberto', 'em_aberto', 'aberto']);
        $canceladas = $this->pickIntFromSources([$responseHeaders, $data], ['solicitacoes_canceladas', 'canceladas', 'cancelada']);

        return [
            'concluidas' => $concluidas,
            'em_aberto' => $aberto,
            'canceladas' => $canceladas,
            'total' => $this->pickInt($data, ['total']) ?: ($concluidas + $aberto + $canceladas),
            'month' => (string) ($responseHeaders['mes_ref'] ?? $data['mes_ref'] ?? $data['month'] ?? $refMonth),
            'solicitacoes' => is_array($data['solicitacoes'] ?? null) ? $data['solicitacoes'] : [],
            'history' => is_array($data['history'] ?? null) ? $data['history'] : [],
            'source' => 'assist360_api',
        ];
    }

    /**
     * @param array<int,string> $lines
     * @return array<string,string>
     */
    private function parseResponseHeaders(array $lines): array
    {
        $headers = [];
        foreach ($lines as $line) {
            if (!str_contains($line, ':')) {
                continue;
            }

            [$name, $value] = explode(':', $line, 2);
            $headers[strtolower(trim($name))] = trim($value);
        }

        return $headers;
    }

    /**
     * @param array<int,array<string,mixed>> $sources
     * @param array<int,string> $keys
     */
    private function pickIntFromSources(array $sources, array $keys): int
    {
        foreach ($sources as $source) {
            foreach ($keys as $key) {
                if (array_key_exists($key, $source) && $source[$key] !== '' && $source[$key] !== null) {
                    return max(0, (int) $source[$key]);
                }
            }
        }

        return 0;
    }

    /**
     * @param array<string,mixed> $data
     * @param array<int,string> $keys
     */
    private function pickInt(array $data, array $keys): int
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $data) && $data[$key] !== '' && $data[$key] !== null) {
                return max(0, (int) $data[$key]);
            }
        }

        return 0;
    }
}
