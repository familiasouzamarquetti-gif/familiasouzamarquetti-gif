# Projeto do Sistema Municipal de Regulacao em Saude

> Nota de evolucao: este documento foi ampliado pelo desenho da Plataforma Municipal Integrada de Saude, que inclui cadastro unico, prontuario APS, prontuario PA/PS, regulacao, exames, transporte, farmacia e inteligencia de gestao. Consulte tambem `docs/plataforma-municipal-integrada-saude.md`.

Municipio de Minas Gerais com aproximadamente 17 mil habitantes

## 1. Visao geral

O Sistema Municipal de Regulacao em Saude tem como objetivo organizar, auditar e dar transparencia gerencial ao acesso dos usuarios do SUS municipal a consultas especializadas, exames, procedimentos, cirurgias eletivas, transporte sanitario e fluxos de apoio a internacoes/transferencias.

O sistema nao substitui os sistemas oficiais obrigatorios. Ele deve atuar como plataforma municipal de organizacao operacional, integrando-se ou apoiando-se, quando possivel, em SISREG/e-SUS Regulacao, e-SUS APS/PEC, CADSUS/CNS, CNES, SIGTAP, SUSfacil-MG, canais de comunicacao e ferramentas de BI.

Principios do projeto:

- Fila unica municipal por especialidade/procedimento, com criterios claros.
- Rastreabilidade completa da solicitacao, da prioridade e das alteracoes.
- Simplicidade operacional para UBS/ESF e central municipal.
- Seguranca, minimo acesso necessario e conformidade com LGPD.
- Compatibilidade conceitual com a regulacao do SUS, sem duplicar indevidamente sistemas estaduais/federais.
- Dados estruturados para tomada de decisao pela Secretaria Municipal de Saude.

Referencias conceituais usadas:

- Ministerio da Saude: SISREG e e-SUS Regulacao apoiam processos regulatorios no SUS.
- SISREG III: sistema web usado para gerenciamento do complexo regulador, com regulacao de consultas, exames e internacoes.
- e-SUS Regulacao: abordagem mais moderna de apoio a regulacao ambulatorial, consultas, exames e laboratorio, com arquitetura voltada a integracao nacional.
- SUSfacil-MG: sistema estadual de regulacao assistencial de Minas Gerais, especialmente importante para urgencia/emergencia, leitos, internacoes e transferencias.
- CNES: base oficial de estabelecimentos de saude.
- SIGTAP: referencia de procedimentos, codigos e atributos da tabela SUS.

## 2. Escopo municipal

### 2.1 Dentro do sistema municipal

- Cadastro e qualificacao de pacientes.
- Cadastro da rede municipal, prestadores, profissionais, especialidades, procedimentos, agendas e cotas.
- Solicitacoes de consultas especializadas, exames, procedimentos, cirurgias eletivas e transporte sanitario.
- Fila unica municipal e gestao de prioridade.
- Analise regulatoria, devolucao por pendencia, autorizacao, negacao, reclassificacao e remanejamento.
- Agendamento, confirmacao, falta, atendimento e cancelamento.
- Comunicacao entre UBS/ESF, central de regulacao, prestadores e transporte.
- Relatorios gerenciais e exportacoes.
- Painel publico anonimizado, se aprovado juridicamente.

### 2.2 Fora do escopo ou apenas apoio local

- Internacoes e transferencias reguladas pelo Estado devem continuar no fluxo oficial do SUSfacil-MG.
- O sistema municipal pode registrar a solicitacao, protocolo, unidade envolvida, status, observacoes e documentos para acompanhamento local, sem substituir o sistema estadual.
- Producao ambulatorial/hospitalar oficial deve continuar respeitando SIA/SUS, SIH/SUS, BPA/APAC/AIH e demais sistemas aplicaveis.

## 3. Mapa de modulos

1. Administracao e configuracoes
   - Usuarios, perfis, permissoes, parametros, termos de responsabilidade, tabelas auxiliares.

2. Cadastro de pacientes
   - Dados pessoais, documentos, CNS, CPF, endereco, contatos, unidade de referencia, ESF, microarea e responsaveis.

3. Cadastro da rede
   - UBS, ESF, Secretaria, central de regulacao, prestadores, consorcios, locais, CNES, profissionais, especialidades e procedimentos.

4. Contratos, cotas e oferta
   - Vagas proprias, contratadas, consorciadas, regionais, validade, limite mensal, fonte de financiamento e local de execucao.

5. Solicitacoes
   - Registro clinico-administrativo de consulta, exame, procedimento, cirurgia eletiva, transporte ou apoio a SUSfacil-MG.

6. Anexos e documentos
   - Pedido medico, exames anteriores, laudos, documentos pessoais, comprovante de endereco e autorizacoes.

