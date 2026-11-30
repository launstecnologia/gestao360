-- Tabelas exclusivas do Portal Imobiliárias.
-- Execute no banco configurado em DB_DATABASE (ex.: launs_apolice, o mesmo do Certificado).
-- Seguro para rodar mais de uma vez: nada é sobrescrito.
--
-- O login continua saindo da tabela `users` e a lista de imobiliárias da tabela
-- `imobiliarias`, ambas já existentes no Certificado. As tabelas abaixo guardam
-- apenas o que é do portal: indicadores do BI, tokens de recuperação de senha e
-- nonces de SSO.

CREATE TABLE IF NOT EXISTS imobiliaria_kpis (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    imobiliaria_id INT UNSIGNED NOT NULL UNIQUE,
    imoveis_ativos INT UNSIGNED NOT NULL DEFAULT 0,
    apolice_particular INT UNSIGNED NOT NULL DEFAULT 0,
    seguro_kss INT UNSIGNED NOT NULL DEFAULT 0,
    seguros_convencionais INT UNSIGNED NOT NULL DEFAULT 0,
    cobertura_especial_temporaria INT UNSIGNED NOT NULL DEFAULT 0,
    sem_aceitacao_total INT UNSIGNED NOT NULL DEFAULT 100,
    sem_aceitacao_comercial INT UNSIGNED NOT NULL DEFAULT 80,
    sem_aceitacao_residencial INT UNSIGNED NOT NULL DEFAULT 20,
    formalizados_imobiliaria INT UNSIGNED NOT NULL DEFAULT 100,
    comunicacao_alto_risco INT UNSIGNED NOT NULL DEFAULT 0,
    contratos_ksi_sem_amparo INT UNSIGNED NOT NULL DEFAULT 20,
    contratos_ksi_cobertura_definitiva INT UNSIGNED NOT NULL DEFAULT 0,
    garantia_porto INT UNSIGNED NOT NULL DEFAULT 0,
    garantia_pottencial INT UNSIGNED NOT NULL DEFAULT 0,
    garantia_too INT UNSIGNED NOT NULL DEFAULT 0,
    garantia_credaluga INT UNSIGNED NOT NULL DEFAULT 0,
    garantia_capitalizacao INT UNSIGNED NOT NULL DEFAULT 0,
    variacao_mes_anterior DECIMAL(5,2) NULL,
    solicitacoes_ref_month CHAR(7) NULL,
    solicitacoes_concluidas INT UNSIGNED NOT NULL DEFAULT 0,
    solicitacoes_em_aberto INT UNSIGNED NOT NULL DEFAULT 0,
    solicitacoes_canceladas INT UNSIGNED NOT NULL DEFAULT 0,
    updated_at DATETIME NOT NULL,
    updated_by INT UNSIGNED NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS imobiliaria_kpi_meses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    imobiliaria_id INT UNSIGNED NOT NULL,
    ref_month CHAR(7) NOT NULL,
    imoveis_ativos INT UNSIGNED NOT NULL DEFAULT 0,
    solicitacoes_concluidas INT UNSIGNED NOT NULL DEFAULT 0,
    solicitacoes_em_aberto INT UNSIGNED NOT NULL DEFAULT 0,
    solicitacoes_canceladas INT UNSIGNED NOT NULL DEFAULT 0,
    UNIQUE KEY uq_imobiliaria_ref_month (imobiliaria_id, ref_month)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS password_reset_tokens (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    email VARCHAR(150) NOT NULL,
    token_hash VARCHAR(255) NOT NULL,
    used_at DATETIME NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_password_reset_token_hash (token_hash),
    KEY idx_password_reset_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sso_nonces (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    jti VARCHAR(191) NOT NULL UNIQUE,
    audience VARCHAR(150) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
