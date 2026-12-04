# Estou aqui — Regras de negócio

O sistema registra o comparecimento a atividades. Conforme a configuração da atividade, o registro serve para contar presenças ou para identificar participantes e validar sua presença por e-mail. O Estou Aqui apura o direito ao certificado e encaminha os destinatários elegíveis ao Certificados MultiRio. A emissão e o envio do certificado ao titular são de responsabilidade exclusiva do Certificados MultiRio.

## 1. Regras consolidadas

| Conceito | Regra |
| --- | --- |
| Evento | Agrupa atividades e pode oferecer certificado próprio. As datas e os horários pertencem às sessões das atividades vinculadas. |
| Atividade | Pode ser independente ou pertencer a um evento. O organizador configura a modalidade de presença no cadastro da atividade. |
| Sessão | É uma realização da atividade, com data, horário de início e duração. Uma atividade pode ter uma ou várias sessões, inclusive em horários diferentes do mesmo dia. |
| Presença simples | A pessoa marca presença sem informar nome ou e-mail. O objetivo é contar comparecimentos. Se a pergunta estatística estiver habilitada, o formulário também apresenta essa pergunta. |
| Presença identificada | A pessoa informa nome e e-mail e confirma a presença por e-mail. A atividade pode contribuir para o certificado do evento. |
| Presença certificada | É uma presença identificada que também oferece certificado próprio da atividade. A emissão depende do mínimo de sessões confirmadas. |
| Pergunta estatística | É uma lista de opções que pode acompanhar qualquer uma das três modalidades. Sua ativação é independente da modalidade. |
| Certificado | Atividades e eventos podem dar direito a certificado. A solicitação é automática quando o participante cumpre os critérios de presença descritos abaixo. |

### Cadastro, imagens e horários

O evento tem título obrigatório. O cadastro e a listagem administrativa do evento dispensam datas próprias de início e término.

Na área administrativa, o organizador consulta os eventos cadastrados e filtra a lista pelo título e pela configuração de certificado. Alterar o título ou a imagem preserva o endereço público do evento. A exclusão permanente exige confirmação e só é permitida quando o evento está sem atividades vinculadas e sem certificado configurado.

O organizador pode selecionar uma imagem ou logotipo opcional para cada evento ou atividade, inclusive para atividades independentes. O cadastro oferece prévia e permite retirar a imagem selecionada. Quando configurada, a imagem do evento aparece no card da página pública do evento. A imagem da atividade aparece em seu card na lista pública de atividades abertas do evento e na página de registro de presença da atividade. A marcação de presença funciona também sem imagem.

No cadastro da atividade, a seção **Datas e horários** reúne as realizações previstas. O organizador informa a data, o horário de início e a duração. Para incluir outra realização da mesma atividade, usa o botão **Adicionar data e horário**.

Por exemplo, a Oficina de Fotografia oferecida das 9h às 11h e das 14h às 16h é uma única atividade com duas sessões. Quem participa pela manhã marca presença no primeiro horário.

### Área administrativa e relatórios de presença

O cadastro de usuário solicita apenas nome e e-mail. Todo usuário cadastrado é administrador.

Uma conta ativa usa **Esqueci a senha** tanto no primeiro acesso quanto para recuperar a senha. O link enviado ao e-mail cadastrado expira em 30 minutos e pode ser usado uma única vez. A senha deve ter pelo menos oito caracteres, uma letra maiúscula e um número.

O atalho **Trocar senha** permite que o administrador autenticado altere a senha da própria conta informando a senha atual, a nova senha e a confirmação. A alteração invalida sessões e links de recuperação anteriores. O administrador entra novamente usando a nova senha.

No gerenciamento de administradores, cada conta tem um e-mail único. O cadastro libera o primeiro acesso e a conta aparece como pendente até o titular definir a senha. Um administrador pode editar dados, ativar contas, desativar outras contas e enviar o link de recuperação para contas habilitadas. A desativação da própria conta exige outro administrador. Alterar o e-mail ou desativar uma conta invalida seu link de recuperação anterior.