7. Classificacao e protocolos
   - Prioridade, criterios por especialidade/procedimento, justificativas, escalas e regras configuraveis.

8. Fila unica municipal
   - Ordenacao, posicao historica, status, tempo de espera, filtros e auditoria.

9. Central de regulacao
   - Painel de trabalho, analise, devolucao, autorizacao, negacao, reclassificacao, remanejamento e comunicacao.

10. Agendamento
    - Agenda por prestador, profissional, especialidade, procedimento, local, data, horario, vaga e origem da cota.

11. Transporte sanitario
    - Solicitacao, autorizacao, roteiro, veiculo, motorista, acompanhante, ida/volta e comprovacao.

12. Prestador
    - Visualizacao de agenda, confirmacao de atendimento, falta, devolucao de resultado e producao basica.

13. Comunicacao
    - Mensagens internas, pendencias, notificacoes, telefone, WhatsApp/SMS/e-mail quando disponiveis.

14. Relatorios e BI
    - Indicadores operacionais, assistenciais, filas, absenteismo, producao, demanda reprimida e exportacoes.

15. Auditoria e seguranca
    - Logs de acesso, logs de alteracao, trilha de prioridade, historico de status e eventos sensiveis.

16. Integracoes
    - APIs futuras com e-SUS APS/PEC, CADSUS/CNS, CNES, SIGTAP, SUSfacil-MG, RNDS, BI municipal e comunicacao.

## 4. Fluxo completo da solicitacao ao atendimento

1. Identificacao do paciente
   - UBS/ESF localiza paciente por CPF, CNS, nome/data de nascimento ou telefone.
   - Se nao existir, cadastra o paciente.
   - O sistema verifica possiveis duplicidades antes de salvar.

2. Abertura da solicitacao
   - Solicitante escolhe tipo: consulta, exame, procedimento, cirurgia eletiva, transporte ou apoio a SUSfacil-MG.
   - Informa especialidade/procedimento, hipotese diagnostica, CID quando aplicavel, resumo clinico, unidade solicitante, profissional solicitante, prioridade inicial e justificativa.
   - Anexa pedido medico e documentos obrigatorios.

3. Validacao inicial
   - Sistema confere campos obrigatorios, duplicidade ativa para o mesmo paciente/procedimento, anexos exigidos, faixa etaria/sexo quando configurados e regras locais.
   - Solicitacao entra como `solicitado` ou `pendente` se faltar informacao.

4. Analise pela central
   - Regulador avalia solicitacao, documentos, criterio clinico, prioridade e disponibilidade.
   - Pode aprovar, devolver por pendencia, negar com justificativa, reclassificar prioridade ou encaminhar para agenda/fila.

5. Entrada na fila unica
   - Solicitacao aprovada para fila recebe status `autorizado` ou `em analise`, conforme regra local.
   - Posicao e criterio de ordenacao sao calculados e historizados.

6. Agendamento
   - Quando ha vaga, regulador agenda em cota propria, contratada, consorcio ou referencia regional.
   - Paciente e UBS sao notificados.
   - Sistema registra tentativas de contato e confirmacao.

7. Transporte, se necessario
   - Caso o atendimento exija deslocamento, a solicitacao pode gerar pedido de transporte sanitario.
   - Transporte valida rota, veiculo, acompanhante e horario.

8. Atendimento
   - Prestador ou UBS registra `atendido`, `faltou`, `cancelado` ou `remarcado`.
   - Pode anexar comprovante, laudo, resultado ou observacao.

9. Encerramento e auditoria
   - Solicitacao encerrada mantem historico completo.
   - Gestao acompanha tempo de espera, absenteismo, demanda reprimida e producao.

## 5. Perfis de usuario e permissoes

| Perfil | Permissoes principais |
|---|---|
| Administrador | Configurar sistema, usuarios, perfis, parametros, tabelas, integracoes e auditoria tecnica. |
| Gestor | Acessar paineis gerenciais, relatórios, indicadores, cotas, oferta e parametros assistenciais. |
| Regulador | Analisar solicitacoes, alterar prioridade com justificativa, autorizar, negar, devolver, agendar e remanejar. |
| Solicitante UBS | Cadastrar/atualizar pacientes, abrir solicitacoes, anexar documentos, responder pendencias e acompanhar status. |
| Prestador | Visualizar agendas vinculadas, confirmar atendimento, registrar falta, anexar resultado/laudo quando permitido. |
| Auditor | Consultar trilhas de auditoria, logs, historico de fila, alteracoes de prioridade e eventos sensiveis. |
| Transporte | Visualizar pedidos autorizados de transporte, planejar rotas, registrar execucao, faltas e ocorrencias. |
| Visualizador | Consultar dados limitados conforme unidade/perfil, sem alterar registros. |

Regras de acesso:

