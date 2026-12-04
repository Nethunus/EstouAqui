-- Estou Aqui | MariaDB 11.8.2
-- Executar após o SQL de criação. Para cadastrar uma pessoa, preencher
-- os dois valores NULL abaixo com nome e e-mail entre aspas simples.
-- Com ambos em branco, apenas atualiza a estrutura da versão anterior.
SET NAMES utf8mb4;
USE estouaqui;
SET @nome = NULL;
SET @email = NULL;

-- Contas já existentes mantêm a senha e o status de ativação.
ALTER TABLE administradores MODIFY senha_hash VARCHAR(255) NULL DEFAULT NULL;

-- O titular define sua própria senha pelo fluxo de primeiro acesso.
-- A chave única de e-mail também impede duplicidade em cadastros simultâneos.
INSERT INTO administradores (nome, email)
SELECT TRIM(@nome), LOWER(TRIM(@email))
WHERE NULLIF(TRIM(@nome), '') IS NOT NULL
  AND NULLIF(TRIM(@email), '') IS NOT NULL
ON DUPLICATE KEY UPDATE id = id;

SELECT CASE
    WHEN ROW_COUNT() = 1 THEN 'Administrador cadastrado'
    WHEN NULLIF(TRIM(@nome), '') IS NULL OR NULLIF(TRIM(@email), '') IS NULL
        THEN 'Estrutura atualizada. Preencha nome e e-mail para cadastrar.'
    ELSE 'E-mail já cadastrado'
END AS resultado;
