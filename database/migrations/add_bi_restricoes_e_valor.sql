-- Novos indicadores de restrições / KSI para o BI KSS.
-- Execute no banco do portal imobiliárias (ignorar erro se coluna já existir).

ALTER TABLE imobiliaria_kpis
    ADD COLUMN sem_aceitacao_total INT UNSIGNED NOT NULL DEFAULT 100 AFTER cobertura_especial_temporaria;

ALTER TABLE imobiliaria_kpis
    ADD COLUMN sem_aceitacao_comercial INT UNSIGNED NOT NULL DEFAULT 80 AFTER sem_aceitacao_total;

ALTER TABLE imobiliaria_kpis
    ADD COLUMN sem_aceitacao_residencial INT UNSIGNED NOT NULL DEFAULT 20 AFTER sem_aceitacao_comercial;

ALTER TABLE imobiliaria_kpis
    ADD COLUMN formalizados_imobiliaria INT UNSIGNED NOT NULL DEFAULT 100 AFTER sem_aceitacao_residencial;

ALTER TABLE imobiliaria_kpis
    ADD COLUMN comunicacao_alto_risco INT UNSIGNED NOT NULL DEFAULT 0 AFTER formalizados_imobiliaria;

ALTER TABLE imobiliaria_kpis
    ADD COLUMN contratos_ksi_sem_amparo INT UNSIGNED NOT NULL DEFAULT 20 AFTER comunicacao_alto_risco;

ALTER TABLE imobiliaria_kpis
    ADD COLUMN contratos_ksi_cobertura_definitiva INT UNSIGNED NOT NULL DEFAULT 0 AFTER contratos_ksi_sem_amparo;