- Usuario de UBS acessa apenas pacientes/solicitacoes da propria unidade, salvo permissao especial.
- Prestador acessa apenas agendas e pacientes vinculados aos atendimentos do prestador.
- Auditor nao altera dados assistenciais.
- Regulador municipal acessa a fila completa, conforme permissao.
- Gestor acessa dados agregados e, quando necessario, dados identificados mediante permissao formal.
- Todo acesso a dados sensiveis deve ser registrado.

## 6. Regras de negocio

### 6.1 Cadastro de pacientes

- CPF e CNS devem ser unicos quando informados.
- O sistema deve alertar possivel duplicidade por combinacao de nome, data de nascimento, nome da mae e telefone.
- Alteracao de CPF, CNS, nome, data de nascimento ou nome da mae deve gerar evento de auditoria.
- Paciente deve estar vinculado a uma unidade de referencia e, quando aplicavel, ESF/microarea.
- Deve haver registro de telefone principal, telefone alternativo e responsavel quando menor ou incapaz.

### 6.2 Cadastro da rede

- Estabelecimentos devem possuir nome, tipo, municipio, CNES quando aplicavel, endereco e situacao.
- Procedimentos devem permitir codigo SIGTAP, descricao local, grupo, subgrupo, complexidade, sexo/faixa etaria e exigencia de autorizacao.
- Profissionais devem ter CNS/CBO quando aplicavel, especialidade, conselho profissional e unidade/prestador de atuacao.
- Cotas devem indicar origem: propria, contratada, consorcio, referencia regional ou outra.

### 6.3 Solicitacao

- Pedido medico anexado deve ser obrigatorio para consulta/exame/procedimento, salvo excecao configurada.
- Cada solicitacao deve ter tipo, procedimento/especialidade, resumo clinico, prioridade inicial, profissional solicitante e unidade solicitante.
- O sistema deve bloquear ou alertar duplicidade ativa para mesmo paciente, mesmo procedimento/especialidade e janela configuravel.
- Cirurgias eletivas devem permitir registro de avaliacao pre-operatoria, risco cirurgico, exames, autorizacao e fila especifica.
- Internacoes/transferencias devem ser apenas apoio local ao fluxo SUSfacil-MG, com campo de protocolo/status estadual.

### 6.4 Prioridade

Niveis padrao:

- Rotina.
- Prioridade.
- Urgencia.
- Muito urgente.

Regras:

- Mudanca de prioridade exige justificativa obrigatoria.
- Prioridade pode ser sugerida pelo solicitante, mas confirmada ou ajustada pelo regulador conforme protocolo.
- Cada especialidade/procedimento pode ter criterios proprios configuraveis.
- Reclassificacao deve guardar prioridade anterior, nova prioridade, usuario, data/hora e justificativa.

### 6.5 Fila unica municipal

Ordenacao sugerida:

1. Prioridade clinica.
2. Risco clinico configurado.
3. Data/hora de solicitacao ou autorizacao para fila.
4. Vulnerabilidade social, se registrada e justificada.
5. Criterios especificos da especialidade/procedimento.

Status padrao:

- `solicitado`.
- `em_analise`.
- `pendente`.
- `autorizado`.
- `agendado`.
- `atendido`.
- `faltou`.
- `cancelado`.
- `devolvido`.
- `negado`.

Regras:

- Posicao na fila deve ser historizada em snapshots periodicos ou por evento relevante.
- Cancelamento deve exigir motivo.
- Negacao deve exigir motivo tecnico/administrativo e texto para devolutiva.
- Devolucao por pendencia deve listar exatamente o que precisa ser corrigido.
- Paciente que faltou pode retornar a fila conforme regra municipal configuravel.

### 6.6 Agendamento

- Agenda deve ser vinculada a profissional, especialidade/procedimento, local, prestador, origem da vaga e periodo.
- Vaga pode ter status livre, reservada, agendada, bloqueada, atendida, falta ou cancelada.
- Agendamento deve registrar usuario, data/hora, canal de contato e confirmacao.
- Remanejamento deve preservar historico da vaga anterior.
- Absenteismo deve ser contabilizado por paciente, unidade, procedimento, prestador e periodo.

### 6.7 Transporte sanitario

- Transporte deve estar associado a solicitacao assistencial ou demanda administrativa autorizada.
- Deve registrar origem, destino, data, horario, acompanhante, condicao especial, veiculo, motorista e status.
- Priorizar agrupamento por rota quando possivel.
- Cancelamentos e faltas devem impactar indicadores de absenteismo/logistica.

### 6.8 LGPD e auditoria

- Dados pessoais e de saude sao sensiveis.
- Acesso deve ser autenticado, autorizado e registrado.
- Relatorios publicos devem ser anonimizados ou agregados.
- Exports com dados identificados devem exigir permissao e gerar log.
- Logs devem registrar usuario, IP, data/hora, acao, entidade, id do registro e resumo da alteracao.

