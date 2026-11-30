-- Alinha a imobiliaria Demo do portal com o id da Demo no Assist360 (id=1).
-- Execute no banco do portal (ex.: docker exec imobiliarias-db-1 mysql ...).

SET FOREIGN_KEY_CHECKS=0;

UPDATE imobiliarias SET id = 100 WHERE id = 1 AND tipo = 'administrador';
UPDATE imobiliarias SET id = 101 WHERE id = 2 AND tipo = 'administrador';

UPDATE password_reset_tokens SET user_id = 100 WHERE user_id = 1;
UPDATE password_reset_tokens SET user_id = 101 WHERE user_id = 2;

UPDATE imobiliaria_kpis SET imobiliaria_id = 1 WHERE imobiliaria_id = 3;
UPDATE imobiliaria_kpi_meses SET imobiliaria_id = 1 WHERE imobiliaria_id = 3;

UPDATE imobiliarias
SET id = 1,
    imobiliaria_id = 1,
    nome_fantasia = 'Demo'
WHERE id = 3 AND tipo = 'imobiliaria';

SET FOREIGN_KEY_CHECKS=1;

SELECT id, nome_fantasia, email, tipo, imobiliaria_id FROM imobiliarias ORDER BY id;
