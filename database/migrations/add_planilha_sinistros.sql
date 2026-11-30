-- Opcional. A primeira importação da planilha também cria o que faltar.
-- Se o MySQL disser que a coluna já existe, pode ignorar.

ALTER TABLE imobiliaria_kpis
  ADD COLUMN isencao_especial INT UNSIGNED NOT NULL DEFAULT 0;

-- Rode esta segunda linha só se a tabela portal_planilha_importacoes já existir.
-- Se ela ainda não existir, pule: o site cria a tabela inteira na primeira importação.
ALTER TABLE portal_planilha_importacoes
  ADD COLUMN sinistros_qtd INT UNSIGNED NOT NULL DEFAULT 0 AFTER contratos_qtd;