## 7. Modelo de dados inicial

### 7.1 Tabelas principais

```sql
usuarios (
  id, nome, email, telefone, cpf, senha_hash, ativo,
  ultimo_acesso_em, criado_em, atualizado_em
)

perfis (
  id, nome, descricao, ativo
)

usuario_perfis (
  usuario_id, perfil_id
)

permissoes (
  id, chave, descricao
)

perfil_permissoes (
  perfil_id, permissao_id
)

unidades (
  id, nome, tipo, cnes, municipio, uf, endereco, telefone, ativo
)

equipes_esf (
  id, unidade_id, nome, ine, microarea, ativo
)

pacientes (
  id, nome, nome_social, cpf, cns, data_nascimento, sexo,
  nome_mae, telefone_principal, telefone_alternativo,
  endereco_logradouro, endereco_numero, bairro, municipio, uf, cep,
  unidade_referencia_id, equipe_esf_id, microarea,
  observacoes, ativo, criado_em, atualizado_em
)

prestadores (
  id, nome, tipo, cnes, cnpj_cpf, endereco, telefone, email, ativo
)

profissionais (
  id, nome, cpf, cns, conselho, conselho_numero, cbo, ativo
)

especialidades (
  id, nome, codigo_cbo_relacionado, ativo
)

procedimentos (
  id, codigo_sigtap, nome, tipo, grupo, subgrupo,
  exige_autorizacao, sexo_permitido, idade_minima, idade_maxima, ativo
)

profissional_especialidades (
  profissional_id, especialidade_id
)

locais_atendimento (
  id, prestador_id, unidade_id, nome, endereco, ativo
)

cotas (
  id, procedimento_id, especialidade_id, prestador_id, local_atendimento_id,
  origem, quantidade, periodo_inicio, periodo_fim, ativo
)

agendas (
  id, profissional_id, prestador_id, local_atendimento_id,
  especialidade_id, procedimento_id, origem_vaga,
  data, hora_inicio, hora_fim, capacidade, ativo
)

agenda_vagas (
  id, agenda_id, data_hora, status, bloqueio_motivo
)

solicitacoes (
  id, numero, paciente_id, tipo, unidade_solicitante_id,
  profissional_solicitante_id, especialidade_id, procedimento_id,
  cid, resumo_clinico, prioridade_atual, risco_clinico,
  vulnerabilidade_social, status, protocolo_externo,
  sistema_externo, criado_por, criado_em, atualizado_em
)

solicitacao_anexos (
  id, solicitacao_id, tipo, nome_arquivo, caminho_arquivo,
  mime_type, tamanho_bytes, enviado_por, criado_em
)

solicitacao_historico (
  id, solicitacao_id, status_anterior, status_novo,
  prioridade_anterior, prioridade_nova, observacao,
  usuario_id, criado_em
)

fila_posicoes (
  id, solicitacao_id, fila_chave, posicao, pontuacao,
  criterios_json, registrado_em
)

protocolos_prioridade (
  id, especialidade_id, procedimento_id, nome, descricao,
  criterios_json, ativo
)

agendamentos (
  id, solicitacao_id, vaga_id, paciente_id, status,
  data_hora_agendada, confirmado_em, canal_confirmacao,
  observacao, criado_por, criado_em, atualizado_em
)

transportes (
  id, solicitacao_id, paciente_id, origem, destino,
  data_saida, hora_saida, data_retorno_prevista,
  necessita_acompanhante, acompanhante_nome,
  veiculo_id, motorista_id, status, observacao
)

veiculos (
  id, placa, modelo, capacidade, adaptado, ativo
)

logs_auditoria (
  id, usuario_id, acao, entidade, entidade_id,
  ip, user_agent, dados_anteriores_json, dados_novos_json, criado_em
)

mensagens (
  id, solicitacao_id, remetente_id, destinatario_id,
  unidade_destinataria_id, assunto, mensagem, lida_em, criado_em
)
```

### 7.2 Indices recomendados

- `pacientes(cpf)`, unico parcial quando CPF nao for nulo.
- `pacientes(cns)`, unico parcial quando CNS nao for nulo.
- `pacientes(nome, data_nascimento, nome_mae)`.
- `solicitacoes(paciente_id, status)`.
- `solicitacoes(tipo, especialidade_id, procedimento_id, prioridade_atual, status)`.
- `solicitacoes(criado_em)`.
- `agenda_vagas(agenda_id, data_hora, status)`.
- `agendamentos(solicitacao_id)`.
- `logs_auditoria(usuario_id, criado_em)`.

## 8. Telas principais

### 8.1 Login e seguranca

