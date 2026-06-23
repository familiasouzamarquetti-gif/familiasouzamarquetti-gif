<div class="page-head">
    <div>
        <span class="eyebrow">Central municipal</span>
        <h1>Painel do regulador</h1>
        <p class="muted">Analise, devolva pendencias, reclassifique prioridades e acompanhe a fila municipal.</p>
    </div>
    <div class="actions">
        <a class="btn secondary" href="<?= e(url_path('/fila')) ?>">Ver fila unica</a>
        <a class="btn" href="<?= e(url_path('/solicitacoes/nova')) ?>">Nova solicitacao</a>
    </div>
</div>

<section class="grid grid-4 metrics-strip">
    <div class="stat metric-new">
        <span>Novas</span>
        <strong><?= e($stats['novas'] ?? 0) ?></strong>
    </div>
    <div class="stat metric-review">
        <span>Em analise</span>
        <strong><?= e($stats['analise'] ?? 0) ?></strong>
    </div>
    <div class="stat metric-pending">
        <span>Pendencias</span>
        <strong><?= e($stats['pendentes'] ?? 0) ?></strong>
    </div>
    <div class="stat metric-urgent">
        <span>Urgentes</span>
        <strong><?= e($stats['urgentes'] ?? 0) ?></strong>
    </div>
</section>

<section
    class="workspace"
    data-regulator-panel
    data-default-scope="trabalho"
    data-list-url="<?= e(url_path('/api/regulador/solicitacoes')) ?>"
    data-detail-url="<?= e(url_path('/api/regulador/solicitacoes')) ?>"
    data-upload-url="<?= e(url_path('/api/regulador/solicitacoes')) ?>"
    data-action-url="<?= e(url_path('/api/regulador/acao')) ?>"
>
    <aside class="filter-panel">
        <h2>Busca rapida</h2>
        <label>
            Paciente, protocolo, CPF, CNS ou procedimento
            <input data-filter="q" type="search" placeholder="Digite para pesquisar">
        </label>
        <label>
            Status
            <select data-filter="status">
                <option value="">Fila de trabalho</option>
                <option value="solicitado">Solicitado</option>
                <option value="em_analise">Em analise</option>
                <option value="pendente">Pendente</option>
            </select>
        </label>
        <label>
            Prioridade
            <select data-filter="prioridade_atual">
                <option value="">Todas</option>
                <option value="rotina">Rotina</option>
                <option value="prioridade">Prioridade</option>
                <option value="urgencia">Urgencia</option>
                <option value="muito_urgente">Muito urgente</option>
            </select>
        </label>
        <label>
            Tipo
            <select data-filter="tipo">
                <option value="">Todos</option>
                <option value="consulta">Consulta</option>
                <option value="exame">Exame</option>
                <option value="procedimento">Procedimento</option>
                <option value="cirurgia_eletiva">Cirurgia eletiva</option>
                <option value="transporte">Transporte</option>
                <option value="susfacil_apoio">Apoio SUSfacil-MG</option>
            </select>
        </label>
        <label>
            Unidade solicitante
            <input data-filter="unidade" placeholder="UBS, ESF ou setor">
        </label>
        <button class="btn secondary" type="button" data-clear-filters>Limpar filtros</button>
    </aside>

    <div class="work-panel">
        <div class="list-toolbar">
            <div>
                <h2>Solicitacoes para regulacao</h2>
                <p class="muted"><span data-result-count>0</span> registros encontrados</p>
            </div>
            <button class="btn secondary" type="button" data-refresh-list>Atualizar</button>
        </div>

        <div class="regulator-list" data-regulator-list>
            <div class="empty-state">Carregando solicitacoes...</div>
        </div>
    </div>
</section>

<div class="modal-backdrop" data-modal="detail" hidden>
    <section class="modal modal-wide" role="dialog" aria-modal="true" aria-labelledby="detail-title">
        <header class="modal-head">
            <div>
                <span class="eyebrow" data-detail-number></span>
                <h2 id="detail-title" data-detail-patient>Solicitacao</h2>
            </div>
            <button class="icon-button" type="button" data-close-modal aria-label="Fechar">x</button>
        </header>
        <div class="modal-body" data-detail-body></div>
        <footer class="modal-actions" data-detail-actions></footer>
    </section>
</div>

<div class="modal-backdrop" data-modal="action" hidden>
    <section class="modal" role="dialog" aria-modal="true" aria-labelledby="action-title">
        <header class="modal-head">
            <div>
                <span class="eyebrow" data-action-subtitle></span>
                <h2 id="action-title" data-action-title>Registrar acao</h2>
            </div>
            <button class="icon-button" type="button" data-close-modal aria-label="Fechar">x</button>
        </header>
        <form class="modal-body grid" data-action-form>
            <input type="hidden" name="id">
            <input type="hidden" name="acao">
            <label data-priority-field hidden>
                Nova prioridade
                <select name="prioridade">
                    <option value="">Manter atual</option>
                    <option value="rotina">Rotina</option>
                    <option value="prioridade">Prioridade</option>
                    <option value="urgencia">Urgencia</option>
                    <option value="muito_urgente">Muito urgente</option>
                </select>
            </label>
            <div class="schedule-fields" data-schedule-fields hidden>
                <div class="form-grid">
                    <label>
                        Data
                        <input type="date" name="agendamento_data">
                    </label>
                    <label>
                        Hora
                        <input type="time" name="agendamento_hora">
                    </label>
                    <label class="full">
                        Local/prestador
                        <input name="agendamento_local" placeholder="Ex.: Consorcio Intermunicipal / Clinica contratada">
                    </label>
                    <label>
                        Profissional
                        <input name="agendamento_profissional" placeholder="Opcional">
                    </label>
                    <label>
                        Canal de confirmacao
                        <select name="agendamento_canal">
                            <option value="">Nao informado</option>
                            <option value="telefone">Telefone</option>
                            <option value="whatsapp">WhatsApp</option>
                            <option value="sms">SMS</option>
                            <option value="presencial">Presencial</option>
                        </select>
                    </label>
                    <label class="full">
                        Contato/confirmacao
                        <input name="agendamento_contato" placeholder="Ex.: paciente avisado por telefone">
                    </label>
                    <label class="full">
                        Observacao do agendamento
                        <textarea name="agendamento_observacao"></textarea>
                    </label>
                </div>
            </div>
            <label>
                Justificativa
                <textarea name="justificativa" required placeholder="Registre o motivo da decisao regulatoria"></textarea>
            </label>
            <div class="modal-actions">
                <button class="btn secondary" type="button" data-close-modal>Cancelar</button>
                <button class="btn" type="submit">Confirmar</button>
            </div>
        </form>
    </section>
</div>

<div class="toast" data-toast hidden></div>
