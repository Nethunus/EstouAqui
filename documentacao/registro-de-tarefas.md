# Registro de tarefas

## 2026-12-02 15:42 — Limpeza da cópia do Certificados MultiRio

- Removidos a instância Laravel do Certificados MultiRio e seu repositório Git local. Os hashes do .env e dos três arquivos de documentação do Estou Aqui foram conferidos após a limpeza. A listagem final confirmou a ausência do diretório .git.
- Regras aplicáveis. Não se aplica.

## 2026-12-02 15:47 — Comparação das regras do protótipo

- A comparação binária confirmou que a cópia das regras de negócio no protótipo é idêntica ao original. A síntese no guia de desenvolvimento tem omissões e trata decisões pendentes como requisitos.
- Regras aplicáveis. Não se aplica.

## 2026-12-02 16:36 — Decisões sobre confirmação, certificados e administração

- Atualizadas as regras e a documentação do protótipo. O Estou Aqui encaminha destinatários elegíveis. O Certificados MultiRio emite e envia os certificados. A confirmação por e-mail tem prazo configurável por atividade, com padrão de 24 horas a partir do envio do formulário. As contas administrativas têm acesso a todas as funções após o login.
- Regras aplicáveis, sem códigos no documento. Área administrativa, confirmação por e-mail e integração com o Certificados MultiRio.

## 2026-12-04 14:25 — Adoção das diretrizes de desenvolvimento

- Lido o documento indicado pelo usuário e adotado como referência para o desenvolvimento do projeto.
- Regras aplicáveis. Não se aplica.

## 2026-12-04 14:32 — Banco inicial do Estou Aqui

- Entregue o SQL de criação das 11 tabelas em `SQL/20261204_1429_criacao_estouaqui.sql`. Corrigido o nome do banco para `estouaqui` na diretriz do projeto.
- Em instância temporária do MariaDB 11.8.2, foram verificadas criação, reexecução, presença simples, confirmação identificada em atividade certificada e rejeição de solicitação repetida por modelo e e-mail normalizado.
- Regras aplicáveis, sem códigos no documento. Administração, eventos, atividades, sessões, estatística, confirmação e encaminhamento de destinatários.

## 2026-12-04 14:40 — Cadastro de usuários administradores

- Ajustados o SQL inicial e as regras para o cadastro por nome e e-mail. Todo usuário cadastrado é administrador. O SQL complementar permite cadastrar contas e atualizar ambientes que já executaram a criação inicial.
- Validados no MariaDB 11.8.2 o cadastro sem senha inicial, a reexecução com o mesmo e-mail e a preservação da senha e do estado de uma conta existente.
- Regra aplicável, sem código no documento. Área administrativa.

## 2026-12-04 14:55 — Login e recuperação de senha

- Implementados o login administrativo em `/administrador`, a recuperação e o primeiro acesso por link de uso único e uma página protegida para verificar a sessão.
- Conferidas as telas no Edge em largura de celular e desktop. A suíte passou com 6 testes e 55 asserções, usando SQLite em memória e transporte de e-mail em memória. A execução do SQL complementar e o envio por SMTP real ficaram pendentes.
- Regra aplicável, sem código no documento. Área administrativa.

## 2026-12-04 15:09 — Nome do remetente da recuperação de senha

- Ajustado o nome de exibição do remetente para Estou Aqui na configuração de e-mail. O cabeçalho da mensagem de recuperação foi conferido com o transporte em memória, e os 6 testes passaram.
- Regra aplicável, sem código no documento. Área administrativa.

## 2026-12-04 15:19 — Home e gerenciamento de administradores

- Criados o cabeçalho e o rodapé compartilhados da área autenticada. A home tem o interior vazio. O gerenciamento oferece indicadores, busca, filtros, cadastro, edição, ativação, desativação e envio de link de recuperação, usando as tabelas existentes.
- Conferidos o layout no Edge para desktop e celular e os fluxos autenticados em 9 testes com 95 asserções, usando SQLite em memória e notificações simuladas. O envio por SMTP real ficou pendente.
- Regra aplicável, sem código no documento. Área administrativa.

