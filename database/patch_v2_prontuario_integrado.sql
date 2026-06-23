-- Patch conceitual v2 - Prontuario integrado
-- Nao executar em producao sem revisar permissoes, telas e fluxo de implantacao.

create table if not exists atendimentos (
    id bigint unsigned not null auto_increment primary key,
    paciente_id bigint unsigned not null,
    unidade_id bigint unsigned null,
    profissional_id bigint unsigned null,
    origem varchar(30) not null,
    tipo varchar(40) not null,
    status varchar(30) not null default 'aberto',
    data_inicio datetime not null default current_timestamp,
    data_fim datetime null,
    queixa_principal text null,
    ciap_codigo varchar(20) null,
    cid_codigo varchar(20) null,
    criado_por bigint unsigned null,
    criado_em timestamp not null default current_timestamp,
    atualizado_em timestamp not null default current_timestamp on update current_timestamp,
    constraint fk_atendimentos_paciente foreign key (paciente_id) references pacientes(id),
    constraint fk_atendimentos_unidade foreign key (unidade_id) references unidades(id),
    constraint fk_atendimentos_profissional foreign key (profissional_id) references profissionais(id),
    constraint fk_atendimentos_usuario foreign key (criado_por) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists atendimento_soap (
    id bigint unsigned not null auto_increment primary key,
    atendimento_id bigint unsigned not null,
    subjetivo text null,
    objetivo text null,
    avaliacao text null,
    plano text null,
    assinado_em datetime null,
    assinado_por bigint unsigned null,
    criado_em timestamp not null default current_timestamp,
    atualizado_em timestamp not null default current_timestamp on update current_timestamp,
    constraint fk_soap_atendimento foreign key (atendimento_id) references atendimentos(id) on delete cascade,
    constraint fk_soap_assinatura foreign key (assinado_por) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists sinais_vitais (
    id bigint unsigned not null auto_increment primary key,
    atendimento_id bigint unsigned not null,
    paciente_id bigint unsigned not null,
    pressao_sistolica int null,
    pressao_diastolica int null,
    frequencia_cardiaca int null,
    frequencia_respiratoria int null,
    temperatura decimal(4,1) null,
    saturacao int null,
    glicemia int null,
    dor_escala int null,
    registrado_por bigint unsigned null,
    registrado_em datetime not null default current_timestamp,
    constraint fk_sinais_atendimento foreign key (atendimento_id) references atendimentos(id) on delete cascade,
    constraint fk_sinais_paciente foreign key (paciente_id) references pacientes(id),
    constraint fk_sinais_usuario foreign key (registrado_por) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists antropometria (
    id bigint unsigned not null auto_increment primary key,
    atendimento_id bigint unsigned not null,
    paciente_id bigint unsigned not null,
    peso decimal(6,2) null,
    altura decimal(5,2) null,
    imc decimal(5,2) null,
    perimetro_cefalico decimal(5,2) null,
    circunferencia_abdominal decimal(5,2) null,
    registrado_por bigint unsigned null,
    registrado_em datetime not null default current_timestamp,
    constraint fk_antropometria_atendimento foreign key (atendimento_id) references atendimentos(id) on delete cascade,
    constraint fk_antropometria_paciente foreign key (paciente_id) references pacientes(id),
    constraint fk_antropometria_usuario foreign key (registrado_por) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists alergias (
    id bigint unsigned not null auto_increment primary key,
    paciente_id bigint unsigned not null,
    agente varchar(180) not null,
    reacao text null,
    gravidade varchar(30) null,
    ativo tinyint(1) not null default 1,
    registrado_por bigint unsigned null,
    criado_em timestamp not null default current_timestamp,
    constraint fk_alergias_paciente foreign key (paciente_id) references pacientes(id),
    constraint fk_alergias_usuario foreign key (registrado_por) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists condicoes_cronicas (
    id bigint unsigned not null auto_increment primary key,
    paciente_id bigint unsigned not null,
    tipo varchar(80) not null,
    descricao varchar(220) not null,
    cid_codigo varchar(20) null,
    ciap_codigo varchar(20) null,
    inicio_em date null,
    ativo tinyint(1) not null default 1,
    registrado_por bigint unsigned null,
    criado_em timestamp not null default current_timestamp,
    constraint fk_condicoes_paciente foreign key (paciente_id) references pacientes(id),
    constraint fk_condicoes_usuario foreign key (registrado_por) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists medicamentos (
    id bigint unsigned not null auto_increment primary key,
    nome varchar(180) not null,
    concentracao varchar(80) null,
    forma_farmaceutica varchar(80) null,
    unidade varchar(40) null,
    padronizado tinyint(1) not null default 1,
    controlado tinyint(1) not null default 0,
    ativo tinyint(1) not null default 1
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists prescricoes (
    id bigint unsigned not null auto_increment primary key,
    atendimento_id bigint unsigned null,
    paciente_id bigint unsigned not null,
    profissional_id bigint unsigned null,
    status varchar(30) not null default 'emitida',
    orientacoes text null,
    assinado_em datetime null,
    assinado_por bigint unsigned null,
    criado_em timestamp not null default current_timestamp,
    constraint fk_prescricoes_atendimento foreign key (atendimento_id) references atendimentos(id),
    constraint fk_prescricoes_paciente foreign key (paciente_id) references pacientes(id),
    constraint fk_prescricoes_profissional foreign key (profissional_id) references profissionais(id),
    constraint fk_prescricoes_assinatura foreign key (assinado_por) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists prescricao_itens (
    id bigint unsigned not null auto_increment primary key,
    prescricao_id bigint unsigned not null,
    medicamento_id bigint unsigned null,
    medicamento_texto varchar(220) not null,
    dose varchar(80) null,
    via varchar(60) null,
    frequencia varchar(80) null,
    duracao varchar(80) null,
    uso_continuo tinyint(1) not null default 0,
    orientacoes text null,
    constraint fk_itens_prescricao foreign key (prescricao_id) references prescricoes(id) on delete cascade,
    constraint fk_itens_medicamento foreign key (medicamento_id) references medicamentos(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists exame_solicitacoes (
    id bigint unsigned not null auto_increment primary key,
    atendimento_id bigint unsigned null,
    solicitacao_regulacao_id bigint unsigned null,
    paciente_id bigint unsigned not null,
    exame_nome varchar(220) not null,
    justificativa text null,
    prioridade varchar(30) not null default 'rotina',
    status varchar(30) not null default 'solicitado',
    solicitado_por bigint unsigned null,
    criado_em timestamp not null default current_timestamp,
    constraint fk_exames_atendimento foreign key (atendimento_id) references atendimentos(id),
    constraint fk_exames_regulacao foreign key (solicitacao_regulacao_id) references solicitacoes(id),
    constraint fk_exames_paciente foreign key (paciente_id) references pacientes(id),
    constraint fk_exames_usuario foreign key (solicitado_por) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists exame_resultados (
    id bigint unsigned not null auto_increment primary key,
    exame_solicitacao_id bigint unsigned not null,
    resultado_texto text null,
    laudo_arquivo varchar(500) null,
    alterado tinyint(1) not null default 0,
    realizado_em datetime null,
    registrado_por bigint unsigned null,
    criado_em timestamp not null default current_timestamp,
    constraint fk_resultados_exame foreign key (exame_solicitacao_id) references exame_solicitacoes(id) on delete cascade,
    constraint fk_resultados_usuario foreign key (registrado_por) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists encaminhamentos (
    id bigint unsigned not null auto_increment primary key,
    atendimento_id bigint unsigned not null,
    paciente_id bigint unsigned not null,
    solicitacao_regulacao_id bigint unsigned null,
    destino_tipo varchar(40) not null,
    destino_descricao varchar(220) not null,
    justificativa text not null,
    prioridade_sugerida varchar(30) not null default 'rotina',
    status varchar(30) not null default 'rascunho',
    criado_por bigint unsigned null,
    criado_em timestamp not null default current_timestamp,
    constraint fk_encaminhamentos_atendimento foreign key (atendimento_id) references atendimentos(id),
    constraint fk_encaminhamentos_paciente foreign key (paciente_id) references pacientes(id),
    constraint fk_encaminhamentos_solicitacao foreign key (solicitacao_regulacao_id) references solicitacoes(id),
    constraint fk_encaminhamentos_usuario foreign key (criado_por) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists contrarreferencias (
    id bigint unsigned not null auto_increment primary key,
    solicitacao_regulacao_id bigint unsigned not null,
    paciente_id bigint unsigned not null,
    atendimento_origem_id bigint unsigned null,
    prestador_texto varchar(220) null,
    profissional_texto varchar(180) null,
    conduta text not null,
    orientacoes_aps text null,
    necessita_retorno tinyint(1) not null default 0,
    registrado_por bigint unsigned null,
    criado_em timestamp not null default current_timestamp,
    constraint fk_contra_solicitacao foreign key (solicitacao_regulacao_id) references solicitacoes(id),
    constraint fk_contra_paciente foreign key (paciente_id) references pacientes(id),
    constraint fk_contra_atendimento foreign key (atendimento_origem_id) references atendimentos(id),
    constraint fk_contra_usuario foreign key (registrado_por) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists pa_atendimentos (
    id bigint unsigned not null auto_increment primary key,
    atendimento_id bigint unsigned not null,
    senha varchar(30) null,
    status_pa varchar(30) not null default 'aguardando_classificacao',
    desfecho varchar(30) null,
    hora_chegada datetime not null default current_timestamp,
    hora_classificacao datetime null,
    hora_primeiro_atendimento datetime null,
    hora_saida datetime null,
    constraint fk_pa_atendimento foreign key (atendimento_id) references atendimentos(id) on delete cascade
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists pa_classificacoes_risco (
    id bigint unsigned not null auto_increment primary key,
    atendimento_id bigint unsigned not null,
    protocolo varchar(80) not null default 'municipal',
    risco varchar(20) not null,
    queixa_principal text not null,
    observacao text null,
    classificado_por bigint unsigned null,
    classificado_em datetime not null default current_timestamp,
    constraint fk_classificacao_atendimento foreign key (atendimento_id) references atendimentos(id) on delete cascade,
    constraint fk_classificacao_usuario foreign key (classificado_por) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists documentos_clinicos (
    id bigint unsigned not null auto_increment primary key,
    atendimento_id bigint unsigned null,
    paciente_id bigint unsigned not null,
    tipo varchar(60) not null,
    titulo varchar(180) not null,
    conteudo text not null,
    status varchar(30) not null default 'emitido',
    assinado_em datetime null,
    assinado_por bigint unsigned null,
    criado_em timestamp not null default current_timestamp,
    constraint fk_documentos_atendimento foreign key (atendimento_id) references atendimentos(id),
    constraint fk_documentos_paciente foreign key (paciente_id) references pacientes(id),
    constraint fk_documentos_assinatura foreign key (assinado_por) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists logs_prontuario (
    id bigint unsigned not null auto_increment primary key,
    usuario_id bigint unsigned null,
    paciente_id bigint unsigned not null,
    atendimento_id bigint unsigned null,
    acao varchar(80) not null,
    ip varchar(45) null,
    user_agent text null,
    criado_em timestamp not null default current_timestamp,
    constraint fk_logs_prontuario_usuario foreign key (usuario_id) references usuarios(id),
    constraint fk_logs_prontuario_paciente foreign key (paciente_id) references pacientes(id),
    constraint fk_logs_prontuario_atendimento foreign key (atendimento_id) references atendimentos(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;
