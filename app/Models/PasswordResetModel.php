<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class PasswordResetModel
{
    public function create(int|string $userId, string $email, string $tokenHash, int $expiresAt): void
    {
        $sql = 'INSERT INTO password_reset_tokens (user_id, email, token_hash, expires_at) VALUES (:user_id, :email, :token_hash, FROM_UNIXTIME(:expires_at))';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([
            ':user_id' => $userId,
            ':email' => $email,
            ':token_hash' => $tokenHash,
            ':expires_at' => $expiresAt,
        ]);
    }

    public function findValidByHash(string $tokenHash): ?array
    {
        $sql = 'SELECT * FROM password_reset_tokens WHERE token_hash = :token_hash AND used_at IS NULL AND expires_at >= NOW() ORDER BY id DESC LIMIT 1';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([':token_hash' => $tokenHash]);

        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function markUsed(int|string $id): void
    {
        $sql = 'UPDATE password_reset_tokens SET used_at = NOW() WHERE id = :id';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([':id' => $id]);
    }

    public function invalidateAllFromUser(int|string $userId): void
    {
        $sql = 'UPDATE password_reset_tokens SET used_at = NOW() WHERE user_id = :user_id AND used_at IS NULL';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
    }
}
