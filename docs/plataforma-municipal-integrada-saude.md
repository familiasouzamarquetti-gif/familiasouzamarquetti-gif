# Plataforma Municipal Integrada de Saude

Municipio de Minas Gerais com aproximadamente 17 mil habitantes

## 1. Visao reformulada

O projeto deixa de ser apenas um Sistema Municipal de Regulacao em Saude e passa a ser uma Plataforma Municipal Integrada de Saude, formada por um cadastro unico do cidadao, prontuario eletronico municipal, regulacao, agendamento, exames, transporte sanitario, farmacia municipal quando aplicavel, relatorios e inteligencia de gestao.

A plataforma deve organizar o cuidado municipal sem competir com os sistemas oficiais do SUS. O desenho deve considerar o e-SUS APS/PEC como referencia principal para a Atencao Primaria a Saude, evitar retrabalho nas UBS e permitir integracao futura quando houver viabilidade tecnica, juridica e operacional.

Objetivos principais:

- Manter cadastro unico do cidadao, evitando duplicidade.
- Apoiar o cuidado longitudinal na APS.
- Organizar atendimentos de demanda espontanea, pronto atendimento e pronto socorro.
- Gerar solicitacoes regulatorias diretamente a partir do prontuario.
- Permitir contrarreferencia e retorno da informacao especializada para a UBS.
- Dar visibilidade a linhas de cuidado, pacientes cronicos, gestantes, criancas, idosos e saude mental.
- Produzir indicadores assistenciais e regulatorios confiaveis para a Secretaria Municipal de Saude.
- Garantir seguranca clinica, LGPD, auditoria e minimo acesso necessario.

## 2. Premissas para municipio pequeno

Para um municipio com cerca de 17 mil habitantes, a solucao deve priorizar simplicidade operacional:

- Implantacao gradual, por modulos.
- Poucos cliques para o profissional de saude.
- Fluxos compativeis com UBS/ESF, recepcao, enfermagem, medico, odontologia, transporte, farmacia e regulacao.
- Cadastros reutilizados entre prontuario e regulacao.
- Banco unico para dados administrativos, regulatorios e clinicos, com separacao logica por permissoes.
- Integracao futura com e-SUS APS/PEC, CADSUS/CNS, CNES, SIGTAP, SUSfacil-MG, laboratorios, farmacia e BI.
- Evitar criar um "PEC paralelo completo" antes de avaliar o uso real do e-SUS APS no municipio.

Recomendacao pratica:

- Se o municipio ja usa o e-SUS APS/PEC de forma consistente, o sistema municipal deve inicialmente complementar gestao, regulacao, PA/PS, transporte, anexos e acompanhamento local.
- Se ha lacunas operacionais, o prontuario municipal pode registrar atendimentos locais, mas deve preservar campos compativeis com modelos do e-SUS APS para reduzir retrabalho futuro.

## 3. Composicao da plataforma

1. Cadastro unico do cidadao
   - Dados pessoais, CPF, CNS, endereco, telefone, responsavel, unidade de referencia, ESF e microarea.

2. Prontuario Eletronico APS
   - Atendimentos programados e demanda espontanea da Atencao Basica.
   - SOAP, sinais vitais, antropometria, condicoes, alergias, medicamentos, vacinas, pre-natal, puericultura, saude da mulher, HAS/DM, saude mental, odontologia, visitas domiciliares e evolucao multiprofissional.

3. Prontuario do Pronto Atendimento / Pronto Socorro
   - Abertura de atendimento, classificacao de risco, evolucao, prescricao, exames, observacao, alta, transferencia, encaminhamento e obito.

4. Regulacao Municipal
   - Cargas/cotas por unidade, fila unica para excecoes, prioridade, autorizacao, devolucao, negacao, agendamento, contrarreferencia e auditoria.

5. Agendamento
   - Agenda de UBS, profissionais, procedimentos, prestadores, especialidades e retornos.

6. Exames
   - Solicitacao, coleta/realizacao, resultado, upload de laudo, alertas de alteracao e integracao futura com laboratorios.

7. Farmacia Municipal
   - Prescricao eletronica simples, lista municipal padronizada, consulta de estoque, dispensacao, lote, validade e historico.

8. Transporte Sanitario
   - Solicitacao, autorizacao, roteiro, veiculo, motorista, acompanhante e execucao.

9. Documentos Clinicos
   - Receitas, atestados, declaracoes, relatorios, encaminhamentos, fichas de atendimento e resumo clinico.

10. Relatorios e Inteligencia de Gestao
    - Indicadores assistenciais, regulatorios, linhas de cuidado, PA/PS, absenteismo, exames, farmacia e transporte.

11. Administracao, seguranca e auditoria
    - Usuarios, perfis, permissoes, logs, assinatura eletronica, termos de responsabilidade e parametrizacoes.

## 4. Cadastro unico do cidadao

O cadastro de paciente ja iniciado no sistema deve ser evoluido para cadastro unico do cidadao, usado por todos os modulos.