O sistema exige login para acessar a área administrativa na rota `/administrador`. Todas as contas administrativas têm acesso a todas as funções, inclusive à gestão de contas e aos relatórios com dados identificados. Nenhuma página pública, inclusive de confirmação ou erro, deve mencionar ou oferecer acesso à administração. Nessa área, o organizador cadastra eventos e atividades e consulta relatórios de presença em dois níveis.

| Relatório | Abrangência |
| --- | --- |
| Atividade | Apresenta as presenças da atividade selecionada, inclusive quando se trata de uma atividade independente. |
| Evento | Reúne as presenças das atividades vinculadas ao evento selecionado. |

Como proposta de apresentação, o relatório da atividade pode detalhar o total por sessão, e o do evento pode exibir o total por atividade e o total geral. A soma representa comparecimentos e pode incluir várias participações da mesma pessoa. As regras para contagem de participantes distintos e tratamento de registros pendentes estão em avaliação na seção 2.

### Horários, links e QR Codes de presença

No cadastro da atividade, o organizador informa quanto tempo após o término a pessoa ainda pode marcar presença. Para cada sessão, o término corresponde ao início acrescido da duração. O prazo final para marcar presença corresponde ao término acrescido do tempo adicional configurado na atividade.

Por exemplo, uma sessão que começa às 14h, dura 90 minutos e concede 30 minutos adicionais termina às 15h30 e aceita marcações até as 16h. O cálculo é feito separadamente para cada sessão, inclusive quando o prazo termina no dia seguinte.

| Acesso | Comportamento |
| --- | --- |
| Link da atividade | Abre a presença da própria atividade. A marcação deve respeitar o prazo da sessão escolhida, inclusive quando a pessoa acessa o link diretamente. |
| Link do evento | Exibe somente as atividades do evento com pelo menos uma sessão aberta para presença no momento do acesso. A pessoa escolhe a atividade e registra presença na sessão habilitada. |

O sistema gera um QR Code para cada evento e um QR Code para cada atividade, inclusive atividades independentes. Ambos devem estar disponíveis para impressão e exposição no local. O QR Code da atividade abre seu link de presença. O QR Code do evento abre o link do evento, que consulta as atividades habilitadas no momento da leitura. Um mesmo cartaz do evento pode, assim, atender a diferentes dias e horários.

A leitura do código abre a página de presença. A marcação ocorre quando a pessoa envia o formulário da sessão escolhida, seguindo a modalidade e o prazo da atividade.

### Configurações do formulário

| Modalidade da atividade | Estatística | O que a pessoa faz |
| --- | --- | --- |
| Simples | Desativada | Marca presença. |
| Simples | Ativada | Marca presença e recebe a pergunta com opções. |
| Identificada | Desativada | Informa nome e e-mail, e valida a presença pelo e-mail. |
| Identificada | Ativada | Informa nome e e-mail, recebe a pergunta com opções e valida a presença pelo e-mail. |
| Certificada | Desativada | Informa nome para o certificado e e-mail, e confirma a presença por e-mail. |
| Certificada | Ativada | Informa os mesmos dados, recebe a pergunta e confirma a presença por e-mail. |

A configuração permite seis combinações. A obrigatoriedade da resposta estatística ainda precisa ser definida.

Nas modalidades identificada e certificada, o organizador configura o prazo de confirmação por e-mail em horas no cadastro da atividade. O prazo começa no envio do formulário de presença e o valor padrão é de 24 horas. A confirmação pode ocorrer após o fechamento da janela de marcação da sessão, desde que esteja dentro desse prazo.

### Certificação automática por presença

O certificado do evento é configurado independentemente da modalidade das atividades. Na atividade, as configurações de certificado próprio só podem existir na modalidade Presença certificada. Essa restrição vale tanto para a interface quanto para os dados salvos. Antes de abrir as presenças, vincula cada certificado ao código de um modelo do Certificados MultiRio e associa os campos variáveis do modelo aos dados disponíveis. Cada oferta que deva gerar um certificado distinto precisa de modelo próprio, pois o emissor identifica o destinatário pelo par modelo e e-mail.

