# Plataforma Municipal Integrada de Saude

Projeto conceitual, funcional e inicio do MVP web para uma Plataforma Municipal Integrada de Saude de um municipio de Minas Gerais com aproximadamente 17 mil habitantes.

Documentos principais:

- [docs/plataforma-municipal-integrada-saude.md](docs/plataforma-municipal-integrada-saude.md)
- [docs/projeto-sistema-municipal-regulacao-saude.md](docs/projeto-sistema-municipal-regulacao-saude.md)
- [docs/instalacao-mvp.md](docs/instalacao-mvp.md)

O material cobre:

- cadastro unico do cidadao;
- prontuario eletronico APS;
- prontuario do pronto atendimento/pronto socorro;
- regulacao por carga/cota liberada para UBS;
- receituario eletronico integrado ao estoque da farmacia municipal;
- visao geral do sistema;
- mapa de modulos;
- fluxo da solicitacao ao atendimento;
- perfis e permissoes;
- regras de negocio;
- modelo de dados inicial;
- telas principais;
- indicadores;
- requisitos funcionais e nao funcionais;
- criterios de aceite;
- roadmap;
- riscos;
- tecnologias sugeridas;
- plano de implantacao;
- treinamento;
- checklist de diagnostico inicial.

## MVP iniciado

A primeira base executavel foi criada em PHP sem dependencias externas, conectada ao MySQL/MariaDB do servidor municipal.

Funcionalidades iniciais:

- login e criacao do primeiro administrador;
- painel inicial;
- cadastro e busca de pacientes;
- alerta de duplicidade por CPF/CNS;
- abertura e listagem de solicitacoes;
- fila unica inicial por prioridade e data;
- painel do regulador com filtros Ajax, modal de detalhe e acoes regulatorias;
- consulta de processos regulados em modo somente leitura;
- modulo inicial de prontuario com busca Ajax de pacientes;
- resumo clinico integrado com historico APS e regulatorio;
- atendimento APS/SOAP com sinais vitais, antropometria e encaminhamento automatico para regulacao;
- anexos externos protegidos para pedido, laudo, resultado ou imagem recebidos fora do sistema;
- schema MySQL/MariaDB com usuarios, perfis, pacientes, rede minima, solicitacoes, historico, anexos, agendas e auditoria.

Entrada da aplicacao:

- `public/index.php`
- a raiz `index.php` redireciona para `public/index.php`.
- no servidor atual, use URLs com `index.php`, por exemplo `/regulacao/public/index.php/setup`.

Patches conceituais de evolucao:

- `database/patch_v2_prontuario_integrado.sql`
- `database/patch_v3_cotas_farmacia.sql`

Decisao operacional atual: o pedido da UBS entra na regulacao central, e a central faz o agendamento.

Regra de documentacao: tudo que nasce dentro da plataforma deve ficar registrado de forma estruturada no sistema. Anexos sao reservados para documentos externos.

Organizacao das telas de regulacao:

- `Regulador`: fila de trabalho com `solicitado`, `em_analise` e `pendente`.
- `Consulta`: processos ja `autorizado`, `agendado`, `atendido`, `faltou`, `cancelado` ou `negado`, apenas para leitura.

Proximo passo recomendado: testar o fluxo completo com os pacientes ficticios, registrando atendimento APS, gerando solicitacao e agendando pelo painel do regulador.