Campos essenciais:

- Nome completo.
- Nome social.
- CPF.
- CNS.
- Data de nascimento.
- Sexo.
- Nome da mae.
- Endereco completo.
- Telefone principal e alternativo.
- Responsavel legal, quando aplicavel.
- Unidade de referencia.
- Equipe ESF.
- Microarea.
- Situacao de cadastro.
- Indicadores de vulnerabilidade social, quando formalmente definidos.

Regras:

- CPF e CNS devem ser unicos quando informados.
- O sistema deve alertar possivel duplicidade por nome, data de nascimento, nome da mae e telefone.
- Dados clinicos nao devem ficar misturados em campos administrativos.
- Alteracao de CPF, CNS, nome, data de nascimento, nome da mae ou unidade de referencia deve gerar auditoria.
- Futuramente, deve permitir conciliacao com CADSUS/CNS e e-SUS APS/PEC.

## 5. Prontuario Eletronico APS

### 5.1 Objetivo

Registrar e organizar o cuidado longitudinal da Atencao Primaria, apoiando equipes de Saude da Familia, enfermagem, medicina, odontologia, ACS, saude mental e gestao da unidade.

O modulo deve evitar duplicidade com o e-SUS APS/PEC. A estrategia ideal e:

- usar o cadastro unico local como base operacional;
- manter campos clinicos estruturados;
- mapear atendimentos para conceitos do e-SUS APS quando possivel;
- permitir exportacao/integracao futura, caso haja padrao e autorizacao;
- nao substituir obrigacoes oficiais de envio de informacoes sem validacao normativa.

### 5.2 Funcionalidades APS

- Cadastro clinico do cidadao.
- Resumo clinico longitudinal.
- Historico de atendimentos.
- Atendimento SOAP:
  - Subjetivo.
  - Objetivo.
  - Avaliacao.
  - Plano.
- CIAP-2 para motivo/problema na APS.
- CID-10/CID-11 quando aplicavel.
- Sinais vitais:
  - pressao arterial;
  - frequencia cardiaca;
  - frequencia respiratoria;
  - temperatura;
  - saturacao;
  - glicemia capilar;
  - dor.
- Antropometria:
  - peso;
  - altura;
  - IMC;
  - perimetro cefalico;
  - circunferencia abdominal.
- Alergias.
- Condicoes cronicas.
- Medicamentos em uso.
- Vacinas registradas localmente ou importadas futuramente.
- Pre-natal.
- Puericultura.
- Saude da mulher.
- Hipertensao e diabetes.
- Saude mental.
- Odontologia.
- Visitas domiciliares.
- Atendimento de enfermagem.
- Atendimento medico.
- Evolucao multiprofissional.
- Solicitacao de exames.
- Encaminhamentos para especialidades.
- Geracao automatica de solicitacao para a fila de regulacao.

### 5.3 Fluxo APS

1. Profissional acessa agenda ou busca paciente.
2. Sistema abre resumo clinico.
3. Profissional inicia atendimento.
4. Registra sinais vitais e dados clinicos.
5. Registra SOAP ou evolucao multiprofissional.
6. Registra CIAP-2 e/ou CID.
7. Solicita exames, prescreve medicamentos ou gera documento.
8. Se houver necessidade de especialista/procedimento, cria encaminhamento.
9. Encaminhamento gera solicitacao regulatoria com dados clinicos minimos.
10. Historico do atendimento fica no prontuario.

### 5.4 Telas APS obrigatorias

- Painel do profissional da UBS.
- Agenda da unidade.
- Busca de paciente.
- Resumo clinico.
- Atendimento SOAP.
- Sinais vitais e antropometria.
- Condicoes, alergias e medicamentos em uso.
- Aba de linhas de cuidado.
- Solicitacao de exames.
- Encaminhamento/regulacao a partir do prontuario.
- Evolucao multiprofissional.
- Painel da equipe ESF.
- Historico integrado do paciente.

## 6. Prontuario do Pronto Atendimento / Pronto Socorro

### 6.1 Objetivo

Registrar atendimentos de urgencia e demanda espontanea em unidade de pronto atendimento, pronto socorro municipal ou sala de estabilizacao, conforme realidade local.

O modulo deve ser rapido, com fluxo por status e visao de pacientes em espera, classificados, em atendimento, em observacao, aguardando exame, alta, transferencia ou obito.

### 6.2 Funcionalidades PA/PS

- Abertura de atendimento.
- Identificacao do cidadao por cadastro unico.
- Classificacao de risco.
- Protocolo Manchester, se o municipio contratar/treinar formalmente, ou protocolo municipal parametrizavel.
- Queixa principal.
- Sinais vitais.
- Anamnese.
- Exame fisico.
- Hipotese diagnostica.
- Prescricao.
- Medicacao administrada.
- Solicitacao de exames.
- Evolucao medica.
- Evolucao de enfermagem.
- Observacao.
- Alta.
- Encaminhamento.
- Transferencia.
- Obito.
- Documentos:
  - atestado;
  - declaracao de comparecimento;
  - relatorio de atendimento;
  - encaminhamento;
  - receita;
  - resumo de alta.

