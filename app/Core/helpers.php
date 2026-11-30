<?php

declare(strict_types=1);

function env(string $key, mixed $default = null): mixed
{
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? null;

    if ($value === null) {
        return $default;
    }

    if ($value === 'true') {
        return true;
    }

    if ($value === 'false') {
        return false;
    }

    if (is_numeric($value)) {
        return str_contains((string) $value, '.') ? (float) $value : (int) $value;
    }

    return $value;
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function rich_store(string $html): ?string
{
    $html = trim($html);
    if ($html === '') {
        return null;
    }

    $clean = rich_has_markup($html) ? rich_sanitize($html) : $html;
    if (rich_is_blank($clean)) {
        return null;
    }

    return $clean;
}

function rich_html(string $html): string
{
    $html = trim($html);
    if ($html === '') {
        return '';
    }
    if (!rich_has_markup($html)) {
        return nl2br(e($html), false);
    }

    return rich_sanitize($html);
}

function rich_plain(string $html): string
{
    $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = str_replace("\xc2\xa0", ' ', $text);
    $text = preg_replace('/\s+/u', ' ', $text) ?? $text;

    return trim($text);
}

function rich_has_markup(string $html): bool
{
    return (bool) preg_match('/<[a-z][\s\S]*>/i', $html);
}

function rich_is_blank(string $html): bool
{
    if (preg_match('/<img\b/i', $html)) {
        return false;
    }

    return rich_plain($html) === '';
}

function rich_sanitize(string $html): string
{
    $allowed = [
        'p' => [],
        'br' => [],
        'strong' => [],
        'b' => [],
        'em' => [],
        'i' => [],
        'u' => [],
        's' => [],
        'ul' => [],
        'ol' => [],
        'li' => [],
        'h2' => [],
        'h3' => [],
        'h4' => [],
        'blockquote' => [],
        'a' => ['href'],
        'img' => ['src', 'alt'],
    ];

    $previous = libxml_use_internal_errors(true);
    $dom = new DOMDocument('1.0', 'UTF-8');
    $dom->loadHTML(
        '<?xml encoding="UTF-8"><div id="kss-rich-root">' . $html . '</div>',
        LIBXML_HTML_NODEFDTD
    );
    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    $xpath = new DOMXPath($dom);
    $root = $xpath->query('//*[@id="kss-rich-root"]')->item(0);
    if (!$root instanceof DOMElement) {
        return '';
    }

    rich_sanitize_node($root, $allowed);
    $out = '';
    foreach ($root->childNodes as $child) {
        $out .= $dom->saveHTML($child);
    }

    return trim($out);
}

/**
 * @param array<string, array<int, string>> $allowed
 */
function rich_sanitize_node(DOMNode $node, array $allowed): void
{
    if (!$node->hasChildNodes()) {
        return;
    }

    $children = [];
    foreach ($node->childNodes as $child) {
        $children[] = $child;
    }

    foreach ($children as $child) {
        if ($child instanceof DOMText) {
            continue;
        }
        if (!$child instanceof DOMElement) {
            $node->removeChild($child);
            continue;
        }

        $tag = strtolower($child->tagName);
        if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form'], true)) {
            $node->removeChild($child);
            continue;
        }
        if (!isset($allowed[$tag])) {
            rich_sanitize_node($child, $allowed);
            while ($child->firstChild !== null) {
                $node->insertBefore($child->firstChild, $child);
            }
            $node->removeChild($child);
            continue;
        }

        if ($child->hasAttributes()) {
            $remove = [];
            foreach ($child->attributes as $attr) {
                if (!in_array(strtolower($attr->name), $allowed[$tag], true)) {
                    $remove[] = $attr->name;
                }
            }
            foreach ($remove as $name) {
                $child->removeAttribute($name);
            }
        }

        if ($tag === 'a') {
            $href = trim($child->getAttribute('href'));
            if (!rich_safe_href($href)) {
                $child->removeAttribute('href');
            } else {
                $child->setAttribute('rel', 'noopener');
                if (preg_match('#^https?://#i', $href)) {
                    $child->setAttribute('target', '_blank');
                }
            }
        }

        if ($tag === 'img') {
            $src = $child->getAttribute('src');
            if (!preg_match('#^/dashboard/midia\?file=[a-f0-9]{32}\.(jpg|jpeg|png|webp|gif)$#', $src)) {
                $node->removeChild($child);
                continue;
            }
        }

        rich_sanitize_node($child, $allowed);
    }
}

function rich_safe_href(string $href): bool
{
    $href = trim($href);
    if ($href === '' || str_starts_with($href, '//')) {
        return false;
    }
    if (preg_match('/^\s*(javascript|data):/i', $href)) {
        return false;
    }
    if (str_starts_with($href, '/') || str_starts_with($href, '#')) {
        return !str_contains($href, '..');
    }
    if (preg_match('#^mailto:#i', $href)) {
        return true;
    }

    return (bool) preg_match('#^https?://#i', $href);
}

function mes_ref_label(?string $ym): string
{
    if ($ym === null || !preg_match('/^(\d{4})-(\d{2})$/', $ym, $match)) {
        $ym = date('Y-m', strtotime('first day of last month'));
        preg_match('/^(\d{4})-(\d{2})$/', $ym, $match);
    }

    $nomes = [
        1 => 'janeiro', 2 => 'fevereiro', 3 => 'março', 4 => 'abril',
        5 => 'maio', 6 => 'junho', 7 => 'julho', 8 => 'agosto',
        9 => 'setembro', 10 => 'outubro', 11 => 'novembro', 12 => 'dezembro',
    ];
    $mes = (int) $match[2];
    $nome = $nomes[$mes] ?? $match[2];

    return 'Ref. ao mês de ' . mb_strtoupper($nome, 'UTF-8') . '/' . substr($match[1], 2);
}

function app_log(string $message, array $context = []): void
{
    $logDir = dirname(__DIR__, 2) . '/storage/logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0775, true);
    }

    $logFile = $logDir . '/app.log';
    $timestamp = date('Y-m-d H:i:s');

    $line = '[' . $timestamp . '] ' . $message;
    if ($context !== []) {
        $json = json_encode($context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json !== false) {
            $line .= ' ' . $json;
        }
    }

    @file_put_contents($logFile, $line . PHP_EOL, FILE_APPEND | LOCK_EX);
}