- Login com e-mail/CPF e senha.
- Recuperacao de senha.
- Aceite de termo de responsabilidade.
- Opcao futura de autenticao Gov.br ou SSO municipal.

### 8.2 Painel inicial

- Cards por perfil.
- Pendencias da unidade.
- Solicitacoes recentes.
- Agendamentos proximos.
- Alertas de prazo.
- Indicadores rapidos.

### 8.3 Cadastro de paciente

- Busca rapida por CPF, CNS, nome, data de nascimento e telefone.
- Cadastro completo.
- Alerta de possivel duplicidade.
- Historico de solicitacoes.
- Dados da unidade de referencia e ESF/microarea.

### 8.4 Nova solicitacao

- Selecionar paciente.
- Tipo de solicitacao.
- Especialidade/procedimento.
- Dados clinicos.
- Prioridade sugerida.
- Anexos obrigatorios.
- Enviar para regulacao.

### 8.5 Painel do solicitante UBS

- Minhas solicitacoes.
- Pendencias devolvidas.
- Status por paciente.
- Agendamentos confirmados.
- Resposta a pendencias.

### 8.6 Painel do regulador

- Filtros por prioridade, especialidade, procedimento, UBS, status, tempo de espera e paciente.
- Lista de solicitacoes em analise.
- Visualizacao clinico-administrativa.
- Botoes: autorizar, devolver, negar, reclassificar, agendar, remanejar.
- Historico e anexos.

### 8.7 Fila unica

- Fila por especialidade/procedimento.
- Posicao atual.
- Tempo de espera.
- Prioridade.
- Justificativa de prioridade.
- Sinalizacao de prazo excedido.

### 8.8 Agendas

- Calendario por prestador/profissional/local.
- Mapa de vagas livres, reservadas, agendadas e bloqueadas.
- Agendamento a partir da fila.
- Confirmacao e remarcacao.

### 8.9 Transporte

- Lista de viagens por data.
- Roteiro.
- Pacientes vinculados.
- Motorista/veiculo.
- Status da execucao.

### 8.10 Relatorios

- Tempo medio de espera.
- Demanda reprimida.
- Absenteismo.
- Producao por unidade.
- Procedimentos mais solicitados.
- Pacientes acima do prazo.
- Cotas utilizadas e ociosas.
- Exportacao XLSX, CSV e PDF.

### 8.11 Auditoria

- Logs de acesso.
- Logs de alteracao.
- Historico de prioridade.
- Historico de status.
- Exportacoes realizadas.

### 8.12 Painel publico anonimizado

- Consulta por numero de protocolo ou codigo anonimizado.
- Posicao aproximada na fila.
- Especialidade/procedimento.
- Data de entrada.
- Sem nome, CPF, CNS, telefone, endereco ou dado clinico.
- Publicacao condicionada a parecer juridico e regras locais.

## 9. Indicadores de gestao

- Total de solicitacoes por periodo.
- Solicitacoes por tipo.
- Solicitacoes por UBS/ESF.
- Tempo medio e mediano de espera por especialidade/procedimento.
- Percentual aguardando acima do prazo municipal.
- Demanda reprimida por especialidade/procedimento.
- Fila por prioridade.
- Taxa de autorizacao, negacao e devolucao por pendencia.
- Principais motivos de pendencia.
- Absenteismo por paciente, UBS, prestador, especialidade e procedimento.
- Vagas ofertadas, usadas, ociosas e bloqueadas.
- Producao por prestador/profissional/local.
- Transporte: viagens, pacientes transportados, faltas, km estimado e ocupacao.
- Cirurgias eletivas: fila, autorizadas, realizadas, suspensas e aguardando exames.
- Solicitacoes vinculadas a SUSfacil-MG por status/protocolo.
- Tempo medio entre solicitacao, autorizacao, agendamento e atendimento.

## 10. Requisitos funcionais

RF01 - Permitir autenticao segura de usuarios.

RF02 - Permitir cadastro, edicao, inativacao e busca de pacientes.

RF03 - Validar duplicidade de paciente por CPF, CNS e dados demograficos.

RF04 - Permitir cadastro da rede: unidades, prestadores, profissionais, especialidades, procedimentos, agendas, cotas e locais.

RF05 - Permitir referencia a CNES em estabelecimentos e SIGTAP em procedimentos.

RF06 - Permitir abertura de solicitacao de consulta, exame, procedimento, cirurgia eletiva, transporte e apoio a SUSfacil-MG.

RF07 - Permitir anexar documentos por tipo e obrigatoriedade configuravel.

RF08 - Permitir classificacao de prioridade com justificativa.

RF09 - Permitir configurar criterios clinicos por especialidade/procedimento.

RF10 - Permitir fila unica municipal por especialidade/procedimento.

RF11 - Registrar historico de status, prioridade e posicao na fila.