### 6.3 Fluxo PA/PS

1. Recepcao abre atendimento.
2. Sistema verifica duplicidade do cidadao.
3. Enfermagem realiza acolhimento e classificacao de risco.
4. Paciente entra na fila do PA/PS por risco e horario.
5. Medico realiza atendimento e evolucao.
6. Pode solicitar exame, prescrever, medicar ou colocar em observacao.
7. Enfermagem registra administracao de medicamento e evolucao.
8. Desfecho:
   - alta;
   - encaminhamento APS;
   - encaminhamento especialidade/regulacao;
   - transferencia via fluxo adequado;
   - obito.
9. Documentos sao gerados e logs de impressao ficam registrados.

### 6.4 Classificacao de risco

Campos sugeridos:

- Protocolo utilizado.
- Nivel de risco:
  - vermelho;
  - laranja;
  - amarelo;
  - verde;
  - azul.
- Queixa principal.
- Sinais vitais.
- Dor.
- Observacoes.
- Profissional classificador.
- Data/hora.

Regras:

- Classificacao deve ser auditavel.
- Reclassificacao deve exigir justificativa.
- Painel do PA/PS deve ordenar por risco e horario.
- Se Manchester for usado, deve haver licenciamento/treinamento adequado. Caso contrario, usar protocolo municipal parametrizavel.

## 7. Integracao entre prontuario e regulacao

### 7.1 Principio

Encaminhamentos feitos no prontuario nao devem ser digitados novamente na regulacao. O profissional registra a necessidade clinica uma vez, e o sistema gera a solicitacao regulatoria com os dados minimos necessarios.

### 7.2 Fluxo integrado

1. Profissional APS ou PA/PS registra atendimento.
2. No plano, seleciona encaminhar para especialidade, exame, procedimento ou transporte.
3. Sistema abre formulario regulatorio pre-preenchido:
   - paciente;
   - unidade solicitante;
   - profissional solicitante;
   - resumo clinico;
   - CIAP/CID;
   - especialidade/procedimento;
   - prioridade sugerida;
   - anexos/resultado de exames;
   - origem do atendimento.
4. Sistema verifica se existe carga/cota disponivel para a unidade solicitante.
5. Se houver carga disponivel e o item permitir agendamento direto, a UBS agenda e o sistema consome a cota automaticamente.
6. Se nao houver carga, se o item for complexo/alto custo, se houver urgencia, ou se o fluxo for externo/regional, a solicitacao entra em analise da regulacao central.
7. Regulador visualiza somente dados clinicos necessarios para a decisao.
8. UBS acompanha status no prontuario.
9. Atendimento especializado gera contrarreferencia.
10. Contrarreferencia aparece no prontuario e no historico regulatorio.

### 7.3 Dados minimos para o regulador

- Identificacao do paciente.
- Unidade e profissional solicitante.
- Especialidade/procedimento solicitado.
- Justificativa clinica.
- Prioridade sugerida e criterio.
- CIAP/CID, quando aplicavel.
- Sinais vitais relevantes, se pertinentes.
- Exames/laudos anexados.
- Historico regulatorio anterior.

### 7.4 Contrarreferencia

A contrarreferencia deve conter:

- Data do atendimento especializado.
- Prestador/profissional.
- Conduta.
- Diagnostico/hipotese.
- Medicamentos prescritos.
- Exames solicitados.
- Orientacoes para APS.
- Necessidade de retorno.
- Se deve manter, encerrar ou reabrir acompanhamento.

## 7.5 Modelo de regulacao por carga/cota

### 7.5.0 Decisao operacional da primeira implantacao

Na primeira implantacao operacional, o pedido da UBS deve seguir para a central de regulacao municipal, e a central sera responsavel pelo agendamento.

Fluxo definido:

1. UBS/profissional registra atendimento no prontuario.
2. UBS/profissional gera pedido de consulta, exame ou procedimento.
3. Sistema envia a solicitacao para a central de regulacao.
4. Central analisa, prioriza e agenda.
5. UBS acompanha o status no prontuario e no historico regulatorio do paciente.

O controle por carga/cota deve ser usado como camada de gestao de oferta, saldo e produtividade. A liberacao de agendamento direto pela UBS pode ser implantada em fase posterior, se o municipio decidir descentralizar parte do agendamento.

Regra de fechamento:

- depois que a solicitacao for processada pela regulacao, ela deve ficar apenas para consulta;
- status considerados somente consulta nesta fase: `autorizado`, `agendado`, `atendido`, `faltou`, `cancelado` e `negado`;
- a interface nao deve exibir acoes de alteracao nesses status;
- o backend deve recusar alteracao direta pela API nesses status;
- qualquer correcao excepcional deve ser tratada futuramente por perfil autorizado e trilha formal de auditoria.

