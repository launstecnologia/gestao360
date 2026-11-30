# gestao360

Portal de gestão KSS (Assist 360 / Certificados / Indicadores) em PHP.

## Estrutura

- `index.php` — front controller (todas as rotas passam por aqui)
- `app/` — Controllers, Models, Services, Views e Core
- `assets/` — CSS, JS e imagens públicas
- `database/migrations/` — scripts SQL de evolução do banco
- `docker/` — ambiente local (Apache + MySQL) via `docker-compose.yml`
- `docs/` — notas de release, documentos de referência e design system
- `planilhas/` — geradores e planilhas de exemplo da importação
- `scripts/`, `tests/` — utilitários e testes

## Configuração

Copie `.env.example` para `.env` e preencha os valores. O `.env` nunca é versionado.
