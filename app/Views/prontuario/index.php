<div class="page-head">
    <div>
        <span class="eyebrow">Prontuario municipal</span>
        <h1>Busca do cidadao</h1>
        <p class="muted">Localize o paciente para abrir o resumo clinico, registrar atendimento APS ou acompanhar regulacao.</p>
    </div>
    <div class="actions">
        <a class="btn secondary" href="<?= e(url_path('/pacientes/novo')) ?>">Novo paciente</a>
    </div>
</div>

<section class="workspace workspace-wide" data-patient-search data-search-url="<?= e(url_path('/api/prontuario/pacientes')) ?>">
    <aside class="filter-panel">
        <h2>Pesquisa rapida</h2>
        <label>
            Nome, CPF, CNS ou nome da mae
            <input type="search" data-patient-query placeholder="Digite pelo menos 2 caracteres" autofocus>
        </label>
        <p class="muted">Use o cadastro unico antes de abrir qualquer atendimento para evitar duplicidade.</p>
    </aside>

    <div class="work-panel">
        <div class="list-toolbar">
            <div>
                <h2>Resultados</h2>
                <p class="muted"><span data-patient-count>0</span> pacientes encontrados</p>
            </div>
        </div>
        <div class="regulator-list" data-patient-results>
            <div class="empty-state">Pesquise um paciente para iniciar.</div>
        </div>
    </div>
</section>