Organizacao das telas:

- painel do regulador deve priorizar a fila de trabalho: `solicitado`, `em_analise` e `pendente`;
- processos `autorizado`, `agendado`, `atendido`, `faltou`, `cancelado` e `negado` devem ficar em tela de consulta/historico, sem acoes de alteracao.

### 7.5.1 Conceito

O fluxo padrao municipal deve funcionar por liberacao de cargas/cotas da central de regulacao para as unidades de saude.

A central define, por periodo, quantas vagas cada UBS pode consumir para determinada consulta, exame ou procedimento, considerando:

- unidade de saude;
- especialidade;
- procedimento;
- prestador;
- periodo de validade;
- origem da vaga;
- reserva tecnica;
- regras de excecao.

A UBS consome sua carga conforme a demanda dos pacientes. A unidade so pode agendar diretamente quando houver saldo disponivel e quando o item nao exigir analise da regulacao central.

### 7.5.2 Criterios da cota

Cada cota deve conter:

- mes/competencia;
- unidade beneficiaria;
- especialidade ou procedimento;
- prestador/local;
- fonte da vaga:
  - propria;
  - contratada;
  - consorcio;
  - pactuada;
  - regional;
  - outra;
- quantidade liberada;
- quantidade consumida;
- saldo disponivel;
- reserva tecnica;
- inicio/fim de vigencia;
- status;
- usuario responsavel pela liberacao;
- historico de alteracoes.

### 7.5.3 Fluxo UBS com cota

1. Profissional atende o paciente no prontuario.
2. Solicita consulta, exame ou procedimento.
3. Sistema identifica unidade, procedimento/especialidade e prestador possivel.
4. Sistema verifica regra do item:
   - permite agendamento direto por carga;
   - exige regulacao central;
   - exige fluxo externo/regional.
5. Se permitir direto, sistema consulta saldo da cota.
6. Se houver saldo:
   - mostra vagas disponiveis;
   - permite agendamento;
   - registra consumo da cota;
   - vincula atendimento, agendamento e solicitacao.
7. Se nao houver saldo:
   - registra demanda reprimida por falta de cota;
   - envia para fila/analise da regulacao ou lista de espera da unidade, conforme regra municipal.
8. Se for complexo, urgente, alto custo ou externo:
   - exige justificativa clinica;
   - exige anexos quando configurados;
   - envia para regulacao central.

### 7.5.4 Excecoes ao consumo por carga

Devem passar pela central de regulacao:

- exames complexos;
- procedimentos de alto custo;
- cirurgias eletivas;
- casos urgentes/muito urgentes;
- procedimentos com protocolo clinico obrigatorio;
- itens sem cota disponivel;
- demandas de referencia regional;
- casos que dependem de SUSfacil-MG ou fluxo estadual;
- solicitacoes com pendencia documental ou clinica.

Nesses casos, o regulador pode:

- aprovar;
- devolver por pendencia;
- negar;
- reclassificar prioridade;
- remanejar;
- encaminhar para fluxo estadual/regional;
- autorizar uso de reserva tecnica;
- liberar cota extraordinaria.

### 7.5.5 Remanejamento e reserva tecnica

O sistema deve permitir:

- remanejamento de cota entre unidades;
- transferencia parcial ou total de saldo;
- justificativa obrigatoria;
- registro do usuario responsavel;
- historico antes/depois;
- bloqueio de remanejamento retroativo sem permissao especial;
- reserva tecnica para urgencias, prioridades e demandas de gestao.

### 7.5.6 Auditoria de cotas

Eventos auditaveis:

- criacao da cota;
- alteracao de quantidade;
- remanejamento;
- consumo por agendamento;
- cancelamento e estorno de saldo;
- uso de reserva tecnica;
- bloqueio/desbloqueio;
- encerramento da competencia.

### 7.5.7 Indicadores de cotas

- Cotas liberadas versus consumidas.
- Saldo por UBS.
- Saldo por especialidade/procedimento.
- Saldo por prestador.
- Demanda reprimida por falta de cota.
- Produtividade por unidade.
- Vagas ociosas.
- Cancelamentos e estornos.
- Procedimentos enviados para regulacao central.
- Uso de reserva tecnica.

## 8. Linha do cuidado

### 8.1 Publicos prioritarios

- Hipertensos.
- Diabeticos.
- Gestantes.
- Puerperas.
- Criancas.
- Idosos.
- Saude mental.
- Acamados/domiciliados.
- Pacientes com multiplas faltas.
- Pacientes aguardando regulacao acima do prazo.

### 8.2 Funcionalidades

- Marcadores clinicos por paciente.
- Listas por equipe ESF e microarea.
- Alertas de acompanhamento atrasado.
- Alertas de exame alterado.
- Alertas de gestante sem pre-natal recente.
- Alertas de crianca com puericultura atrasada.
- Alertas de hipertenso/diabetico sem acompanhamento.
- Identificacao de faltosos.
- Registro de busca ativa.
- Plano de cuidado resumido.
- Historico de visitas domiciliares.