RF12 - Permitir analise, autorizacao, negacao, devolucao, reclassificacao, remanejamento e agendamento pela central.

RF13 - Permitir comunicacao entre UBS e central de regulacao.

RF14 - Permitir agenda por profissional, especialidade, procedimento, local e prestador.

RF15 - Controlar vagas proprias, contratadas, consorcio e referencias regionais.

RF16 - Registrar confirmacao, falta, cancelamento, remarcacao e atendimento.

RF17 - Gerenciar transporte sanitario vinculado ou nao a solicitacoes assistenciais.

RF18 - Gerar relatorios gerenciais com filtros e exportacao.

RF19 - Registrar logs de acesso, leitura, alteracao e exportacao.

RF20 - Permitir API REST para integracoes futuras.

## 11. Requisitos nao funcionais

- Sistema web responsivo, acessivel em desktop, tablet e celular.
- Interface simples, com poucos cliques para UBS e regulador.
- Banco PostgreSQL.
- API REST documentada.
- Controle de acesso por perfil e permissao.
- Criptografia de senha com algoritmo forte.
- Criptografia ou protecao reforcada para dados sensiveis e anexos.
- HTTPS obrigatorio.
- Backup automatico diario, com teste periodico de restauracao.
- Ambiente de homologacao separado da producao.
- Logs estruturados de aplicacao e auditoria.
- Disponibilidade alvo inicial: 99% em horario comercial.
- Tempo de resposta alvo: ate 2 segundos para telas comuns em rede municipal adequada.
- Exportacoes grandes devem ser processadas de forma assincroma.
- Compatibilidade com navegadores atuais.
- Observabilidade minima: logs, erros, status de jobs, backup e uso de armazenamento.

## 12. Criterios de aceite

### MVP

- Usuario administrador consegue cadastrar perfis, unidades, profissionais, especialidades e procedimentos.
- UBS consegue cadastrar paciente e sistema alerta duplicidade.
- UBS consegue abrir solicitacao com anexo obrigatorio.
- Regulador consegue visualizar painel, filtrar solicitacoes e alterar status.
- Regulador consegue autorizar, devolver, negar e reclassificar com justificativa.
- Sistema gera fila unica por especialidade/procedimento.
- Sistema agenda uma solicitacao autorizada em vaga disponivel.
- Sistema registra falta, atendimento e cancelamento.
- Relatorios basicos exibem fila, tempo de espera, demanda reprimida e absenteismo.
- Logs registram alteracoes de status, prioridade e dados sensiveis.

### Versao 2

- Cotas por prestador/origem funcionando.
- Transporte sanitario com roteiro e execucao.
- Protocolos configuraveis por especialidade/procedimento.
- Notificacao por WhatsApp/SMS/e-mail quando contratado/disponivel.
- Exportacao XLSX, CSV e PDF.
- Painel publico anonimizado homologado juridicamente.

### Versao 3

- API REST documentada e com tokens.
- Integracoes com bases/sistemas externos quando tecnicamente e juridicamente possivel.
- BI municipal com extracao automatica.
- Sincronizacoes CNES/SIGTAP.
- Estrategia de interoperabilidade com RNDS ou padroes nacionais, quando aplicavel.

## 13. Roadmap

### MVP - 8 a 12 semanas

Objetivo: organizar a fila municipal e o trabalho da central.

- Fundacao tecnica: autenticacao, perfis, auditoria, PostgreSQL e anexos.
- Cadastro de pacientes com deduplicacao.
- Cadastro basico da rede.
- Solicitacoes de consulta, exame e procedimento.
- Prioridade e status.
- Painel do regulador.
- Fila unica municipal.
- Agendamento simples.
- Relatorios essenciais.
- Treinamento inicial com UBS e central.

### Versao 2 - 3 a 6 meses

Objetivo: ampliar controle operacional e reduzir absenteismo.

- Cotas por prestador/origem.
- Agenda avancada.
- Transporte sanitario.
- Comunicacao interna estruturada.
- Notificacoes por WhatsApp/SMS/e-mail.
- Protocolos configuraveis.
- Relatorios avancados.
- Painel publico anonimizado, se aprovado.

### Versao 3 - 6 a 12 meses

Objetivo: interoperabilidade, inteligencia de gestao e maturidade.

- API REST publica para integracoes autorizadas.
- Importacao/consulta CNES e SIGTAP.
- Integracao com e-SUS APS/PEC e CADSUS/CNS quando disponivel.
- Apoio estruturado ao fluxo SUSfacil-MG.
- BI municipal.
- Monitoramento de SLA e qualidade assistencial.
- Automacoes de auditoria e alerta.

## 14. Riscos do projeto

