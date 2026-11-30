<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;
use SimpleXMLElement;

final class XlsxReader
{
    /**
     * @return array<string, list<list<mixed>>>
     */
    public function readSheets(string $path): array
    {
        if (!is_file($path)) {
            throw new RuntimeException('Arquivo não encontrado.');
        }

        $files = $this->unzip($path);
        $shared = $this->sharedStrings($files['xl/sharedStrings.xml'] ?? '');
        $sheets = [];
        foreach ($this->sheetTargets($files) as $name => $target) {
            $xml = $files[$this->normalizeZipPath($target)] ?? '';
            if ($xml === '') {
                continue;
            }
            $sheets[$name] = $this->parseSheet($xml, $shared);
        }

        if ($sheets === []) {
            throw new RuntimeException('Não foi possível ler as abas do Excel.');
        }

        return $sheets;
    }

    /**
     * @return array<string, string>
     */
    private function unzip(string $path): array
    {
        try {
            return $this->unzipPure($path);
        } catch (RuntimeException $exception) {
            if (!class_exists(\ZipArchive::class)) {
                throw $exception;
            }

            return $this->unzipWithExtension($path);
        }
    }

    /**
     * @return array<string, string>
     */
    private function unzipWithExtension(string $path): array
    {
        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('Não foi possível abrir o Excel. Envie um .xlsx válido.');
        }