### 8.3 Painel da equipe ESF

O painel deve exibir:

- Pacientes da equipe.
- Gestantes e idade gestacional.
- Hipertensos sem PA recente.
- Diabeticos sem acompanhamento recente.
- Criancas com puericultura pendente.
- Idosos prioritarios.
- Pacientes de saude mental em acompanhamento.
- Faltosos de consulta/exame.
- Encaminhamentos aguardando regulacao.
- Retornos pendentes apos contrarreferencia.

## 9. Farmacia e prescricao

### 9.1 Conceito do receituario integrado

O prontuario deve possuir prescricao/receituario eletronico integrado a farmacia municipal. O medico deve visualizar a disponibilidade de medicamentos no momento da prescricao, mas a prescricao nao deve obrigatoriamente reservar ou consumir estoque.

Regra principal:

- prescricao mostra disponibilidade;
- dispensacao da farmacia da baixa no estoque;
- reserva automatica so deve existir se o municipio decidir formalmente implantar essa regra.

### 9.2 Prescricao eletronica simples

Campos:

- Paciente.
- Profissional prescritor.
- Medicamento.
- Dose.
- Via.
- Frequencia.
- Duracao.
- Orientacoes.
- Uso continuo.
- Data de inicio/fim.
- Assinatura eletronica.

### 9.3 Consulta de disponibilidade no momento da prescricao

Ao prescrever, o sistema deve exibir:

- medicamento padronizado;
- apresentacao;
- concentracao;
- unidade de dispensacao;
- quantidade disponivel;
- farmacia/unidade onde esta disponivel;
- previsao de reposicao, se houver;
- alternativa terapeutica padronizada, quando cadastrada;
- alerta de medicamento controlado, quando aplicavel.

### 9.4 Lista municipal padronizada

O sistema deve permitir cadastro de:

- Medicamento.
- Concentracao.
- Forma farmaceutica.
- Unidade.
- Padronizado no municipio.
- Controlado.
- Uso continuo.
- Estoque minimo, se o modulo de farmacia for implantado.
- Alternativa terapeutica padronizada.

### 9.5 Fluxo da prescricao e dispensacao

1. Medico acessa prontuario.
2. Prescreve medicamento.
3. Sistema consulta estoque da farmacia municipal.
4. Medico visualiza disponibilidade antes de finalizar.
5. Receita e assinada eletronicamente.
6. Receita fica disponivel para farmacia.
7. Paciente retira medicamento.
8. Farmacia registra dispensacao:
   - total;
   - parcial;
   - nao dispensada por falta;
   - cancelada;
   - vencida.
9. Dispensacao da baixa no estoque.
10. Prontuario recebe a informacao do que foi dispensado.
11. Se nao houver estoque, sistema registra falta e pode sugerir alternativa cadastrada.

### 9.6 Controle de estoque da farmacia

O modulo deve controlar:

- estoque por unidade/farmacia;
- lote;
- validade;
- entrada;
- saida;
- perdas;
- ajustes;
- transferencias entre unidades;
- inventario;
- estoque minimo;
- previsao de reposicao;
- medicamentos controlados com maior rastreabilidade.

### 9.7 Regras de dispensacao

- Somente farmacia/perfil autorizado pode dispensar.
- Medico visualiza estoque, mas nao da baixa.
- Dispensacao parcial deve registrar motivo.
- Falta de estoque deve ficar registrada.
- Medicamento vencido nao pode ser dispensado.
- Medicamento controlado deve exigir regras especificas, documento e auditoria reforcada.
- Alteracao/cancelamento de dispensacao deve exigir justificativa.
- Todas as movimentacoes de estoque devem ser auditadas.

### 9.8 Dispensacao futura

Se o escopo permitir, incluir:

- Estoque por farmacia.
- Lote e validade.
- Dispensacao por paciente.
- Historico de retirada.
- Alerta de renovacao de receita.
- Relatorio de consumo.

### 9.9 Indicadores da assistencia farmaceutica

- Medicamentos prescritos versus dispensados.
- Medicamentos em falta.
- Medicamentos nao dispensados por falta de estoque.
- Tempo medio entre prescricao e dispensacao.
- Estoque critico.
- Consumo medio mensal.
- Previsao de ruptura de estoque.
- Consumo por medicamento, unidade, medico, paciente e periodo.
- Medicamentos com validade proxima.
- Perdas por vencimento.
- Transferencias entre unidades.

## 10. Exames

### 10.1 Solicitacao

Exames podem nascer:

- do atendimento APS;
- do PA/PS;
- da regulacao;
- de retorno/contrarreferencia.

Campos:

- Paciente.
- Profissional solicitante.
- Unidade solicitante.
- Exame.
- Hipotese/justificativa.
- Prioridade.
- Data da solicitacao.
- Status.

