<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class CalculadoraModel
{
    /** Id reservado para o link geral (CALCULADORA_PUBLIC_TOKEN do .env). */
    public const LINK_GERAL = 0;

    /** @return array{id:int, nome:string, ativo:int}|null */
    public function findLinkByToken(string $token): ?array
    {
        $stmt = Database::connection()->prepare('SELECT id, nome, ativo FROM calculadora_links WHERE token = ? LIMIT 1');
        $stmt->execute([$token]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        return ['id' => (int) $row['id'], 'nome' => (string) $row['nome'], 'ativo' => (int) $row['ativo']];
    }

    /** @return array{id:int, token:string} */
    public function criarLink(string $nome): array
    {
        $token = bin2hex(random_bytes(24));
        $stmt = Database::connection()->prepare('INSERT INTO calculadora_links (nome, token, ativo, criado_em) VALUES (?, ?, 1, NOW())');
        $stmt->execute([$nome, $token]);
        return ['id' => (int) Database::connection()->lastInsertId(), 'token' => $token];
    }

    public function definirAtivo(int $id, bool $ativo): void
    {
        $stmt = Database::connection()->prepare('UPDATE calculadora_links SET ativo = ? WHERE id = ?');
        $stmt->execute([$ativo ? 1 : 0, $id]);
    }

    /** @return list<array<string, mixed>> */
    public function listarLinks(): array
    {
        $sql = 'SELECT l.id, l.nome, l.token, l.ativo, l.criado_em, COUNT(r.id) AS registros
                FROM calculadora_links l
                LEFT JOIN calculadora_registros r ON r.link_id = l.id
                GROUP BY l.id, l.nome, l.token, l.ativo, l.criado_em
                ORDER BY l.id DESC';
        return Database::connection()->query($sql)->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    /** Grava ou atualiza (mesma simulação enviada de novo) um registro. */
    public function salvarRegistro(int $linkId, string $simUuid, ?string $imobiliaria, string $payloadJson, ?string $ip, ?string $userAgent): void
    {
        $sql = 'INSERT INTO calculadora_registros (link_id, sim_uuid, imobiliaria, payload, ip, user_agent, criado_em, atualizado_em)
                VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())
                ON DUPLICATE KEY UPDATE imobiliaria = VALUES(imobiliaria), payload = VALUES(payload),
                    ip = VALUES(ip), user_agent = VALUES(user_agent), atualizado_em = NOW()';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([$linkId, $simUuid, $imobiliaria, $payloadJson, $ip, $userAgent !== null ? mb_substr($userAgent, 0, 255) : null]);
    }

    /** @return list<array<string, mixed>> */
    public function listarRegistros(int $linkId, int $limite = 300): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT id, sim_uuid, imobiliaria, payload, ip, criado_em, atualizado_em,
                    (SELECT COUNT(*) FROM calculadora_propostas p WHERE p.registro_id = calculadora_registros.id) AS tem_proposta
             FROM calculadora_registros WHERE link_id = ? ORDER BY atualizado_em DESC LIMIT ?'
        );
        $stmt->bindValue(1, $linkId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    /** Guarda a proposta HTML da simulação (cria ou substitui). Só atua se o registro existir. */
    public function salvarProposta(int $linkId, string $simUuid, string $html): void
    {
        $sql = 'INSERT INTO calculadora_propostas (registro_id, html, criado_em, atualizado_em)
                SELECT id, ?, NOW(), NOW() FROM calculadora_registros WHERE link_id = ? AND sim_uuid = ?
                ON DUPLICATE KEY UPDATE html = VALUES(html), atualizado_em = NOW()';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([$html, $linkId, $simUuid]);
    }

    public function buscarProposta(int $registroId): ?string
    {
        $stmt = Database::connection()->prepare('SELECT html FROM calculadora_propostas WHERE registro_id = ? LIMIT 1');
        $stmt->execute([$registroId]);
        $html = $stmt->fetchColumn();
        return is_string($html) ? $html : null;
    }
}
