-- Estou Aqui | criação inicial | MariaDB 11.8.2
-- Importar o arquivo inteiro com uma conta com privilégio CREATE em estouaqui.*.
-- Reexecutável em uma instalação deste mesmo arquivo. IF NOT EXISTS não migra
-- estruturas de outras versões. Nenhuma credencial ou conta inicial é inserida.
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS estouaqui CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE estouaqui;

-- Cada usuário cadastrado é administrador. O cadastro recebe nome e e-mail.
-- A senha é definida pelo titular no primeiro acesso por link de definição.
CREATE TABLE IF NOT EXISTS administradores (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(254) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NULL DEFAULT NULL,
    ativo BOOLEAN NOT NULL DEFAULT TRUE,
    ultimo_acesso_em DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS recuperacoes_senha (
    administrador_id BIGINT UNSIGNED PRIMARY KEY,
    token_hash BINARY(32) NOT NULL UNIQUE,
    expira_em DATETIME NOT NULL,
    FOREIGN KEY (administrador_id) REFERENCES administradores(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Os slugs estáveis identificam os links públicos e os cartazes com QR Code.
CREATE TABLE IF NOT EXISTS eventos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    slug VARCHAR(191) NOT NULL UNIQUE,
    data_inicio DATE NOT NULL,
    data_fim DATE NOT NULL,
    CHECK (data_fim >= data_inicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS atividades (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    evento_id BIGINT UNSIGNED NULL,
    nome VARCHAR(255) NOT NULL,
    slug VARCHAR(191) NOT NULL UNIQUE,
    modalidade ENUM('simples','identificada','certificada') NOT NULL,
    minutos_adicionais INT UNSIGNED NOT NULL DEFAULT 0,
    prazo_confirmacao_horas INT UNSIGNED NOT NULL DEFAULT 24,
    UNIQUE (id, modalidade),
    INDEX (evento_id, modalidade),
    CHECK (prazo_confirmacao_horas > 0),
    FOREIGN KEY (evento_id) REFERENCES eventos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sessoes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    atividade_id BIGINT UNSIGNED NOT NULL,
    inicio_em DATETIME NOT NULL,
    duracao_minutos INT UNSIGNED NOT NULL,
    CHECK (duracao_minutos > 0),
    UNIQUE (atividade_id, id),
    INDEX (atividade_id, inicio_em),
    FOREIGN KEY (atividade_id) REFERENCES atividades(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Uma pergunta por atividade. Para preservar respostas históricas, desativar
-- opções antigas em vez de alterar seu significado depois do uso.
CREATE TABLE IF NOT EXISTS perguntas_estatisticas (
    atividade_id BIGINT UNSIGNED PRIMARY KEY,
    enunciado VARCHAR(500) NOT NULL,
    ativa BOOLEAN NOT NULL DEFAULT TRUE,
    obrigatoria BOOLEAN NOT NULL DEFAULT FALSE,
    FOREIGN KEY (atividade_id) REFERENCES atividades(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS opcoes_estatisticas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    atividade_id BIGINT UNSIGNED NOT NULL,
    texto VARCHAR(255) NOT NULL,
    ordem INT UNSIGNED NOT NULL,
    ativa BOOLEAN NOT NULL DEFAULT TRUE,
    UNIQUE (atividade_id, id),
    FOREIGN KEY (atividade_id) REFERENCES perguntas_estatisticas(atividade_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A aplicação calcula o vencimento a partir do envio, independentemente do fim
-- da sessão. O hash SHA-256 guarda somente o resumo do token de confirmação.
CREATE TABLE IF NOT EXISTS presencas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    atividade_id BIGINT UNSIGNED NOT NULL,
    sessao_id BIGINT UNSIGNED NOT NULL,
    modalidade ENUM('simples','identificada','certificada') NOT NULL,
    opcao_id BIGINT UNSIGNED NULL,
    chave_envio UUID NOT NULL UNIQUE,
    registrada_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    nome VARCHAR(255) NULL,
    email VARCHAR(254) NULL,
    email_normalizado VARCHAR(254) COLLATE utf8mb4_bin AS (LOWER(TRIM(email))) STORED,
    token_hash BINARY(32) NULL UNIQUE,
    expira_em DATETIME NULL,
    confirmada_em DATETIME NULL,
    FOREIGN KEY (atividade_id, modalidade) REFERENCES atividades(id, modalidade),
    FOREIGN KEY (atividade_id, sessao_id) REFERENCES sessoes(atividade_id, id),
    FOREIGN KEY (atividade_id, opcao_id) REFERENCES opcoes_estatisticas(atividade_id, id),
    INDEX (atividade_id, email_normalizado, confirmada_em),
    INDEX (sessao_id, confirmada_em),
    CHECK ((modalidade = 'simples' AND nome IS NULL AND email IS NULL
            AND token_hash IS NULL AND expira_em IS NULL AND confirmada_em IS NULL)
        OR (modalidade IN ('identificada','certificada') AND nome IS NOT NULL AND TRIM(nome) <> ''
            AND email IS NOT NULL AND TRIM(email) <> '' AND expira_em IS NOT NULL
            AND expira_em > registrada_em AND
            ((confirmada_em IS NULL AND token_hash IS NOT NULL) OR
             (confirmada_em BETWEEN registrada_em AND expira_em AND confirmada_em IS NOT NULL AND token_hash IS NULL))))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Código exclusivo entre ofertas de evento e atividade. chave_referencia aponta
-- para um segredo no servidor. mapeamento_campos relaciona variável a fonte.
-- Na atividade, validar o mínimo contra o total de sessões na mesma transação.
-- O evento pode configurar a oferta antes de vincular atividades elegíveis.
CREATE TABLE IF NOT EXISTS ofertas_certificado (
    modelo_codigo VARCHAR(100) PRIMARY KEY,
    evento_id BIGINT UNSIGNED NULL UNIQUE,
    atividade_id BIGINT UNSIGNED NULL UNIQUE,
    modalidade ENUM('simples','identificada','certificada') NULL,
    minimo_sessoes INT UNSIGNED NULL,
    percentual_minimo DECIMAL(5,2) NULL,
    chave_referencia VARCHAR(255) NOT NULL,
    mapeamento_campos JSON NOT NULL CHECK (JSON_TYPE(mapeamento_campos) = 'OBJECT'),
    FOREIGN KEY (evento_id) REFERENCES eventos(id),
    FOREIGN KEY (atividade_id, modalidade) REFERENCES atividades(id, modalidade),
    CHECK ((evento_id IS NOT NULL AND atividade_id IS NULL AND modalidade IS NULL
            AND minimo_sessoes IS NULL AND percentual_minimo IS NOT NULL
            AND percentual_minimo > 0 AND percentual_minimo <= 100)
        OR (evento_id IS NULL AND atividade_id IS NOT NULL AND modalidade IS NOT NULL
            AND modalidade = 'certificada' AND minimo_sessoes IS NOT NULL
            AND minimo_sessoes >= 1 AND percentual_minimo IS NULL))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Uma linha por destinatário elegível em cada modelo. Preservar o destinatário
-- enviado (nome, email, variáveis) para repetir o mesmo pedido após falha.
CREATE TABLE IF NOT EXISTS solicitacoes_certificado (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    modelo_codigo VARCHAR(100) NOT NULL,
    destinatario JSON NOT NULL,
    email_normalizado VARCHAR(254) COLLATE utf8mb4_bin
        AS (LOWER(TRIM(JSON_VALUE(destinatario, '$.email')))) STORED,
    elegivel_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    situacao ENUM('pendente','aceita','revisao') NOT NULL DEFAULT 'pendente',
    motivo TEXT NULL,
    proxima_tentativa_em DATETIME NULL,
    UNIQUE (modelo_codigo, email_normalizado),
    INDEX (situacao, proxima_tentativa_em),
    CHECK (email_normalizado IS NOT NULL AND email_normalizado <> ''),
    CHECK (JSON_VALUE(destinatario, '$.nome') IS NOT NULL AND TRIM(JSON_VALUE(destinatario, '$.nome')) <> ''),
    FOREIGN KEY (modelo_codigo) REFERENCES ofertas_certificado(modelo_codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tentativas_importacao (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    solicitacao_id BIGINT UNSIGNED NOT NULL,
    iniciada_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    concluida_em DATETIME NULL,
    status_http SMALLINT UNSIGNED NULL,
    resultado TEXT NULL,
    INDEX (solicitacao_id, iniciada_em),
    CHECK (status_http IS NULL OR status_http BETWEEN 100 AND 599),
    FOREIGN KEY (solicitacao_id) REFERENCES solicitacoes_certificado(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
