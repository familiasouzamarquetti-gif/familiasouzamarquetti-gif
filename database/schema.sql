create table if not exists usuarios (
    id bigint unsigned not null auto_increment primary key,
    nome varchar(180) not null,
    email varchar(180) not null unique,
    cpf varchar(11) null,
    telefone varchar(30) null,
    senha_hash varchar(255) not null,
    ativo tinyint(1) not null default 1,
    ultimo_acesso_em timestamp null,
    criado_em timestamp not null default current_timestamp,
    atualizado_em timestamp not null default current_timestamp on update current_timestamp
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists perfis (
    id bigint unsigned not null auto_increment primary key,
    nome varchar(80) not null unique,
    descricao text null,
    ativo tinyint(1) not null default 1
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists usuario_perfis (
    usuario_id bigint unsigned not null,
    perfil_id bigint unsigned not null,
    primary key (usuario_id, perfil_id),
    constraint fk_usuario_perfis_usuario foreign key (usuario_id) references usuarios(id) on delete cascade,
    constraint fk_usuario_perfis_perfil foreign key (perfil_id) references perfis(id) on delete cascade
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists unidades (
    id bigint unsigned not null auto_increment primary key,
    nome varchar(180) not null,
    tipo varchar(60) not null,
    cnes varchar(20) null,
    municipio varchar(120) null,
    uf char(2) not null default 'MG',
    endereco text null,
    telefone varchar(30) null,
    ativo tinyint(1) not null default 1,
    criado_em timestamp not null default current_timestamp
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists pacientes (
    id bigint unsigned not null auto_increment primary key,
    nome varchar(220) not null,
    nome_social varchar(220) null,
    cpf varchar(11) null,
    cns varchar(15) null,
    data_nascimento date not null,
    sexo char(1) null,
    nome_mae varchar(220) null,
    telefone_principal varchar(30) null,
    telefone_alternativo varchar(30) null,
    endereco_logradouro varchar(220) null,
    endereco_numero varchar(30) null,
    bairro varchar(120) null,
    municipio varchar(120) null,
    uf char(2) not null default 'MG',
    cep varchar(8) null,
    unidade_referencia_id bigint unsigned null,
    unidade_referencia_texto varchar(180) null,
    equipe_esf varchar(120) null,
    microarea varchar(40) null,
    observacoes text null,
    ativo tinyint(1) not null default 1,
    criado_em timestamp not null default current_timestamp,
    atualizado_em timestamp not null default current_timestamp on update current_timestamp,
    constraint fk_pacientes_unidade foreign key (unidade_referencia_id) references unidades(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create unique index pacientes_cpf_unico on pacientes (cpf);
create unique index pacientes_cns_unico on pacientes (cns);
create index pacientes_busca_nome on pacientes (nome, data_nascimento);
create index pacientes_nome_mae on pacientes (nome_mae);

create table if not exists prestadores (
    id bigint unsigned not null auto_increment primary key,
    nome varchar(180) not null,
    tipo varchar(60) not null,
    cnes varchar(20) null,
    cnpj_cpf varchar(20) null,
    endereco text null,
    telefone varchar(30) null,
    email varchar(180) null,
    ativo tinyint(1) not null default 1,
    criado_em timestamp not null default current_timestamp
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists profissionais (
    id bigint unsigned not null auto_increment primary key,
    nome varchar(180) not null,
    cpf varchar(11) null,
    cns varchar(15) null,
    conselho varchar(20) null,
    conselho_numero varchar(40) null,
    cbo varchar(20) null,
    ativo tinyint(1) not null default 1,
    criado_em timestamp not null default current_timestamp
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists especialidades (
    id bigint unsigned not null auto_increment primary key,
    nome varchar(160) not null unique,
    codigo_cbo_relacionado varchar(20) null,
    ativo tinyint(1) not null default 1
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists procedimentos (
    id bigint unsigned not null auto_increment primary key,
    codigo_sigtap varchar(20) null,
    nome varchar(220) not null,
    tipo varchar(60) not null,
    grupo varchar(120) null,
    subgrupo varchar(120) null,
    exige_autorizacao tinyint(1) not null default 1,
    sexo_permitido varchar(20) null,
    idade_minima int null,
    idade_maxima int null,
    ativo tinyint(1) not null default 1
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists solicitacoes (
    id bigint unsigned not null auto_increment primary key,
    numero varchar(40) not null unique,
    paciente_id bigint unsigned not null,
    tipo varchar(40) not null,
    unidade_solicitante_id bigint unsigned null,
    unidade_solicitante_texto varchar(180) null,
    profissional_solicitante_id bigint unsigned null,
    profissional_solicitante_texto varchar(180) null,
    especialidade_id bigint unsigned null,
    especialidade_nome varchar(160) null,
    procedimento_id bigint unsigned null,
    procedimento_nome varchar(220) null,
    cid varchar(20) null,
    resumo_clinico text not null,
    prioridade_atual varchar(30) not null default 'rotina',
    risco_clinico varchar(60) null,
    vulnerabilidade_social tinyint(1) not null default 0,
    status varchar(30) not null default 'solicitado',
    protocolo_externo varchar(80) null,
    sistema_externo varchar(80) null,
    criado_por bigint unsigned null,
    criado_em timestamp not null default current_timestamp,
    atualizado_em timestamp not null default current_timestamp on update current_timestamp,
    constraint fk_solicitacoes_paciente foreign key (paciente_id) references pacientes(id),
    constraint fk_solicitacoes_unidade foreign key (unidade_solicitante_id) references unidades(id),
    constraint fk_solicitacoes_profissional foreign key (profissional_solicitante_id) references profissionais(id),
    constraint fk_solicitacoes_especialidade foreign key (especialidade_id) references especialidades(id),
    constraint fk_solicitacoes_procedimento foreign key (procedimento_id) references procedimentos(id),
    constraint fk_solicitacoes_usuario foreign key (criado_por) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create index solicitacoes_paciente_status on solicitacoes (paciente_id, status);
create index solicitacoes_fila on solicitacoes (status, prioridade_atual, especialidade_nome, procedimento_nome, criado_em);

create table if not exists solicitacao_historico (
    id bigint unsigned not null auto_increment primary key,
    solicitacao_id bigint unsigned not null,
    status_anterior varchar(30) null,
    status_novo varchar(30) null,
    prioridade_anterior varchar(30) null,
    prioridade_nova varchar(30) null,
    observacao text null,
    usuario_id bigint unsigned null,
    criado_em timestamp not null default current_timestamp,
    constraint fk_historico_solicitacao foreign key (solicitacao_id) references solicitacoes(id) on delete cascade,
    constraint fk_historico_usuario foreign key (usuario_id) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists solicitacao_anexos (
    id bigint unsigned not null auto_increment primary key,
    solicitacao_id bigint unsigned not null,
    tipo varchar(60) not null,
    nome_arquivo varchar(255) not null,
    caminho_arquivo varchar(500) not null,
    mime_type varchar(120) null,
    tamanho_bytes bigint unsigned null,
    enviado_por bigint unsigned null,
    criado_em timestamp not null default current_timestamp,
    constraint fk_anexos_solicitacao foreign key (solicitacao_id) references solicitacoes(id) on delete cascade,
    constraint fk_anexos_usuario foreign key (enviado_por) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists agendas (
    id bigint unsigned not null auto_increment primary key,
    profissional_id bigint unsigned null,
    prestador_id bigint unsigned null,
    unidade_id bigint unsigned null,
    especialidade_id bigint unsigned null,
    procedimento_id bigint unsigned null,
    origem_vaga varchar(40) not null default 'propria',
    data date not null,
    hora_inicio time not null,
    hora_fim time not null,
    capacidade int not null default 1,
    ativo tinyint(1) not null default 1,
    criado_em timestamp not null default current_timestamp,
    constraint fk_agendas_profissional foreign key (profissional_id) references profissionais(id),
    constraint fk_agendas_prestador foreign key (prestador_id) references prestadores(id),
    constraint fk_agendas_unidade foreign key (unidade_id) references unidades(id),
    constraint fk_agendas_especialidade foreign key (especialidade_id) references especialidades(id),
    constraint fk_agendas_procedimento foreign key (procedimento_id) references procedimentos(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists agenda_vagas (
    id bigint unsigned not null auto_increment primary key,
    agenda_id bigint unsigned not null,
    data_hora datetime not null,
    status varchar(30) not null default 'livre',
    bloqueio_motivo text null,
    constraint fk_vagas_agenda foreign key (agenda_id) references agendas(id) on delete cascade
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists agendamentos (
    id bigint unsigned not null auto_increment primary key,
    solicitacao_id bigint unsigned not null,
    vaga_id bigint unsigned null,
    paciente_id bigint unsigned not null,
    status varchar(30) not null default 'agendado',
    data_hora_agendada datetime not null,
    confirmado_em datetime null,
    canal_confirmacao varchar(40) null,
    observacao text null,
    criado_por bigint unsigned null,
    criado_em timestamp not null default current_timestamp,
    atualizado_em timestamp not null default current_timestamp on update current_timestamp,
    constraint fk_agendamentos_solicitacao foreign key (solicitacao_id) references solicitacoes(id),
    constraint fk_agendamentos_vaga foreign key (vaga_id) references agenda_vagas(id),
    constraint fk_agendamentos_paciente foreign key (paciente_id) references pacientes(id),
    constraint fk_agendamentos_usuario foreign key (criado_por) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists logs_auditoria (
    id bigint unsigned not null auto_increment primary key,
    usuario_id bigint unsigned null,
    acao varchar(80) not null,
    entidade varchar(120) not null,
    entidade_id varchar(80) null,
    ip varchar(45) null,
    user_agent text null,
    dados_anteriores_json json null,
    dados_novos_json json null,
    criado_em timestamp not null default current_timestamp,
    constraint fk_logs_usuario foreign key (usuario_id) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

insert ignore into perfis (nome, descricao)
values
    ('administrador', 'Administra usuarios, parametros e seguranca.'),
    ('gestor', 'Consulta indicadores, oferta, cotas e relatorios.'),
    ('regulador', 'Analisa, reclassifica, autoriza, devolve, nega e agenda solicitacoes.'),
    ('solicitante_ubs', 'Cadastra pacientes e abre solicitacoes pela UBS/ESF.'),
    ('prestador', 'Consulta agendas e registra atendimento/falta.'),
    ('auditor', 'Consulta logs, historicos e trilhas de auditoria.'),
    ('transporte', 'Gerencia solicitacoes e execucao do transporte sanitario.'),
    ('visualizador', 'Consulta limitada conforme permissao.');