### 10.2 Resultado

- Registro manual de resultado.
- Upload de laudo.
- Data de coleta/realizacao.
- Laboratorio/prestador.
- Profissional responsavel.
- Marcador de resultado alterado.
- Alerta clinico para profissional/equipe.

### 10.3 Integracao futura

- Laboratorios contratados.
- Importacao de PDF/XML/CSV, conforme disponibilidade.
- API REST.
- Vinculo automatico ao prontuario.

## 11. Documentos clinicos

Documentos previstos:

- Atestado.
- Receita.
- Encaminhamento.
- Relatorio clinico.
- Declaracao de comparecimento.
- Ficha de atendimento.
- Resumo clinico.
- Resumo de alta.
- Contrarreferencia.

Regras:

- Documento deve registrar profissional, CNS/CPF/conselho, unidade, data/hora e paciente.
- Impressao ou download deve gerar log.
- Modelos devem ser parametrizaveis por unidade.
- Versoes assinadas nao devem ser editadas; se necessario, cancelar e emitir novo documento.
- Registros gerados dentro da plataforma devem permanecer estruturados no proprio sistema, como atendimento, SOAP, prescricao, encaminhamento, historico regulatorio, agendamento e contrarreferencia.
- Anexos devem ser reservados para documentos externos recebidos fora do sistema, como pedido externo, laudo externo, resultado de exame externo, imagem externa ou documento externo.
- Upload e download de anexos externos devem gerar auditoria.

## 12. Seguranca clinica e LGPD

### 12.1 Separacao de dados

- Dados administrativos: cadastro, endereco, unidade, contato, documentos.
- Dados clinicos: atendimentos, evolucoes, diagnosticos, sinais vitais, exames, prescricoes e documentos clinicos.
- Dados regulatorios: solicitacoes, fila, prioridade, autorizacoes, agendamentos e contrarreferencia.

### 12.2 Perfis adicionais

- Profissional medico.
- Profissional enfermagem.
- Odontologo.
- ACS.
- Recepcao UBS.
- Recepcao PA/PS.
- Classificador de risco.
- Farmacia.
- Laboratorio/exames.
- Coordenador APS.
- Auditor clinico.

### 12.3 Regras de acesso

- Somente profissionais autorizados acessam prontuario.
- Recepcao acessa dados administrativos e agenda, nao evolucao clinica completa.
- Regulador acessa dados clinicos minimos necessarios.
- Prestador acessa somente atendimento/agendamento sob sua responsabilidade.
- Dados sensiveis podem ser bloqueados ou marcados com restricao.
- Impressao, exportacao e visualizacao de prontuario geram log.
- Edicoes clinicas devem preservar versao/historico.

### 12.4 Assinatura eletronica

- Assinatura por login/senha no MVP.
- Registro de profissional, conselho/CNS e unidade.
- Bloqueio de edicao apos assinatura, com possibilidade de adendo.
- Futuramente, assinatura avancada ou certificado, se juridicamente necessario.

## 13. Indicadores assistenciais

APS:

- Numero de atendimentos por unidade, equipe, profissional e tipo.
- Demanda espontanea versus programada.
- Principais CIAP/CID.
- Pacientes cronicos acompanhados.
- Hipertensos com PA registrada no periodo.
- Diabeticos acompanhados.
- Gestantes em acompanhamento.
- Criancas com acompanhamento atrasado.
- Saude mental em acompanhamento.
- Visitas domiciliares realizadas.
- Encaminhamentos gerados por unidade/profissional.
- Taxa de retorno da contrarreferencia.

PA/PS:

- Atendimentos por classificacao de risco.
- Tempo medio de espera por risco.
- Tempo ate primeiro atendimento.
- Pacientes em observacao.
- Taxa de alta.
- Taxa de transferencia.
- Taxa de obito.
- Principais queixas/diagnosticos.
- Exames solicitados.
- Medicacoes administradas.

Regulacao:

- Solicitacoes geradas pelo prontuario.
- Cotas liberadas versus consumidas.
- Saldo de cotas por UBS.
- Demanda reprimida por falta de cota.
- Procedimentos enviados para regulacao central.
- Demanda reprimida.
- Tempo de espera por especialidade/procedimento.
- Devolucoes por pendencia.
- Negacoes.
- Contrarreferencias recebidas.
- Pacientes aguardando acima do prazo.

Farmacia/exames:

- Prescricoes emitidas.
- Medicamentos prescritos versus dispensados.
- Medicamentos mais prescritos.
- Dispensacoes, se implantado.
- Medicamentos em falta.
- Medicamentos nao dispensados por falta de estoque.
- Tempo medio entre prescricao e dispensacao.
- Estoque critico.
- Consumo medio mensal.
- Previsao de ruptura de estoque.
- Exames solicitados/realizados.
- Laudos pendentes.
- Exames alterados sem acompanhamento.

## 14. Telas obrigatorias

### 14.1 Geral