- Baixa qualidade cadastral de pacientes.
- Duplicidade de pacientes e solicitacoes.
- Resistência de equipes a abandonar controles paralelos em planilhas.
- Falta de padronizacao dos criterios de prioridade.
- Dependencia de conectividade nas UBS.
- Indefinicao de responsabilidades entre UBS, central, prestadores e transporte.
- Expectativa incorreta de substituicao do SUSfacil-MG.
- Integracoes oficiais indisponiveis, lentas ou dependentes de autorizacao.
- Vazamento de dados sensiveis por permissao excessiva ou exportacoes.
- Falta de rotina de backup/restauracao.
- Ausencia de treinamento continuo.

Mitigacoes:

- Diagnostico inicial detalhado.
- Implantacao por fases.
- Comitê municipal de regulacao.
- Protocolos e regras publicados internamente.
- Treinamento pratico por perfil.
- Auditoria ativa.
- Plano de contingencia em caso de indisponibilidade.

## 15. Sugestao de tecnologias

### Opcao recomendada para municipio pequeno/medio

- Backend: Laravel 11/12 ou Node.js/NestJS.
- Frontend: React, Vue ou Blade/Inertia, priorizando simplicidade operacional.
- Banco: PostgreSQL.
- Cache/fila: Redis, se houver notificacoes/jobs.
- Armazenamento: disco protegido ou S3 compativel, com antivirus e controle de acesso.
- Relatorios: exportacao XLSX/CSV/PDF.
- API: REST com OpenAPI/Swagger.
- Autenticacao: sessao segura ou JWT para API; 2FA para administradores/reguladores, se possivel.
- Hospedagem: nuvem brasileira/contratada ou servidor municipal com HTTPS, backup e monitoramento.

### Recomendacao pragmatica

Para uma prefeitura de 17 mil habitantes, a melhor arquitetura inicial e um monolito modular bem organizado, com PostgreSQL e API interna. Microservicos nao sao recomendados no inicio, pois aumentam custo operacional sem ganho proporcional.

## 16. Arquitetura sugerida

```mermaid
flowchart LR
  UBS["UBS/ESF"] --> WEB["Sistema Web Responsivo"]
  REG["Central Municipal de Regulacao"] --> WEB
  PREST["Prestadores/Consorcios"] --> WEB
  TRANS["Transporte Sanitario"] --> WEB
  WEB --> API["Backend API REST"]
  API --> PG["PostgreSQL"]
  API --> FILES["Anexos Protegidos"]
  API --> AUDIT["Logs/Auditoria"]
  API -. futuro .-> CADSUS["CADSUS/CNS"]
  API -. futuro .-> ESUS["e-SUS APS/PEC"]
  API -. futuro .-> CNES["CNES"]
  API -. futuro .-> SIGTAP["SIGTAP"]
  API -. apoio .-> SUSFACIL["SUSfacil-MG"]
  API -. futuro .-> MSG["WhatsApp/SMS/E-mail"]
  API --> BI["BI/Relatorios"]
```

## 17. Plano de implantacao

### Fase 1 - Diagnostico

- Levantar todas as filas atuais: papel, planilhas, WhatsApp, sistemas e cadernos.
- Identificar unidades solicitantes e responsaveis.
- Mapear prestadores, consorcios e referencias regionais.
- Levantar especialidades/procedimentos com maior demanda.
- Levantar regras atuais de prioridade.
- Identificar fluxos com SUSfacil-MG.
- Avaliar conectividade e computadores nas UBS.
- Revisar LGPD, termos e perfis.

### Fase 2 - Parametrizacao

- Cadastrar unidades, equipes, usuarios e perfis.
- Cadastrar especialidades/procedimentos prioritarios.
- Configurar status, prioridades, protocolos iniciais e documentos obrigatorios.
- Cadastrar prestadores, agendas e cotas iniciais.

### Fase 3 - Piloto

- Selecionar 1 ou 2 UBS e a central municipal.
- Rodar em paralelo por 2 a 4 semanas.
- Corrigir fluxos, campos, relatorios e regras.
- Validar relatorios com a gestao.

### Fase 4 - Implantacao geral

- Treinar todas as UBS/ESF.
- Migrar filas existentes saneadas.
- Definir data de corte para novas solicitacoes somente pelo sistema.
- Monitorar pendencias diariamente no primeiro mes.

### Fase 5 - Maturidade

- Implantar cotas avancadas, transporte e comunicacao.
- Revisar protocolos.
- Publicar indicadores mensais.
- Avaliar painel publico anonimizado.
- Planejar integracoes.

## 18. Estrategia de treinamento

Treinamento por perfil:

- Solicitante UBS: cadastro de paciente, busca, nova solicitacao, anexos, pendencias e acompanhamento.
- Regulador: analise, classificacao, fila, agendamento, devolucao, negacao, remanejamento e auditoria.
- Gestor: indicadores, relatorios, demanda reprimida, cotas e monitoramento.
- Prestador: agenda, atendimento, falta e resultado.
- Transporte: roteiro, execucao e ocorrencias.
- Administrador: usuarios, perfis, parametros, backup e suporte.

