-- Patch conceitual v3 - Cotas de regulacao e farmacia municipal
-- Nao executar em producao sem revisar regras operacionais, permissoes e migracoes.

create table if not exists cotas (
    id bigint unsigned not null auto_increment primary key,
    competencia char(7) not null,
    unidade_id bigint unsigned null,
    unidade_texto varchar(180) null,
    especialidade_id bigint unsigned null,
    especialidade_nome varchar(160) null,
    procedimento_id bigint unsigned null,
    procedimento_nome varchar(220) null,
    prestador_id bigint unsigned null,
    origem_vaga varchar(40) not null default 'propria',
    quantidade_liberada int not null default 0,
    quantidade_consumida int not null default 0,
    reserva_tecnica int not null default 0,
    vigencia_inicio date not null,
    vigencia_fim date not null,
    permite_agendamento_direto tinyint(1) not null default 1,
    exige_regulacao tinyint(1) not null default 0,
    status varchar(30) not null default 'ativa',
    observacao text null,
    criado_por bigint unsigned null,
    criado_em timestamp not null default current_timestamp,
    atualizado_em timestamp not null default current_timestamp on update current_timestamp,
    constraint fk_cotas_unidade foreign key (unidade_id) references unidades(id),
    constraint fk_cotas_especialidade foreign key (especialidade_id) references especialidades(id),
    constraint fk_cotas_procedimento foreign key (procedimento_id) references procedimentos(id),
    constraint fk_cotas_prestador foreign key (prestador_id) references prestadores(id),
    constraint fk_cotas_usuario foreign key (criado_por) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create index idx_cotas_saldo on cotas (
    competencia,
    unidade_id,
    especialidade_id,
    procedimento_id,
    prestador_id,
    status
);

create table if not exists cota_consumos (
    id bigint unsigned not null auto_increment primary key,
    cota_id bigint unsigned not null,
    solicitacao_id bigint unsigned null,
    agendamento_id bigint unsigned null,
    paciente_id bigint unsigned not null,
    quantidade int not null default 1,
    tipo varchar(30) not null default 'consumo',
    motivo varchar(120) null,
    criado_por bigint unsigned null,
    criado_em timestamp not null default current_timestamp,
    constraint fk_cota_consumos_cota foreign key (cota_id) references cotas(id),
    constraint fk_cota_consumos_solicitacao foreign key (solicitacao_id) references solicitacoes(id),
    constraint fk_cota_consumos_agendamento foreign key (agendamento_id) references agendamentos(id),
    constraint fk_cota_consumos_paciente foreign key (paciente_id) references pacientes(id),
    constraint fk_cota_consumos_usuario foreign key (criado_por) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists cota_remanejamentos (
    id bigint unsigned not null auto_increment primary key,
    cota_origem_id bigint unsigned not null,
    cota_destino_id bigint unsigned not null,
    quantidade int not null,
    justificativa text not null,
    criado_por bigint unsigned null,
    criado_em timestamp not null default current_timestamp,
    constraint fk_remanejamento_origem foreign key (cota_origem_id) references cotas(id),
    constraint fk_remanejamento_destino foreign key (cota_destino_id) references cotas(id),
    constraint fk_remanejamento_usuario foreign key (criado_por) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists cota_movimentacoes (
    id bigint unsigned not null auto_increment primary key,
    cota_id bigint unsigned not null,
    acao varchar(60) not null,
    quantidade_anterior int null,
    quantidade_nova int null,
    reserva_anterior int null,
    reserva_nova int null,
    justificativa text null,
    usuario_id bigint unsigned null,
    criado_em timestamp not null default current_timestamp,
    constraint fk_cota_mov_cota foreign key (cota_id) references cotas(id),
    constraint fk_cota_mov_usuario foreign key (usuario_id) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists demanda_reprimida_cotas (
    id bigint unsigned not null auto_increment primary key,
    paciente_id bigint unsigned not null,
    unidade_id bigint unsigned null,
    unidade_texto varchar(180) null,
    especialidade_nome varchar(160) null,
    procedimento_nome varchar(220) null,
    motivo varchar(80) not null default 'sem_cota',
    atendimento_id bigint unsigned null,
    solicitacao_id bigint unsigned null,
    criado_em timestamp not null default current_timestamp,
    constraint fk_demanda_cota_paciente foreign key (paciente_id) references pacientes(id),
    constraint fk_demanda_cota_unidade foreign key (unidade_id) references unidades(id),
    constraint fk_demanda_cota_atendimento foreign key (atendimento_id) references atendimentos(id),
    constraint fk_demanda_cota_solicitacao foreign key (solicitacao_id) references solicitacoes(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists farmacias (
    id bigint unsigned not null auto_increment primary key,
    nome varchar(180) not null,
    unidade_id bigint unsigned null,
    responsavel varchar(180) null,
    telefone varchar(30) null,
    ativo tinyint(1) not null default 1,
    criado_em timestamp not null default current_timestamp,
    constraint fk_farmacias_unidade foreign key (unidade_id) references unidades(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

alter table medicamentos
    add column if not exists apresentacao varchar(120) null,
    add column if not exists unidade_dispensacao varchar(80) null,
    add column if not exists estoque_minimo int null,
    add column if not exists previsao_reposicao date null;

create table if not exists medicamento_alternativas (
    id bigint unsigned not null auto_increment primary key,
    medicamento_id bigint unsigned not null,
    alternativa_id bigint unsigned not null,
    observacao text null,
    ativo tinyint(1) not null default 1,
    constraint fk_med_alt_medicamento foreign key (medicamento_id) references medicamentos(id),
    constraint fk_med_alt_alternativa foreign key (alternativa_id) references medicamentos(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists estoques_medicamentos (
    id bigint unsigned not null auto_increment primary key,
    farmacia_id bigint unsigned not null,
    medicamento_id bigint unsigned not null,
    lote varchar(80) null,
    validade date null,
    quantidade int not null default 0,
    estoque_minimo int null,
    atualizado_em timestamp not null default current_timestamp on update current_timestamp,
    constraint fk_estoque_farmacia foreign key (farmacia_id) references farmacias(id),
    constraint fk_estoque_medicamento foreign key (medicamento_id) references medicamentos(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create index idx_estoque_medicamento on estoques_medicamentos (medicamento_id, farmacia_id, validade);

create table if not exists estoque_movimentacoes (
    id bigint unsigned not null auto_increment primary key,
    farmacia_id bigint unsigned not null,
    medicamento_id bigint unsigned not null,
    estoque_id bigint unsigned null,
    tipo varchar(40) not null,
    quantidade int not null,
    lote varchar(80) null,
    validade date null,
    motivo varchar(160) null,
    prescricao_id bigint unsigned null,
    dispensacao_id bigint unsigned null,
    usuario_id bigint unsigned null,
    criado_em timestamp not null default current_timestamp,
    constraint fk_mov_farmacia foreign key (farmacia_id) references farmacias(id),
    constraint fk_mov_medicamento foreign key (medicamento_id) references medicamentos(id),
    constraint fk_mov_estoque foreign key (estoque_id) references estoques_medicamentos(id),
    constraint fk_mov_prescricao foreign key (prescricao_id) references prescricoes(id),
    constraint fk_mov_usuario foreign key (usuario_id) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists dispensacoes (
    id bigint unsigned not null auto_increment primary key,
    prescricao_id bigint unsigned not null,
    paciente_id bigint unsigned not null,
    farmacia_id bigint unsigned not null,
    status varchar(40) not null default 'pendente',
    observacao text null,
    dispensado_por bigint unsigned null,
    dispensado_em datetime null,
    criado_em timestamp not null default current_timestamp,
    constraint fk_dispensacoes_prescricao foreign key (prescricao_id) references prescricoes(id),
    constraint fk_dispensacoes_paciente foreign key (paciente_id) references pacientes(id),
    constraint fk_dispensacoes_farmacia foreign key (farmacia_id) references farmacias(id),
    constraint fk_dispensacoes_usuario foreign key (dispensado_por) references usuarios(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists dispensacao_itens (
    id bigint unsigned not null auto_increment primary key,
    dispensacao_id bigint unsigned not null,
    prescricao_item_id bigint unsigned not null,
    medicamento_id bigint unsigned not null,
    estoque_id bigint unsigned null,
    quantidade_prescrita int null,
    quantidade_dispensada int not null default 0,
    status varchar(40) not null default 'pendente',
    motivo_nao_dispensado varchar(160) null,
    constraint fk_disp_item_dispensacao foreign key (dispensacao_id) references dispensacoes(id) on delete cascade,
    constraint fk_disp_item_prescricao foreign key (prescricao_item_id) references prescricao_itens(id),
    constraint fk_disp_item_medicamento foreign key (medicamento_id) references medicamentos(id),
    constraint fk_disp_item_estoque foreign key (estoque_id) references estoques_medicamentos(id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;
