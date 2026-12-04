# Prompt para gerar o protótipo do Estou Aqui

Crie um protótipo navegável e responsivo para o **Estou Aqui**, sistema da MultiRio para registrar presença em eventos e atividades. Use o documento anexo **Estou aqui - Regras de negócio** como fonte das regras. Entregue as telas conectadas, com dados fictícios e interações que permitam percorrer os fluxos abaixo. Escreva todos os textos da interface em português do Brasil.

## Área do organizador

Disponibilize a área administrativa autenticada na rota `/administrador`. Todas as contas administrativas têm as mesmas permissões e acesso a todas as funções. Nas páginas públicas, inclusive confirmações e erros, omita qualquer menção ou link à administração.

1. **Eventos.** Mostre uma lista com acesso para criar, editar e consultar um evento. No cadastro, inclua as atividades vinculadas e uma seção **Certificado do evento**. Ao habilitá-la, permita informar o percentual mínimo (maior que 0% e até 100%), vincular o código do modelo do Certificados MultiRio e mapear os campos variáveis exigidos pelo modelo. Mostre automaticamente o total de atividades vinculadas com presença identificada ou certificada. Todas contam, sem seletor manual. Exclua as simples do cálculo e demonstre o bloqueio da habilitação do certificado quando o total elegível for zero.
2. **Atividades.** Mostre uma lista que permita acessar atividades independentes e atividades vinculadas a eventos. No cadastro, inclua a modalidade de presença, a configuração da pergunta estatística e a seção **Datas e horários**, com data, horário de início, duração e botão **Adicionar data e horário**. Permita informar por quanto tempo após o término de cada sessão ainda será possível marcar presença. Ofereça as modalidades **Presença simples**, **Presença identificada** e **Presença certificada**. Nas modalidades identificada e certificada, permita configurar quantas horas a pessoa tem para confirmar por e-mail após enviar o formulário, com padrão de 24 horas. Apenas na certificada, exiba e salve as configurações de certificado próprio, incluindo mínimo de sessões distintas confirmadas, código do modelo e campos variáveis.
3. **Links e QR Codes de presença.** Inclua, nos detalhes do evento e da atividade, acesso para copiar o link público e visualizar o QR Code em uma versão para impressão. O QR Code do evento abre a página de escolha entre atividades com sessão aberta. O QR Code da atividade abre a página de presença daquela atividade, inclusive quando ela é independente.
4. **Relatórios.** No relatório da atividade, mostre comparecimentos por sessão e participantes identificados distintos. No relatório do evento, mostre comparecimentos por atividade e o total geral, além do progresso individual da certificação. Exiba confirmações pendentes em separado. Para cada participante, mostre a sua situação de elegibilidade e, quando houver solicitação, o andamento da importação. Demonstre **Atingiu o mínimo**, **Destinatário cadastrado** e **Pendência de importação**, com o motivo. Restrinja nomes, e-mails e detalhes de pendências às telas administrativas.

## Área do participante

1. **Acesso pelo evento.** Exiba apenas as atividades com pelo menos uma sessão aberta para marcação. Se houver mais de uma sessão aberta da atividade escolhida, apresente datas e horários para seleção. A falta de sessões abertas deve ter um estado próprio.
2. **Acesso direto pela atividade.** Mostre o nome da atividade e a sessão. Demonstre uma sessão aberta e o estado de marcação encerrada, inclusive quando o prazo expira antes do envio do formulário.
3. **Formulários de presença.** Demonstre as seis combinações das três modalidades, com ou sem pergunta estatística. Na presença simples, permita concluir sem nome ou e-mail. Na identificada e na certificada, peça nome e e-mail. Explique a finalidade conforme a certificação disponível, informe que a confirmação será feita por e-mail e mostre os estados **Aguardando confirmação** e **Presença confirmada**. Simule a abertura do link de confirmação para que o fluxo possa ser testado no protótipo.

## Cenário de demonstração

Crie um evento com três atividades de presença identificada e uma de presença certificada. Configure a meta do evento em 75% das quatro atividades. A atividade certificada é uma oficina oferecida em dois horários e tem certificado próprio com mínimo de uma sessão. Inclua também uma atividade com presença simples que fica fora do cálculo.

- Ana confirma presença nos dois horários da oficina e em uma palestra. Mostre dois comparecimentos e uma participante distinta na oficina. No evento, mostre duas de quatro atividades confirmadas (50%). A oficina já atende ao critério do certificado próprio.
- Ana confirma uma terceira atividade. Atualize o relatório para três de quatro (75%) e indique que ela atingiu o mínimo para o certificado do evento. Demonstre os dois certificados com modelos diferentes.
- Demonstre um destinatário cadastrado e um conflito de dados que exige revisão. A demonstração da integração termina na importação do destinatário. A emissão e o envio do certificado pertencem ao Certificados MultiRio.

## Apresentação e entrega

- Priorize o uso pelo celular nas telas públicas e a leitura dos formulários e relatórios nas telas administrativas. Use rótulos claros, contraste legível, navegação por teclado e mensagens que indiquem o próximo passo. Use texto junto com cor para comunicar estados.
- Se houver identidade visual fornecida, aplique-a. Caso contrário, use um visual institucional simples e consistente, com espaços de leitura confortáveis e foco nas ações da página.
- Use dados fictícios para participantes, eventos, códigos de modelo e situações da integração. Simule as operações no protótipo e mantenha credenciais e serviços reais fora da demonstração.
- Aplique as regras consolidadas do anexo. Quando depender de uma decisão ainda aberta, identifique a escolha como **Hipótese para validação** em uma nota do protótipo. Isso vale, por exemplo, para a abertura da janela de marcação, a obrigatoriedade da pergunta estatística e o tratamento de cancelamentos.
- Entregue o protótipo com os dois fluxos acessíveis e informe os endereços de início na documentação de entrega. Mantenha os links e QR Codes dos participantes direcionados às páginas públicas.