Formato:

- Oficinas presenciais curtas, com casos reais.
- Manual rapido por perfil.
- Ambiente de homologacao para treinamento.
- Plantao de duvidas nos primeiros 15 dias.
- Reforco mensal nos primeiros 3 meses.

## 19. Checklist para diagnostico inicial

### Governanca

- Existe central municipal de regulacao formalizada?
- Quem autoriza consultas, exames, procedimentos e transporte?
- Existem protocolos escritos por especialidade?
- Existe comite ou responsavel tecnico pela regulacao?
- Como sao tratadas urgencias e referencias estaduais?

### Filas atuais

- Quais filas existem hoje?
- Onde estao armazenadas: papel, Excel, sistema, WhatsApp?
- Ha fila unica ou filas por unidade?
- Como e definida a prioridade?
- Ha historico de solicitacoes atendidas e faltas?

### Rede e oferta

- Quais UBS/ESF existem?
- Quais prestadores proprios/contratados?
- Quais consorcios intermunicipais?
- Quais especialidades/procedimentos tem cota mensal?
- Quais referencias regionais sao usadas?
- Quais fluxos dependem do SUSfacil-MG?

### Dados e sistemas

- O municipio usa e-SUS APS/PEC?
- Existe acesso a CADSUS/CNS?
- CNES das unidades esta atualizado?
- Procedimentos usam codigos SIGTAP?
- Existe BI municipal?

### Operacao

- UBS tem computador e internet adequados?
- Quem digitaliza/anexa pedidos?
- Como o paciente e avisado?
- Existe WhatsApp institucional?
- Como e registrado absenteismo?
- Como e organizado transporte sanitario?

### LGPD e seguranca

- Usuarios sao individuais ou compartilhados?
- Existe termo de responsabilidade?
- Ha backup regular?
- Quem pode exportar dados?
- Ha controle de acesso por perfil?
- Ha procedimento para desligamento de usuarios?

## 20. Backlog inicial priorizado

### Prioridade alta

- Autenticacao, perfis e logs.
- Cadastro de pacientes com deduplicacao.
- Cadastro de unidades, especialidades e procedimentos.
- Solicitacao com anexos.
- Painel regulador.
- Fila unica.
- Agendamento.
- Relatorios basicos.

### Prioridade media

- Cotas.
- Protocolos configuraveis.
- Comunicacao interna.
- Transporte sanitario.
- Exportacoes avancadas.
- Painel publico anonimizado.

### Prioridade baixa/integracoes

- CADSUS/CNS.
- e-SUS APS/PEC.
- CNES/SIGTAP automatico.
- SUSfacil-MG.
- BI automatizado.
- WhatsApp/SMS/e-mail.

## 21. Observacoes finais para contratacao ou desenvolvimento

O projeto deve ser contratado ou desenvolvido em fases, com entregas demonstraveis a cada 2 ou 3 semanas. A primeira meta nao deve ser "integrar tudo", mas sim eliminar filas paralelas, dar visibilidade a demanda reprimida e criar rastreabilidade da decisao regulatoria.

Para um municipio de 17 mil habitantes, o sucesso depende menos de tecnologia sofisticada e mais de:

- cadastro limpo;
- regra clara;
- fluxo simples;
- responsabilidade definida;
- treinamento;
- auditoria;
- relatorio confiavel para gestao.

## 22. Fontes oficiais consultadas

- Ministerio da Saude - Sistemas de Informacao na Regulacao do Acesso: https://www.gov.br/saude/pt-br/composicao/saes/drac/regulacao/regulacao-do-acesso/sistemas-de-informacao
- Ministerio da Saude - Regulação do Acesso: https://www.gov.br/saude/pt-br/composicao/saes/drac/regulacao
- Secretaria de Estado de Saude de Minas Gerais - SUSfacil: https://www.saude.mg.gov.br/programas_e_acoes/susfacil-sesmg/
- Secretaria de Estado de Saude de Minas Gerais - Conexao Minas-Saude/Regulacao: https://www.saude.mg.gov.br/conexaominassaude/regulacao/
- Ministerio da Saude - Sistemas de Informacao em Saude, com referencias a CNES, SIGTAP e SISREG: https://www.gov.br/saude/pt-br/acesso-a-informacao/gestao-do-sus/programacao-regulacao-controle-e-financiamento-da-mac/sistemas-de-informacao-em-saude
- Ministerio da Saude - Compartilhamento de dados de Regulacao do Acesso com a RNDS: https://www.gov.br/saude/pt-br/composicao/saes/drac/regulacao/regulacao-do-acesso/compartilhamento-de-dados-com-a-rnds
