<div class="page-head">
    <div>
        <span class="eyebrow">Regulacao municipal</span>
        <h1>Consulta de processos regulados</h1>
        <p class="muted">Historico de solicitacoes ja autorizadas, agendadas ou encerradas. Esta tela e somente leitura.</p>
    </div>
    <div class="actions">
        <a class="btn secondary" href="<?= e(url_path('/regulador')) ?>">Voltar ao regulador</a>
    </div>
</div>

<section class="grid grid-4 metrics-strip">
    <div class="stat metric-new">
        <span>Autorizadas</span>
        <strong><?= e($stats['autorizadas'] ?? 0) ?></strong>
    </div>
    <div class="stat metric-review">
        <span>Agendadas</span>
        <strong><?= e($stats['agendadas'] ?? 0) ?></strong>
    </div>
    <div class="stat metric-pending">
        <span>Encerradas</span>
        <strong><?= e($stats['encerradas'] ?? 0) ?></strong>
    </div>
    <div class="stat metric-urgent">
        <span>Total</span>
        <strong><?= e($stats['total'] ?? 0) ?></strong>
    </div>
</section>

<section
    class="workspace"
    data-regulator-panel
    data-default-scope="processados"
    data-readonly-mode="1"
    data-list-url="<?= e(url_path('/api/regulador/solicitacoes')) ?>"
    data-detail-url="<?= e(url_path('/api/regulador/solicitacoes')) ?>"
    data-upload-url="<?= e(url_path('/api/regulador/solicitacoes')) ?>"
>
    <aside class="filter-panel">
        <h2>Busca</h2>
        <label>
            Paciente, protocolo, CPF, CNS ou procedimento
            <input data-filter="q" type="search" placeholder="Digite para pesquisar">
        </label>
        <label>
            Status
            <select data-filter="status">
                <option value="">Processados</option>
                <option value="autorizado">Autorizado</option>
                <option value="agendado">Agendado</option>
                <option value="atendido">Atendido</option>
                <option value="faltou">Faltou</option>
                <option value="cancelado">Cancelado</option>
                <option value="negado">Negado</option>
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
        <label>
            Data inicial
            <input data-filter="data_inicio" type="date">
        </label>
        <label>
            Data final
            <input data-filter="data_fim" type="date">
        </label>
        <button class="btn secondary" type="button" data-clear-filters>Limpar filtros</button>
    </aside>

    <div class="work-panel">
        <div class="list-toolbar">
            <div>
                <h2>Processos regulados</h2>
                <p class="muted"><span data-result-count>0</span> registros encontrados</p>
            </div>
            <button class="btn secondary" type="button" data-refresh-list>Atualizar</button>
        </div>

        <div class="regulator-list" data-regulator-list>
            <div class="empty-state">Carregando processos...</div>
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

<div class="toast" data-toast hidden></div>