| Configuração | Critério individual |
| --- | --- |
| Atividade com certificado | Usar a modalidade Presença certificada. Configurar quantas sessões distintas devem ser confirmadas, de uma até o total de sessões previstas. Ao atingir o mínimo, a pessoa tem direito a um certificado da atividade. Para horários alternativos da mesma oficina, o organizador pode configurar uma sessão. |
| Evento com certificado | O organizador pode habilitar o certificado ao criar ou editar o evento e vincular atividades depois. A configuração exige o código do modelo e um percentual mínimo maior que 0% e até 100%. Todas as atividades vinculadas de presença identificada ou certificada entram automaticamente no cálculo, inclusive as que não oferecem certificado próprio. |

Para o evento, cada atividade identificada ou certificada vinculada tem o mesmo peso. Uma presença confirmada em qualquer sessão da atividade dá um crédito ao participante, independentemente da meta do certificado próprio da atividade. Com o mesmo e-mail validado, duas sessões da mesma atividade continuam valendo um crédito. O participante se qualifica quando **100 × atividades com presença confirmada ≥ percentual mínimo × total de atividades identificadas ou certificadas do evento**. A comparação usa os valores exatos, inclusive no limite. Atividades simples ficam fora do numerador e do denominador. Uma confirmação pendente não dá crédito ao participante e não altera o denominador.

O cálculo de elegibilidade do evento começa quando existe pelo menos uma atividade vinculada de presença identificada ou certificada. Com zero atividades elegíveis, o certificado permanece configurado e nenhuma solicitação é gerada. Após a primeira solicitação, o certificado continua habilitado e usa o mesmo modelo para preservar o histórico.

O Estou Aqui verifica os dois critérios a cada confirmação válida, inclusive quando a confirmação ocorre após o encerramento da marcação. Ao atingir a meta, registra uma única solicitação por modelo e e-mail normalizado, mesmo com confirmações simultâneas. Os dois certificados são cumulativos quando os respectivos critérios forem atendidos. Uma falha no emissor mantém a presença confirmada.

### Integração com o Certificados MultiRio

O contrato atual, verificado em `certificadosmultirio/routes/api.php`, `ImportacaoApiController` e `CadastroDestinatarios`, recebe **um destinatário por requisição** em `POST /api/v1/destinatarios/importar`, com `Content-Type: application/json` e `Authorization: Bearer <chave_do_modelo>`. O servidor do Estou Aqui usa a chave vinculada ao modelo indicado em `modelo_codigo`, inclusive quando vários modelos pertencem ao mesmo projeto. O corpo abaixo exemplifica um modelo que exige o campo variável fictício `atividade`. Usar as chaves exatas do modelo, no mesmo nível de nome e e-mail. O modelo deve ter uma área de QR Code salva no editor.

```json
{
  "modelo_codigo": "ABC123",
  "destinatario": {
    "nome": "Ana Silva",
    "email": "ana@example.org",
    "atividade": "Oficina de Fotografia"
  }
}
```

| Resposta da importação | Ação do Estou Aqui |
| --- | --- |
| 201, incluído, ou 200, existente com os mesmos dados | Registrar destinatário aceito. O 200 também confirma uma tentativa anterior cuja resposta se perdeu. |
| 409, divergência | Encaminhar para revisão os dados conflitantes do mesmo e-mail no modelo. |
| 401 | Verificar se a chave foi enviada, é válida, está ativa e está vinculada a um modelo. |
| 404 | Conferir se `modelo_codigo` corresponde ao modelo da chave enviada. |
| 400 ou 422 | Exibir a pendência ao organizador. Corrigir, conforme o retorno, o formato da requisição, os campos ou a área de QR Code antes de tentar novamente. |
| Falha de comunicação ou erro temporário do servidor | Manter a solicitação pendente e repetir a mesma importação com intervalo entre tentativas. |

O fluxo do Estou Aqui termina no cadastro do destinatário no Certificados MultiRio. No relatório administrativo da atividade ou do evento, distinguir elegibilidade, importação aceita e pendência de importação com motivo. Guardar modelo, participante, data e resultado das tentativas para conciliação. A chave de API fica restrita ao servidor.

## 2. Brechas e regras propostas para aprovação

As propostas abaixo orientam as decisões de produto. Só passam a integrar as regras consolidadas após aprovação.

