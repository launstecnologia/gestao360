<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class SsoNonceModel
{
    public function store(string $jti, string $audience, int $expiresAt): void
    {
        $sql = 'INSERT INTO sso_nonces (jti, audience, expires_at) VALUES (:jti, :audience, FROM_UNIXTIME(:expires_at))';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([
            ':jti' => $jti,
            ':audience' => $audience,
            ':expires_at' => $expiresAt,
        ]);
    }
}
