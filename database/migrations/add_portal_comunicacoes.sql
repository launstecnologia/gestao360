-- Comunicações com o cliente (textos e PDFs).
-- Pode ignorar erro 1050 (tabela já existe).
-- O PHP também cria a tabela sozinho na primeira visita (ensureSchema).

CREATE TABLE IF NOT EXISTS portal_comunicacoes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tipo ENUM('texto', 'pdf') NOT NULL DEFAULT 'texto',
    titulo VARCHAR(255) NOT NULL,
    corpo TEXT NULL,
    arquivo_nome VARCHAR(255) NULL,
    arquivo_path VARCHAR(255) NULL,
    publicado TINYINT(1) NOT NULL DEFAULT 1,
    ordem INT NOT NULL DEFAULT 0,
    created_by INT UNSIGNED NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    KEY idx_portal_comunicacoes_publicado (publicado, ordem, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