| Tema | Situação que exige decisão | Regra proposta |
| --- | --- | --- |
| Unidade de contagem | Uma pessoa pode comparecer a duas sessões da mesma atividade. | Vincular cada registro à sessão. Somar as presenças das sessões para mostrar o total de comparecimentos da atividade. Em sessões identificadas, apurar participantes distintos separadamente, pelo e-mail validado. |
| Repetição na modalidade simples | Dois cliques podem gerar duas marcações. Sem identificação, também é possível voltar ao formulário e registrar outra presença. | Fazer com que o reenvio da mesma operação conte uma vez. Apresentar o indicador como “presenças registradas”. A quantidade de pessoas únicas permanece indeterminada. |
| Abertura e escolha da sessão | O prazo final está definido, mas falta decidir quando a marcação começa. Duas sessões podem estar abertas ao mesmo tempo. | Abrir no horário de início. Se houver duas sessões abertas da mesma atividade, mostrar as datas e os horários para a pessoa escolher. Se nenhuma estiver aberta, informar isso na página acessada. |
| Encerramento da marcação | A pessoa pode abrir o formulário dentro do prazo e enviá-lo depois. | Conferir o horário no envio, usando o mesmo critério nos dois acessos. Aceitar o envio até o instante limite, inclusive. |
| Comprovação de comparecimento | Uma pessoa pode receber o link fora do local. A confirmação por e-mail demonstra acesso à caixa postal, mas sozinha não comprova comparecimento físico. | Decidir se a divulgação do link no local é suficiente ou se a equipe precisa conferir a entrada. |
| Validação por e-mail | Há diferença entre preencher o formulário e concluir a validação. Um endereço digitado errado impede a confirmação e a entrega. | Criar o registro como pendente. Contabilizar a presença identificada após a confirmação por link de uso único. Permitir correção e reenvio enquanto pendente, invalidando o link anterior. |
| Duplicidade identificada | A mesma pessoa pode reenviar o formulário, usar outro endereço ou compartilhar uma caixa postal. | Adotar uma presença confirmada por e-mail e sessão. Reenvios ou novos cliques na confirmação não aumentam a contagem. Decidir se participantes que compartilham endereço precisam de atendimento específico. |
| Estatística | Exigir resposta pode impedir a marcação. Alterar opções durante a coleta pode distorcer o relatório. | Configurar a pergunta, as opções e a obrigatoriedade por atividade. Se a resposta for opcional, distinguir ausência de resposta de uma opção selecionada. Preservar o significado das respostas já recebidas e exibir resultados agregados. |
| Alterações e cancelamentos | Trocar a modalidade depois da primeira presença deixa registros incompatíveis. Cancelar uma sessão pode tornar a meta de um evento impossível de atingir. | Preservar a configuração aplicada às presenças já registradas. Registrar o cancelamento e definir seu efeito no requisito do certificado antes de recalcular a elegibilidade. |
| Dados pessoais e correções | A lista de presenças identificadas contém nomes e e-mails. Um erro de grafia pode seguir para o certificado. | Informar a finalidade da coleta, definir prazo de guarda e permitir revisão do nome antes do encaminhamento ao emissor. |

## 3. Exemplo para validar a regra de certificação

Um evento reúne quatro atividades de presença identificada ou certificada e exige 75% de presença. Ana confirma duas sessões da oficina A e uma da palestra B. Ela soma duas atividades distintas (50%). Ao confirmar a atividade C, chega a três de quatro (75%) e o sistema solicita o certificado do evento. Se A for da modalidade certificada com mínimo de uma sessão, a primeira confirmação em A já gera a solicitação da oficina.

## 4. Decisões prioritárias antes da implementação

1. Como tratar o cancelamento de atividades ou sessões após a abertura, inclusive para certificados já emitidos?
2. A marcação deve abrir no início de cada sessão?
3. Um e-mail poderá representar mais de uma pessoa na mesma sessão?
4. Quem configurará a pergunta estatística e poderá torná-la obrigatória?
5. Por quanto tempo os dados identificados serão mantidos e como será feita a revisão do nome antes do encaminhamento ao emissor?
