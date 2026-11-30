<?php

declare(strict_types=1);

namespace App\Core;

final class Env
{
    public static function load(string $path): void
    {
        if (!file_exists($path)) {
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                continue;
            }

            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);

            if ($value !== '' && ($value[0] === '"' || $value[0] === '\'')) {
                $quote = $value[0];
                $endPos = strrpos($value, $quote);
                if ($endPos !== false && $endPos > 0) {
                    $value = substr($value, 1, $endPos - 1);
                } else {
                    $value = trim($value, " \t\n\r\0\x0B\"'");
                }
            } else {
                $value = preg_replace('/\s+#.*$/', '', $value) ?? $value;
                $value = trim($value);
            }

            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }
}
