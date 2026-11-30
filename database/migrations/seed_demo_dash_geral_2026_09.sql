-- Dados de demo do DASH GERAL KSS (01.09.2026).
-- Imobiliária Demo = id 1.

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
