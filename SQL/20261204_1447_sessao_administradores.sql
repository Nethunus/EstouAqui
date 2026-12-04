-- Estou Aqui | MariaDB 11.8.2
-- Executar após a criação de administradores, antes de publicar o login.
USE estouaqui;

ALTER TABLE administradores
    ADD COLUMN IF NOT EXISTS token_lembrar_sessao VARCHAR(100) NULL DEFAULT NULL;
