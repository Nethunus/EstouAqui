# Guia de Desenvolvimento — Estou Aqui (MultiRio)

Este documento reúne o mapeamento completo dos protótipos, o sistema de design, as regras de negócio consolidadas e as orientações técnicas para dar continuidade à implementação do **Estou Aqui**, sistema da MultiRio para registro de presença e solicitação automática de certificados em eventos e atividades.

---

## 1. Estrutura do Pacote Exportado

| Caminho | Finalidade |
| --- | --- |
| `DESIGN.md` | Fonte oficial dos tokens de cor, tipografia, espaçamento, raios, elevação e diretrizes de voz. |
| `tailwind.config.js` | Configuração Tailwind compartilhada por todas as telas, componentes e pelo Guia de Estilos. |
| `html/GuiaDeEstilos.html` | Guia visual interativo com paleta, escala tipográfica, botões, badges, inputs e alertas. |
| `components/*.html` | Sticker sheets dos componentes reutilizáveis (`alert`, `badge`, `button`, `card`, `input-field`, `table`). |
| `screens/` | Protótipos navegáveis em HTML/Tailwind com dados fictícios e interações simuladas em JavaScript. |
| `uploads/regras-de-negocio-3645f7.md` | Documento-fonte atualizado com as regras de negócio consolidadas e pendências de produto. |
| `uploads/logo_estou_aqui-3e3d87.png` | Logotipo oficial do sistema Estou Aqui. |

---

## 2. Arquitetura de Rotas e Isolamento

O sistema possui **duas áreas completamente separadas por URL**:

1. **Área Pública do Participante** (`/e/:eventoSlug` e `/a/:atividadeSlug`)
   - Mobile-first (`390px`), sem barra de navegação administrativa.
   - **Regra crítica de isolamento:** nenhuma página pública — inclusive estados de sucesso, confirmação pendente, erro ou prazo encerrado — pode exibir links, botões ou menções à área administrativa ou ao hub de protótipo.
   - Telas do protótipo:
     - `screens/participante-evento/AcessoEvento.html` — Leitura do QR Code do evento; exibe somente atividades com pelo menos uma sessão aberta no momento do acesso.
     - `screens/participante-atividade/AcessoAtividade.html` — Leitura do QR Code/link direto da atividade (vinculada ou independente); contempla as 6 combinações de formulário e o estado de prazo encerrado.

2. **Área Administrativa Autenticada** (`/administrador/*`)
   - Desktop-first (`1280px`) responsiva.
   - **Sem perfis distintos:** existe apenas o papel de **Administrador**, com acesso completo a todas as funções (eventos, atividades, relatórios e gestão de outros administradores).
   - O cabeçalho autenticado exibe o logotipo, navegação principal (`Eventos`, `Atividades`, `Relatórios`, `Administradores`), o **nome do usuário logado** e os atalhos **Trocar senha** e **Sair**.
   - Telas do protótipo:
     - **Autenticação e Conta:**
       - `screens/admin-login/Login.html`
       - `screens/admin-esqueci-senha/EsqueciSenha.html`
       - `screens/admin-trocar-senha/TrocarSenha.html`
       - `screens/admin-administradores/Administradores.html`
     - **Gestão de Eventos e Atividades:**
       - `screens/admin-eventos/EventosLista.html`
       - `screens/admin-evento-form/EventoCadastro.html`
       - `screens/admin-atividades/AtividadesLista.html`
       - `screens/admin-atividade-form/AtividadeCadastro.html`
       - `screens/admin-qr-impressao/QrCodeImpressao.html`
     - **Relatórios e Integração:**
       - `screens/admin-relatorio-evento/RelatorioEvento.html`
       - `screens/admin-relatorio-atividade/RelatorioAtividade.html`
   - Hub de navegação do protótipo (apenas para demonstração): `screens/hub-prototipo/InicioPrototipo.html`.

---

## 3. Design System e Identidade Visual

- **Cores principais (`tailwind.config.js` / `DESIGN.md`):**
  - `light-primary`: `#0036A3` (`on-primary`: `#FFFFFF`) / `light-primary-container`: `#005CA9`
  - `light-secondary`: `#A43E00` (`on-secondary`: `#FFFFFF`) / `light-secondary-container`: `#FFEDE7`
  - `light-tertiary`: `#7F005D` (`on-tertiary`: `#FFFFFF`) / `light-tertiary-container`: `#FFD8EA`
  - Estados semânticos: `success` (`#146C2E`), `warning` (`#8F4B00`), `light-error` (`#BA1A1A`) sempre acompanhados de ícone e texto explícito em `pt-BR`.
- **Tipografia:**
  - Títulos: `Wix Madefor Display`
  - Interface e corpo: `Instrument Sans`
  - Códigos de modelo, rotas e métricas tabulares (`tabular-nums`): `Spline Sans Mono`
- **Acessibilidade:** contraste mínimo WCAG AA (4.5:1) e alvos de toque mínimos de `44×44px` em botões e campos interativos.

---

## 4. Regras de Negócio Essenciais para o Backend

