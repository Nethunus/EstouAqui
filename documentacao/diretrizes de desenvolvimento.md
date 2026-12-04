# Diretrizes de desenvolvimento

## Escopo e decisões

- Execute o pedido diretamente quando o resultado estiver definido. Resolva escolhas técnicas locais e reversíveis conforme os padrões existentes, sem pedir confirmação a cada etapa.
- Pergunte quando faltar uma decisão de negócio, houver conflito de requisitos ou uma ação destrutiva ou externa não estiver autorizada. Reúna dúvidas relacionadas e prossiga no trabalho independente da resposta.
- Mantenha o escopo solicitado. Não acrescente funcionalidades, refatorações amplas ou melhorias opcionais sem necessidade para a entrega.

## Leitura e contexto

- Consulte estas diretrizes e as regras de negócio somente quando necessário para a tarefa, lendo apenas os trechos pertinentes e suas dependências. Reutilize o conteúdo já disponível no contexto, inclusive entre tarefas, sem leitura integral obrigatória. Antes de reutilizá-lo, confira se o documento mudou por metadados, hash ou diff; havendo mudanças, releia apenas os trechos alterados relevantes e suas dependências. Se o contexto tiver sido perdido ou estiver incompleto, recupere somente as informações necessárias.
- Localize os códigos RN aplicáveis e consulte o mapa de relacionamentos para encontrar telas, componentes e tabelas. Confirme as referências no código; amplie a busca quando o mapa estiver incompleto ou desatualizado.
- Prefira buscas por caminhos, símbolos e trechos relevantes. Evite carregar arquivos extensos, históricos, logs ou diretórios inteiros sem necessidade; exclua dependências e arquivos gerados das buscas comuns.
- Agrupe leituras independentes e limite a saída das ferramentas ao necessário. Diante de falha, investigue a causa ou use uma alternativa, evitando repetir chamadas idênticas sem nova evidência.

## Implementação e banco de dados

- Use PHP com Laravel e MariaDB 11.8.2, com tabelas e colunas em português. O banco do Estou Aqui se chama `estouaqui` em todos os ambientes. Mantenha credenciais locais no .env, fora do controle de versão.
- Não use migrations. Quando houver alteração de banco, entregue SQL em SQL/, com data e hora no nome, para execução pelo usuário em todos os ambientes. Explique ordem, pré-requisitos e efeitos relevantes. Não gere SQL quando a tarefa não alterar o banco.
- Reutilize componentes e classes CSS existentes. Crie elementos compartilhados quando houver reutilização concreta, evitando duplicação e abstrações desnecessárias.
- Preserve fielmente o HTML de referência: hierarquia, tipografia, cores, dimensões, espaçamentos, bordas, componentes, disposição e responsividade, inclusive com dados reais e permissões.

## Validação proporcional ao impacto

- Verifique o comportamento alterado e os fluxos diretamente afetados. Use testes existentes e acrescente testes de comportamento quando necessários para prevenir regressões; ajustes simples de texto ou estilo podem ser validados por inspeção e renderização.
- Em mudanças de interface, compare a área afetada com o HTML de referência, incluindo os estados e tamanhos relevantes. Alterações em componentes compartilhados exigem conferir as telas que os utilizam.
- Preserve as verificações de autorização por projeto, integridade de dados, emissão, preservação de certificados e contratos da API sempre que afetadas. Amplie a validação em mudanças transversais, falhas ou risco de regressão.
- Após resultados satisfatórios, não repita verificações sem nova alteração ou evidência. Registre limitações e testes pendentes; nunca declare uma validação que não foi executada.

## Documentação e prompts

- Acrescente uma entrada concisa por tarefa executada em documentacao/registro-de-tarefas.md, com data e hora de America/Sao_Paulo, resultado, validações relevantes e códigos RN aplicáveis. Para tarefas de processo sem efeito funcional, indique “Não se aplica”. Preserve o histórico; não o releia integralmente para acrescentar uma entrada.
- Atualize as regras de negócio quando houver comportamento novo ou alterado solicitado pelo usuário, preservando os códigos existentes. Dúvidas, manutenção técnica e orientações de processo não geram regras funcionais artificiais.
- Mantenha o arquivo de relacionamentos entre regras, telas, componentes e banco. A cada função desenvolvida, confira e atualize somente os vínculos afetados; se não houver mudança, não reescreva o mapa.
- Implemente diretamente quando esse for o pedido. Gere um prompt separado apenas quando solicitado ou quando a entrega for destinada a outro agente. Salve os prompts produzidos em documentacao/prompt.
- Escreva prompts executáveis por um agente Sol Leve, com objetivo, referências exatas, regras aplicáveis, comportamento esperado e critérios de aceite. Inclua detalhes de design, HTML, CSS e componentes necessários, sem copiar documentos inteiros ou repetir instruções permanentes.

## Comunicação

- Use atualizações breves sobre descobertas, impedimentos e decisões relevantes. Na entrega, resuma o resultado, os arquivos principais, as verificações e eventuais pendências; evite reproduzir código, logs ou documentos já salvos.
- Informe o saldo de tokens somente quando uma ferramenta ou métrica confiável o disponibilizar. Não estime o saldo nem faça buscas adicionais apenas para tentar descobri-lo; quando solicitado e indisponível, diga isso claramente.
- Economize contexto e trabalho repetido, sem omitir requisitos, validações necessárias ou informações essenciais para revisão.