- Busca unica do cidadao.
- Resumo clinico integrado.
- Historico integrado do paciente.
- Timeline do paciente.
- Documentos clinicos.
- Alertas clinicos e regulatorios.

### 14.2 UBS/APS

- Painel do profissional da UBS.
- Agenda da unidade.
- Atendimento SOAP.
- Sinais vitais.
- Antropometria.
- Condicoes/alergias/medicamentos.
- Linhas de cuidado.
- Painel da equipe ESF.
- Visitas domiciliares.
- Solicitacao de exame.
- Encaminhamento para regulacao.

### 14.3 PA/PS

- Abertura de atendimento.
- Lista de espera por risco.
- Classificacao de risco.
- Atendimento medico.
- Evolucao de enfermagem.
- Observacao.
- Prescricao.
- Medicacao administrada.
- Exames.
- Alta/encaminhamento/transferencia/obito.

### 14.4 Regulacao integrada

- Painel do regulador.
- Detalhe clinico minimo.
- Historico regulatorio no prontuario.
- Contrarreferencia.
- Comunicacao UBS-regulacao.

## 15. Modelo de dados conceitual inicial

Tabelas novas ou evoluidas:

```text
cidadaos/pacientes
prontuario_resumos
atendimentos
atendimento_soap
sinais_vitais
antropometria
alergias
condicoes_cronicas
medicamentos_uso
vacinacoes
pre_natal
puericultura
saude_mulher
odontologia_atendimentos
visitas_domiciliares
evolucoes_multiprofissionais
pa_atendimentos
pa_classificacoes_risco
pa_observacoes
pa_desfechos
prescricoes
prescricao_itens
medicamentos
medicamento_alternativas
farmacias
estoques_medicamentos
estoque_movimentacoes
dispensacoes
cotas
cota_movimentacoes
cota_remanejamentos
cota_consumos
exame_solicitacoes
exame_resultados
documentos_clinicos
encaminhamentos
contrarreferencias
linha_cuidado_marcadores
linha_cuidado_alertas
logs_prontuario
```

### 15.1 Relacao com regulacao

- `encaminhamentos` pode gerar `solicitacoes`.
- `solicitacoes` deve guardar `atendimento_origem_id`, quando vier do prontuario.
- `contrarreferencias` deve vincular `solicitacao_id` e `atendimento_especializado_id`, quando houver.
- `documentos_clinicos` pode gerar anexo regulatorio.
- `cota_consumos` deve vincular unidade, cota, solicitacao e agendamento.
- Solicitacao gerada pelo prontuario deve primeiro verificar se ha cota direta disponivel ou se deve ir para regulacao central.

### 15.2 Relacao com farmacia

- `prescricoes` nasce do atendimento/prontuario.
- `prescricao_itens` consulta `estoques_medicamentos`, mas nao consome saldo.
- `dispensacoes` e `estoque_movimentacoes` consomem saldo.
- Falta de estoque deve ser registrada para indicador de desabastecimento.
- Alternativas terapeuticas podem ser sugeridas com base em `medicamento_alternativas`.

## 16. Roadmap de implantacao

### Fase 1 - Base integrada e regulacao fortalecida

- Cadastro unico do cidadao.
- Painel regulador.
- Solicitacoes com origem clinica manual.
- Historico regulatorio no paciente.
- Primeiros documentos: encaminhamento e relatorio.
- Auditoria de visualizacao e alteracao.

### Fase 2 - APS essencial

- Painel UBS.
- Agenda da unidade.
- Atendimento SOAP.
- Sinais vitais e antropometria.
- Alergias, condicoes e medicamentos em uso.
- Solicitacao de exames.
- Encaminhamento que verifica cota e gera agendamento direto ou regulacao.
- Painel ESF com linhas de cuidado iniciais: HAS, DM, gestante e crianca.

### Fase 3 - Controle de cotas e agendamento direto UBS

- Cadastro de cotas por competencia.
- Cotas por unidade, prestador, especialidade/procedimento e fonte.
- Consumo automatico no agendamento.
- Bloqueio por saldo esgotado.
- Demanda reprimida por falta de cota.
- Remanejamento de cota.
- Reserva tecnica.
- Painel de saldo e produtividade.

### Fase 4 - PA/PS

- Abertura de atendimento.
- Classificacao de risco.
- Painel de espera por risco.
- Evolucao medica/enfermagem.
- Prescricao e medicacao administrada.
- Observacao.
- Alta, encaminhamento, transferencia e obito.
- Documentos do PA/PS.

### Fase 5 - Exames, farmacia e documentos

- Cadastro de exames.
- Resultado/laudo.
- Alertas de exames alterados.
- Prescricao eletronica.
- Lista municipal de medicamentos.
- Consulta de estoque no momento da prescricao.
- Dispensacao e baixa de estoque, se aprovada no escopo.
- Alertas de estoque minimo e validade.
- Modelos de documentos clinicos.

### Fase 6 - Integracoes e inteligencia

