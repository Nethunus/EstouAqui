-- Estou Aqui | atualização de eventos e atividades | MariaDB 11.8.2
-- Execute após 20261204_1429_criacao_estouaqui.sql.
-- Faça backup antes de executar. A remoção das colunas descarta as datas antigas
-- do evento. Os horários continuam nas sessões das atividades.
-- Aplique junto com a versão do cadastro de eventos que já deixou de enviar
-- data_inicio e data_fim. O cadastro anterior depende dessas colunas.
USE estouaqui;

-- Referência ao arquivo armazenado pela aplicação. NULL indica ausência de imagem.
ALTER TABLE eventos
    DROP CONSTRAINT IF EXISTS `CONSTRAINT_1`,
    DROP COLUMN IF EXISTS data_inicio,
    DROP COLUMN IF EXISTS data_fim,
    ADD COLUMN IF NOT EXISTS imagem_caminho VARCHAR(255) NULL DEFAULT NULL;

ALTER TABLE atividades
    ADD COLUMN IF NOT EXISTS imagem_caminho VARCHAR(255) NULL DEFAULT NULL;
