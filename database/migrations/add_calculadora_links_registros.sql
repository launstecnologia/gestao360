-- Calculadora: links de acesso (um por imobiliária) e registros das simulações enviadas pelo link.
-- Seguro para repetir: só cria tabelas que ainda não existem.

CREATE TABLE IF NOT EXISTS calculadora_links (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(160) NOT NULL,
    token CHAR(64) NOT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    criado_em DATETIME NOT NULL,
    UNIQUE KEY uq_calculadora_links_token (token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS calculadora_registros (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    link_id INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '0 = link geral (CALCULADORA_PUBLIC_TOKEN do .env)',
    sim_uuid VARCHAR(64) NOT NULL COMMENT 'id da simulação no navegador; reenvios atualizam o mesmo registro',
    imobiliaria VARCHAR(190) NULL,
    payload LONGTEXT NOT NULL,
    ip VARCHAR(45) NULL,
    user_agent VARCHAR(255) NULL,
    criado_em DATETIME NOT NULL,
    atualizado_em DATETIME NOT NULL,
    UNIQUE KEY uq_calculadora_registros_sim (link_id, sim_uuid),
    KEY idx_calculadora_registros_link (link_id, atualizado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Proposta gerada ("Gerar proposta") guardada como HTML, uma por simulação.
CREATE TABLE IF NOT EXISTS calculadora_propostas (
    registro_id BIGINT UNSIGNED NOT NULL PRIMARY KEY,
    html MEDIUMTEXT NOT NULL,
    criado_em DATETIME NOT NULL,
    atualizado_em DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
