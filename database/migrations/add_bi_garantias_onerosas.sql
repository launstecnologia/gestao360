-- Garantias onerosas no BI (fatura das garantidoras).
-- Número demo: Porto 300, Pottencial 200, TOO 100, Credaluga 80, Capitalização 50.

ALTER TABLE imobiliaria_kpis
    ADD COLUMN garantia_porto INT UNSIGNED NOT NULL DEFAULT 0 AFTER contratos_ksi_cobertura_definitiva;

ALTER TABLE imobiliaria_kpis
    ADD COLUMN garantia_pottencial INT UNSIGNED NOT NULL DEFAULT 0 AFTER garantia_porto;

ALTER TABLE imobiliaria_kpis
    ADD COLUMN garantia_too INT UNSIGNED NOT NULL DEFAULT 0 AFTER garantia_pottencial;

ALTER TABLE imobiliaria_kpis
    ADD COLUMN garantia_credaluga INT UNSIGNED NOT NULL DEFAULT 0 AFTER garantia_too;

ALTER TABLE imobiliaria_kpis
    ADD COLUMN garantia_capitalizacao INT UNSIGNED NOT NULL DEFAULT 0 AFTER garantia_credaluga;
