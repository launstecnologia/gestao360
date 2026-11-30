<?php

declare(strict_types=1);

namespace App\Services;

final class PortalUploadService
{
    private const MAX_BYTES = 10_485_760;

    /**
     * @param array<string, mixed>|null $file
     * @return array{stored: ?string, original: ?string, error: ?string}
     */
    public function storePdf(?array $file, string $directory): array
    {
        if ($file === null || $file === []) {
            return ['stored' => null, 'original' => null, 'error' => 'empty'];
        }

        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error === UPLOAD_ERR_NO_FILE || ($error === UPLOAD_ERR_OK && (int) ($file['size'] ?? 0) === 0)) {
            return ['stored' => null, 'original' => null, 'error' => 'empty'];
        }
        if ($error !== UPLOAD_ERR_OK) {
            return ['stored' => null, 'original' => null, 'error' => 'Falha no envio do PDF.'];
        }

        $tmp = (string) ($file['tmp_name'] ?? '');
        $size = (int) ($file['size'] ?? 0);
        $original = (string) ($file['name'] ?? 'arquivo.pdf');

        if ($tmp === '' || !is_uploaded_file($tmp)) {
            return ['stored' => null, 'original' => null, 'error' => 'Arquivo inválido.'];
        }
        if ($size > self::MAX_BYTES) {
            return ['stored' => null, 'original' => null, 'error' => 'O PDF deve ter no máximo 10 MB.'];
        }

        $extension = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        if ($extension !== 'pdf') {
            return ['stored' => null, 'original' => null, 'error' => 'Envie apenas arquivos PDF.'];
        }

        if (!is_dir($directory)) {
            @mkdir($directory, 0775, true);
        }

        $stored = bin2hex(random_bytes(16)) . '.pdf';
        if (!move_uploaded_file($tmp, rtrim($directory, '/\\') . DIRECTORY_SEPARATOR . $stored)) {
            return ['stored' => null, 'original' => null, 'error' => 'Não foi possível gravar o PDF.'];
        }

        return ['stored' => $stored, 'original' => $original, 'error' => null];
    }

    /**
     * @param array<string, mixed>|null $files
     * @return array{items: array<int, array{nome: string, path: string}>, error: ?string}
     */
    public function storeImages(?array $files, string $directory, int $max = 8): array
    {
        if ($files === null || $files === [] || !isset($files['name']) || !is_array($files['name'])) {
            return ['items' => [], 'error' => null];
        }

        if (!is_dir($directory)) {
            @mkdir($directory, 0775, true);
        }

        $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif'];
        $items = [];
        $count = count($files['name']);
        for ($i = 0; $i < $count; $i++) {
            $error = (int) ($files['error'][$i] ?? UPLOAD_ERR_NO_FILE);
            if ($error === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if ($error !== UPLOAD_ERR_OK) {
                return ['items' => $items, 'error' => 'Falha no envio de uma das fotos.'];
            }
            if (count($items) >= $max) {
                return ['items' => $items, 'error' => 'Envie no máximo ' . $max . ' fotos por vez.'];
            }

            $tmp = (string) ($files['tmp_name'][$i] ?? '');
            $size = (int) ($files['size'][$i] ?? 0);
            $original = (string) ($files['name'][$i] ?? 'foto.jpg');
            if ($tmp === '' || !is_uploaded_file($tmp)) {
                return ['items' => $items, 'error' => 'Foto inválida.'];
            }
            if ($size > self::MAX_BYTES) {
                return ['items' => $items, 'error' => 'Cada foto deve ter no máximo 10 MB.'];
            }

            $extension = strtolower(pathinfo($original, PATHINFO_EXTENSION));
            if (!isset($allowed[$extension]) || @getimagesize($tmp) === false) {
                return ['items' => $items, 'error' => 'Use fotos JPG, PNG, WEBP ou GIF.'];
            }

            $stored = bin2hex(random_bytes(16)) . '.' . $extension;
            if (!move_uploaded_file($tmp, rtrim($directory, '/\\') . DIRECTORY_SEPARATOR . $stored)) {
                return ['items' => $items, 'error' => 'Não foi possível gravar a foto.'];
            }
            $items[] = ['nome' => $original, 'path' => $stored];
        }

        return ['items' => $items, 'error' => null];
    }

    /**
     * @param array<string, mixed>|null $file
     * @return array{stored: ?string, error: ?string}
     */
    public function storeImage(?array $file, string $directory): array
    {
        if ($file === null || $file === []) {
            return ['stored' => null, 'error' => 'empty'];
        }

        $result = $this->storeImages([
            'name' => [(string) ($file['name'] ?? 'foto.jpg')],
            'type' => [(string) ($file['type'] ?? '')],
            'tmp_name' => [(string) ($file['tmp_name'] ?? '')],
            'error' => [(int) ($file['error'] ?? UPLOAD_ERR_NO_FILE)],
            'size' => [(int) ($file['size'] ?? 0)],
        ], $directory, 1);

        if ($result['error'] !== null) {
            return ['stored' => null, 'error' => $result['error']];
        }
        if ($result['items'] === []) {
            return ['stored' => null, 'error' => 'empty'];
        }

        return ['stored' => $result['items'][0]['path'], 'error' => null];
    }

    public function delete(string $directory, mixed $storedName): void
    {
        if (!is_string($storedName) || $storedName === '' || str_contains($storedName, '..') || str_contains($storedName, '/') || str_contains($storedName, '\\')) {
            return;
        }

        $path = rtrim($directory, '/\\') . DIRECTORY_SEPARATOR . $storedName;
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