- Integracao com e-SUS APS/PEC, quando tecnicamente possivel.
- Consulta/validacao CADSUS/CNS.
- CNES/SIGTAP.
- Laboratorios.
- Farmacia.
- BI municipal.
- Preparacao para RNDS ou padroes nacionais aplicaveis.

## 17. Cuidados para nao duplicar o e-SUS APS/PEC

Antes de implantar o prontuario APS completo, o municipio deve responder:

- O e-SUS APS/PEC ja e usado em todas as UBS?
- Os profissionais registram atendimento no PEC com regularidade?
- O problema principal e prontuario, regulacao, relatorio, PA/PS ou integracao?
- Existe equipe tecnica para manter dois sistemas clinicos?
- Qual dado precisa ser registrado oficialmente e onde?
- O municipio possui autorizacao e padrao tecnico para integrar?

Estrategia recomendada:

- Se o PEC estiver maduro, o sistema municipal deve comecar pela integracao operacional: regulacao, contrarreferencia, relatorios, PA/PS e linhas de cuidado.
- Se o PEC nao estiver implantado ou for insuficiente para a realidade local, o prontuario municipal pode iniciar por APS essencial, mas com campos estruturados e plano de convergencia.

## 18. Riscos

- Duplicidade de lancamento entre sistema municipal e e-SUS APS/PEC.
- Profissionais resistirem por aumento de carga de registro.
- Falta de padronizacao clinica.
- Excesso de telas antes de consolidar o fluxo basico.
- Vazamento de dados sensiveis.
- Uso inadequado de classificacao de risco sem protocolo formal.
- Falta de assinatura/auditoria robusta.
- Integracoes oficiais indisponiveis.
- Falta de suporte fora do horario comercial para PA/PS.

Mitigacoes:

- Implantacao por unidade piloto.
- Envolver coordenacao APS, responsavel tecnico medico/enfermagem e regulacao.
- Treinamento por perfil.
- Formularios curtos no inicio.
- Auditoria desde o primeiro dia.
- Politica formal de acesso ao prontuario.
- Plano de contingencia.

## 19. Criterios de aceite por modulo

APS essencial:

- Profissional consegue localizar paciente.
- Consegue abrir atendimento SOAP.
- Consegue registrar sinais vitais.
- Consegue registrar CIAP/CID.
- Consegue gerar encaminhamento para regulacao.
- Atendimento aparece no historico integrado.

PA/PS:

- Recepcao abre atendimento.
- Enfermagem classifica risco.
- Lista ordena por risco e horario.
- Medico registra evolucao e conduta.
- Sistema registra alta, observacao, transferencia ou obito.
- Documentos sao gerados e auditados.

Regulacao integrada:

- Encaminhamento do prontuario cria solicitacao.
- Regulador visualiza dados clinicos minimos.
- UBS acompanha status.
- Contrarreferencia aparece no prontuario.

Seguranca:

- Visualizacao de prontuario gera log.
- Impressao gera log.
- Profissional sem permissao nao acessa dados clinicos.
- Alteracao clinica assinada preserva historico.

## 20. Tecnologias recomendadas

Para a realidade atual do servidor municipal:

- Backend inicial: PHP modular sem dependencias pesadas ou Laravel em fase posterior.
- Banco atual: MySQL/MariaDB.
- Frontend: HTML, CSS e JavaScript progressivo com Ajax/fetch.
- Exportacoes: CSV/XLSX/PDF em fases posteriores.
- Anexos: armazenamento fora de pasta publica.
- Auditoria: tabela estruturada e logs tecnicos.

Para evolucao:

- API REST interna.
- Separacao clara de servicos clinicos, regulacao, documentos e relatorios.
- Jobs para exportacao e integracoes.
- Ambiente de homologacao.
- Backup automatico e teste de restauracao.

## 21. Fontes oficiais consultadas

- Ministerio da Saude - Prontuario eletronico: https://www.gov.br/saude/pt-br/composicao/saps/informatiza-aps/prontuario-eletronico
- Ministerio da Saude - e-SUS APS: https://www.gov.br/saude/pt-br/composicao/svsa/certificacao-da-eliminacao-da-transmissao-vertical/sistemas/e-sus
- Ministerio da Saude - Guia do Prontuario Eletronico do Cidadao (PEC): https://www.gov.br/saude/pt-br/centrais-de-conteudo/publicacoes/guias-e-manuais/2023/guia-prontuario-eletronico-do-cidadao-pec/view
- Ministerio da Saude - Sistemas de Informacao na Regulacao do Acesso: https://www.gov.br/saude/pt-br/composicao/saes/drac/regulacao/regulacao-do-acesso/sistemas-de-informacao
- Ministerio da Saude - Compartilhamento de dados de Regulacao do Acesso com a RNDS: https://www.gov.br/saude/pt-br/composicao/saes/drac/regulacao/regulacao-do-acesso/compartilhamento-de-dados-com-a-rnds
