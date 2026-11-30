-- BI Dash geral — fatura do seguro incêndio + valor M.O. do Assist 360.
-- Pode ignorar erro 1060 (coluna já existe).
-- O PHP também cria essas colunas sozinho na primeira visita ao BI (ensureSchema).

ALTER TABLE imobiliaria_kpis
    ADD COLUMN valor_mo_custeado DECIMAL(12,2) NULL;

ALTER TABLE imobiliaria_kpis
    ADD COLUMN valor_fatura_atual DECIMAL(14,2) NULL;

ALTER TABLE imobiliaria_kpis
    ADD COLUMN percentual_repasse DECIMAL(5,2) NULL;
