-- Tabelas do BI/Dashboard de carteira (imobiliárias).
-- Execute no banco do portal se ainda não existirem.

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
