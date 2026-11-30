-- Starter schema for local development.
-- Mirrors the legacy "Certificado" tables this app expects (see .env column mapping).
-- Replace/import your real dump instead if you have one.

CREATE TABLE IF NOT EXISTS imobiliarias (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome_fantasia VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo VARCHAR(20) NOT NULL DEFAULT 'imobiliaria',
    imobiliaria_id INT UNSIGNED NULL,
    instancia VARCHAR(100) NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'ativo',
    ultimo_login DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS password_reset_tokens (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    email VARCHAR(150) NOT NULL,
    token_hash VARCHAR(255) NOT NULL,
    used_at DATETIME NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS sso_nonces (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    jti VARCHAR(191) NOT NULL UNIQUE,
    audience VARCHAR(150) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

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
);

CREATE TABLE IF NOT EXISTS imobiliaria_kpi_meses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    imobiliaria_id INT UNSIGNED NOT NULL,
    ref_month CHAR(7) NOT NULL,
    imoveis_ativos INT UNSIGNED NOT NULL DEFAULT 0,
    solicitacoes_concluidas INT UNSIGNED NOT NULL DEFAULT 0,
    solicitacoes_em_aberto INT UNSIGNED NOT NULL DEFAULT 0,
    solicitacoes_canceladas INT UNSIGNED NOT NULL DEFAULT 0,
    UNIQUE KEY uq_imobiliaria_ref_month (imobiliaria_id, ref_month)
);

-- Seed imobiliaria Demo com id=1 (mesmo id da imobiliaria demo no Assist360)
INSERT INTO imobiliarias (id, nome_fantasia, email, senha, tipo, imobiliaria_id, instancia, status)
VALUES (1, 'Demo', 'imobiliaria@example.com', '$2y$12$2ihEYHR6CIb8eKGpqyUfvOFvJHlhKBG2ASb.ewc.IC7TbVXziuOoO', 'imobiliaria', 1, 'demo', 'ativo')
ON DUPLICATE KEY UPDATE email = email, nome_fantasia = VALUES(nome_fantasia), imobiliaria_id = VALUES(imobiliaria_id), instancia = VALUES(instancia);

-- Seed admin: email admin@example.com / password admin123 (tipo=administrador => full access)
INSERT INTO imobiliarias (id, nome_fantasia, email, senha, tipo, imobiliaria_id, status)
VALUES (100, 'Administrador', 'admin@example.com', '$2y$10$he5ctdy3T0xYH/TNoqVb2eAOPLu2x2bIv968FZdtUO3f5EyUpca1W', 'administrador', NULL, 'ativo')
ON DUPLICATE KEY UPDATE email = email;

-- Dados de demo do DASH GERAL KSS (01.09.2026)
INSERT INTO imobiliaria_kpis (
    imobiliaria_id, imoveis_ativos,
    apolice_particular, seguro_kss, seguros_convencionais, cobertura_especial_temporaria,
    sem_aceitacao_total, sem_aceitacao_comercial, sem_aceitacao_residencial,
    formalizados_imobiliaria, comunicacao_alto_risco,
    contratos_ksi_sem_amparo, contratos_ksi_cobertura_definitiva,
    garantia_porto, garantia_pottencial, garantia_too, garantia_credaluga, garantia_capitalizacao,
    solicitacoes_ref_month, solicitacoes_concluidas, solicitacoes_em_aberto, solicitacoes_canceladas,
    updated_at
) VALUES (
    1, 1000,
    50, 750, 50, 100,
    50, 40, 10,
    50, 50,
    0, 0,
    300, 200, 100, 80, 50,
    '2026-09', 30, 15, 0,
    NOW()
)
ON DUPLICATE KEY UPDATE
    imoveis_ativos = VALUES(imoveis_ativos),
    apolice_particular = VALUES(apolice_particular),
    seguro_kss = VALUES(seguro_kss),
    seguros_convencionais = VALUES(seguros_convencionais),
    cobertura_especial_temporaria = VALUES(cobertura_especial_temporaria),
    sem_aceitacao_total = VALUES(sem_aceitacao_total),
    sem_aceitacao_comercial = VALUES(sem_aceitacao_comercial),
    sem_aceitacao_residencial = VALUES(sem_aceitacao_residencial),
    formalizados_imobiliaria = VALUES(formalizados_imobiliaria),
    comunicacao_alto_risco = VALUES(comunicacao_alto_risco),
    garantia_porto = VALUES(garantia_porto),
    garantia_pottencial = VALUES(garantia_pottencial),
    garantia_too = VALUES(garantia_too),
    garantia_credaluga = VALUES(garantia_credaluga),
    garantia_capitalizacao = VALUES(garantia_capitalizacao),
    solicitacoes_ref_month = VALUES(solicitacoes_ref_month),
    solicitacoes_concluidas = VALUES(solicitacoes_concluidas),
    solicitacoes_em_aberto = VALUES(solicitacoes_em_aberto),
    solicitacoes_canceladas = VALUES(solicitacoes_canceladas),
    updated_at = VALUES(updated_at);

INSERT INTO imobiliaria_kpi_meses (
    imobiliaria_id, ref_month, imoveis_ativos,
    solicitacoes_concluidas, solicitacoes_em_aberto, solicitacoes_canceladas
) VALUES (
    1, '2026-09', 1000, 30, 15, 0
)
ON DUPLICATE KEY UPDATE
    imoveis_ativos = VALUES(imoveis_ativos),
    solicitacoes_concluidas = VALUES(solicitacoes_concluidas),
    solicitacoes_em_aberto = VALUES(solicitacoes_em_aberto),
    solicitacoes_canceladas = VALUES(solicitacoes_canceladas);