## 2026-12-04 15:23 — Troca de senha pelo cabeçalho

- Ligado o atalho **Trocar senha** à tela autenticada. A troca confirma a senha atual, revoga sessões e links de recuperação antigos e exige login com a nova senha.
- Conferido o layout no Edge em desktop e celular. A suíte passou com 11 testes e 136 asserções, usando SQLite em memória.
- Regra aplicável, sem código no documento. Área administrativa.

## 2026-12-04 15:29 — Tela Criar Evento

- Implementado o cadastro autenticado em `/administrador/eventos/criar`, acessível pelo menu Eventos. O formulário valida título e período e grava na tabela `eventos`.
- Conferida a tela no navegador em desktop e em 390 px. A suíte passou com 14 testes e 160 asserções, usando SQLite em memória.
- Regras aplicáveis, sem códigos no documento. Área administrativa e certificação automática por presença.

## 2026-12-04 16:03 — Regras de evento e atividade do protótipo

- Registradas as datas e os horários nas sessões das atividades e a imagem opcional nos cadastros e cards públicos de evento e atividade. O SQL complementar em `SQL/20261204_1603_eventos_atividades.sql` remove as datas próprias de evento e acrescenta a referência das imagens.
- Validado em instância temporária do MariaDB 11.8.2. A correção é reexecutável, preserva os vínculos e as sessões, e aceita registros com e sem imagem. A aplicação da correção depende da atualização do cadastro de eventos no Laravel.
- Regras aplicáveis, sem códigos no documento. Evento, atividade, sessão e registro público de presença.

## 2026-12-04 16:10 — Atualização da tela Criar Evento

- Retirados do formulário e da gravação os campos de data do evento. Adicionada a seleção opcional de imagem, com prévia, remoção antes do envio, validação do arquivo e gravação do caminho em `eventos.imagem_caminho`.
- Conferidos a prévia, a remoção e o layout no Edge em 1280 e 390 px. A suíte passou com 15 testes e 170 asserções em SQLite, com armazenamento simulado nos testes de upload. O cadastro requer o SQL complementar `SQL/20261204_1603_eventos_atividades.sql` no banco do ambiente.
- Regras aplicáveis, sem códigos no documento. Cadastro, imagens e horários de evento.

## 2026-12-04 16:21 — Gerenciamento de eventos

- Criada a lista autenticada em `/administrador/eventos`, com paginação, busca por título e filtro por certificado. A edição permite alterar título e imagem preservando o endereço público. A exclusão exige confirmação e fica bloqueada para eventos com atividades vinculadas ou certificado configurado.
- Conferidos no Edge o layout em 1280 e 390 px, a remoção da imagem na edição e a tela de confirmação. A suíte passou com 18 testes e 229 asserções, usando SQLite em memória.
- Regras aplicáveis, sem códigos no documento. Cadastro, consulta, imagem, endereço público e exclusão de eventos.

## 2026-12-04 16:28 — Retorno à lista após criar evento

- Após salvar um evento, o cadastro redireciona para `/administrador/eventos` e exibe a confirmação na lista. A suíte passou com 18 testes e 230 asserções.
- Regras aplicáveis, sem códigos no documento. Cadastro e consulta de eventos.

## 2026-12-04 16:30 — Certificado de evento sem atividades vinculadas

- Habilitada a configuração do certificado ao criar ou editar o evento com zero atividades. A oferta usa o código do modelo e o percentual mínimo e é gravada na tabela existente. As atividades identificadas ou certificadas poderão ser vinculadas depois.
- Conferidos o cadastro e a edição no Edge em desktop e celular. A suíte passou com 21 testes e 262 asserções em SQLite em memória.
- Regras aplicáveis, sem códigos no documento. Cadastro de eventos e certificação automática por presença.

## 2026-12-04 16:36 — Alinhamento das ações na lista de eventos

- Botões Editar e Excluir posicionados à direita dos dados de cada evento. Em telas estreitas, os botões ficam empilhados na mesma coluna à direita. Alinhamento conferido no Edge em quatro larguras de 320 a 1280 px.
- Regras aplicáveis. Não se aplica.