### 4.1 Modalidades e Formulários (6 combinações)
Cada atividade escolhe **1 modalidade** × **Pergunta estatística (ativada/desativada)**:
1. **Presença simples:** não solicita nome nem e-mail; apenas contabiliza comparecimentos. Nunca gera certificado da atividade nem conta no certificado do evento.
2. **Presença identificada:** solicita nome e e-mail, envia link de confirmação por e-mail de uso único. Conta para o certificado do evento, **não** oferece certificado próprio da atividade.
3. **Presença certificada:** presença identificada que **também** oferece certificado próprio da atividade (única modalidade em que a seção *Certificado da atividade* pode existir na UI e no banco de dados).

### 4.2 Eventos, Sessões, Imagens e Janelas de Presença
- **Eventos sem datas próprias:** eventos não possuem data de início nem data de fim; as datas e horários pertencem exclusivamente às sessões das atividades que o compõem.
- **Imagem opcional (evento e atividade):** tanto eventos quanto atividades podem conter uma imagem (normalmente logotipo ou imagem representativa), exibida junto ao card na interface pública para quem vai registrar presença.
- Uma atividade pode ter 1 ou N sessões (`data`, `horário de início`, `duração`).
- Prazo final por sessão = `início + duração + tempo adicional configurado na atividade` (cálculo individual por sessão, inclusive virando a meia-noite).
- A validação do prazo ocorre no servidor no momento do envio do formulário.
- O QR Code do evento consulta dinamicamente as atividades vinculadas que possuem ao menos uma sessão aberta no instante do acesso.

### 4.3 Motor de Certificação Automática
- **Certificado da atividade (somente `Presença certificada`):** exige atingir o mínimo de sessões distintas confirmadas (de 1 até o total de sessões) pelo mesmo e-mail validado.
- **Certificado do evento:**
  - Todas as atividades vinculadas com modalidade `Presença identificada` ou `Presença certificada` entram **automaticamente** no denominador e no cálculo (sem seleção manual).
  - Só é possível habilitar o certificado do evento quando existir pelo menos 1 atividade identificada ou certificada vinculada.
  - Cada atividade identificada/certificada vale **1 crédito** ao participante após confirmação de pelo menos 1 sessão (duas sessões da mesma atividade continuam valendo 1 crédito).
  - Regra de elegibilidade exata:
    `100 × atividades_confirmadas >= percentual_minimo × total_atividades_identificadas_ou_certificadas`
  - Atividades `Presença simples` e confirmações pendentes não entram no numerador nem no denominador.
- **Idempotência:** gerar no máximo 1 solicitação por par `(modelo_codigo, email_normalizado)` mesmo sob confirmações simultâneas. Uma falha no emissor nunca cancela a presença confirmada.

### 4.4 Integração com Certificados MultiRio
- Endpoint atual: `POST /api/v1/destinatarios/importar` (`Content-Type: application/json`, `Authorization: Bearer <chave>` — chave restrita ao servidor).
- Payload envia 1 destinatário por requisição com `modelo_codigo` e objeto `destinatario` contendo `nome`, `email` e os campos variáveis mapeados no mesmo nível.
- Tratamento de respostas:
  - `201` ou `200` (mesmos dados): marcar destinatário como importado/aceito.
  - `409`: sinalizar divergência de dados para revisão do administrador.
  - `400`, `401`, `404`, `422`: registrar pendência com o motivo retornado para correção de credencial, modelo, campos ou área de QR Code.
  - Erro temporário / falha de rede: manter na fila pendente e reprocessar com intervalo entre tentativas.
- Os relatórios devem distinguir claramente: *Elegível*, *Importação aceita*, *Emissão confirmada*, *Envio confirmado* e *Pendente (com motivo)*.

---

## 5. Decisões em Aberto para Alinhamento antes da Produção

Antes de fechar as regras definitivas de banco de dados e filas, confirmar com o time de produto (conforme Seção 4 de `uploads/regras-de-negocio-3645f7.md`):
1. Tratamento de cancelamento de atividades ou sessões após abertura (inclusive certificados já emitidos).
2. Horário exato de abertura da marcação (no início da sessão ou com antecedência) e janela limite para confirmar o e-mail após o envio.
3. Política para compartilhamento do mesmo endereço de e-mail por mais de uma pessoa na mesma sessão.
4. Obrigatoriedade ou opcionalidade da resposta na pergunta estatística.
5. Política de LGPD/guarda e quem pode corrigir nomes/registros identificados antes do envio ao emissor.

---

## 6. Ordem Recomendada de Implementação para a Próxima IA

1. **Base do Projeto & Design Tokens:** configurar o frontend consumindo `tailwind.config.js` e os padrões de `html/GuiaDeEstilos.html` e `components/*.html`.
2. **Autenticação & Administradores (`/administrador`):** implementar login, recuperação/troca de senha, sessão do usuário no cabeçalho e CRUD de administradores (papel único).
3. **Eventos, Atividades & Sessões:** implementar validações de modalidade (`simples`, `identificada`, `certificada`), sessões múltiplas, prazo adicional e geração de links/QR Codes públicos.
4. **Fluxo Público (`/e/:slug` e `/a/:slug`):** implementar marcação de presença, validação de prazo no envio, fluxo de confirmação por e-mail (token de uso único) e garantia de isolamento total da área administrativa.
5. **Motor de Certificação & Integração MultiRio:** implementar apuração automática de elegibilidade, fila idempotente para `POST /api/v1/destinatarios/importar`, retentativas e relatórios detalhados de evento e atividade.