        $files = [];
        try {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = $this->normalizeZipPath((string) $zip->getNameIndex($i));
                if ($name === '' || str_ends_with($name, '/')) {
                    continue;
                }
                $content = $zip->getFromIndex($i);
                if (is_string($content)) {
                    $files[$name] = $content;
                }
            }
        } finally {
            $zip->close();
        }

        return $files;
    }

    /**
     * Lê o .xlsx sem a extensão zip do PHP (comum em hospedagem compartilhada).
     *
     * @return array<string, string>
     */
    private function unzipPure(string $path): array
    {
        if (!function_exists('gzinflate')) {
            throw new RuntimeException('O servidor não consegue abrir arquivos Excel. Peça para ativar a extensão zip ou zlib do PHP.');
        }

        $data = file_get_contents($path);
        if ($data === false || strlen($data) < 30) {
            throw new RuntimeException('Arquivo Excel vazio ou inválido.');
        }

        $files = [];
        $offset = 0;
        $length = strlen($data);
        while ($offset + 30 <= $length) {
            $signature = unpack('V', substr($data, $offset, 4));
            $sig = (int) ($signature[1] ?? 0);
            if ($sig === 0x02014b50 || $sig === 0x06054b50) {
                break;
            }
            if ($sig !== 0x04034b50) {
                break;
            }

            $header = unpack(
                'vversion/vflags/vmethod/vtime/vdate/Vcrc/Vcomp/Vuncomp/vnameLen/vextraLen',
                substr($data, $offset + 4, 26)
            );
            if ($header === false) {
                break;
            }

            $nameLen = (int) $header['nameLen'];
            $extraLen = (int) $header['extraLen'];
            $compSize = (int) $header['comp'];
            $method = (int) $header['method'];
            $name = $this->normalizeZipPath(substr($data, $offset + 30, $nameLen));
            $start = $offset + 30 + $nameLen + $extraLen;
            if ($start + $compSize > $length) {
                throw new RuntimeException('Excel corrompido.');
            }

            $blob = substr($data, $start, $compSize);
            if ($name !== '' && !str_ends_with($name, '/')) {
                $files[$name] = $this->inflateEntry($blob, $method);
            }
            $offset = $start + $compSize;
        }

        if ($files === []) {
            throw new RuntimeException('Não foi possível abrir o Excel. Envie um .xlsx válido.');
        }

        return $files;
    }

    private function inflateEntry(string $blob, int $method): string
    {
        if ($method === 0) {
            return $blob;
        }
        if ($method !== 8) {
            throw new RuntimeException('Formato de compactação do Excel não suportado.');
        }

        $inflated = @gzinflate($blob);
        if ($inflated === false) {
            throw new RuntimeException('Não foi possível descompactar a planilha.');
        }

        return $inflated;
    }

    /**
     * @return list<string>
     */
    private function sharedStrings(string $xml): array
    {
        if ($xml === '') {
            return [];
        }

        $sx = $this->xml($xml);
        $out = [];
        foreach ($sx->xpath('//si') ?: [] as $si) {
            $texts = $si->xpath('.//t') ?: [];
            $out[] = implode('', array_map(static fn (SimpleXMLElement $t): string => (string) $t, $texts));
        }

        return $out;
    }

    /**
     * @param array<string, string> $files
     * @return array<string, string>
     */
    private function sheetTargets(array $files): array
    {
        $workbook = $files['xl/workbook.xml'] ?? '';
        $rels = $files['xl/_rels/workbook.xml.rels'] ?? '';
        if ($workbook === '' || $rels === '') {
            throw new RuntimeException('Planilha sem estrutura de abas.');
        }

        $relMap = [];
        $rx = $this->xml($rels);
        foreach ($rx->Relationship ?? [] as $rel) {
            $relMap[(string) $rel['Id']] = ltrim((string) $rel['Target'], '/');
        }

        $wb = $this->xml($workbook);
        $targets = [];
        foreach ($wb->xpath('//sheet') ?: [] as $sheet) {
            $name = trim((string) $sheet['name']);
            $attrs = $sheet->attributes();
            $rid = (string) ($attrs['id'] ?? '');
            if ($rid === '') {
                $rAttrs = $sheet->attributes('r');
                $rid = $rAttrs !== null ? (string) ($rAttrs['id'] ?? '') : '';
            }
            $target = $relMap[$rid] ?? '';
            if ($name === '' || $target === '') {
                continue;
            }
            if (!str_starts_with($target, 'xl/')) {
                $target = 'xl/' . $target;
            }
            $targets[$name] = $target;
        }

        return $targets;
    }

    /**
     * @param list<string> $shared
     * @return list<list<mixed>>
     */
    private function parseSheet(string $xml, array $shared): array
    {
        $sx = $this->xml($xml);
        $rows = [];
        foreach ($sx->xpath('//sheetData/row') ?: [] as $row) {
            $line = [];
            foreach ($row->xpath('./c') ?: [] as $cell) {
                $ref = (string) $cell['r'];
                $col = $this->columnIndex($ref);
                if ($col < 1) {
                    continue;
                }
                $line[$col] = $this->cellValue($cell, $shared);
            }
            if ($line === []) {
                continue;
            }
            ksort($line);
            $max = max(array_keys($line));
            $ordered = [];
            for ($i = 1; $i <= $max; $i++) {
                $ordered[] = $line[$i] ?? '';
            }
            $rows[] = $ordered;
        }

        return $rows;
    }

    /**
     * @param list<string> $shared
     */
    private function cellValue(SimpleXMLElement $cell, array $shared): mixed
    {
        $type = (string) $cell['t'];
        if ($type === 's') {
            $idx = (int) (string) $cell->v;

            return $shared[$idx] ?? '';
        }
        if ($type === 'inlineStr') {
            $texts = $cell->xpath('.//t') ?: [];

            return implode('', array_map(static fn (SimpleXMLElement $t): string => (string) $t, $texts));
        }
        if ($type === 'b') {
            return ((string) $cell->v) === '1' ? '1' : '0';
        }

        $raw = trim((string) $cell->v);
        if ($raw === '') {
            return '';
        }
        if (is_numeric($raw)) {
            return str_contains($raw, '.') ? (float) $raw : (int) $raw;
        }

        return $raw;
    }

    private function columnIndex(string $ref): int
    {
        if (!preg_match('/^([A-Z]+)/i', $ref, $match)) {
            return 0;
        }
        $n = 0;
        foreach (str_split(strtoupper($match[1])) as $ch) {
            $n = ($n * 26) + (ord($ch) - 64);
        }

        return $n;
    }

    private function xml(string $xml): SimpleXMLElement
    {
        $xml = preg_replace('/xmlns(:\w+)?="[^"]*"/', '', $xml) ?? $xml;
        $xml = str_replace(' r:id=', ' id=', $xml);
        $prev = libxml_use_internal_errors(true);
        $sx = simplexml_load_string($xml);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);
        if ($sx === false) {
            throw new RuntimeException('XML da planilha inválido.');
        }

        return $sx;
    }

    private function normalizeZipPath(string $path): string
    {
        $path = str_replace('\\', '/', $path);
        $parts = [];
        foreach (explode('/', $path) as $part) {
            if ($part === '' || $part === '.') {
                continue;
            }
            if ($part === '..') {
                array_pop($parts);
                continue;
            }
            $parts[] = $part;
        }

        return implode('/', $parts);
    }
}
