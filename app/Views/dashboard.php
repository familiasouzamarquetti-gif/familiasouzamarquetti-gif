<div class="page-head">
    <div>
        <h1>Painel da regulacao</h1>
        <p class="muted">Resumo operacional para acompanhamento diario.</p>
    </div>
    <div class="actions">
        <a class="btn" href="<?= e(url_path('/regulador')) ?>">Abrir regulacao</a>
        <a class="btn secondary" href="<?= e(url_path('/prontuario')) ?>">Prontuario</a>
        <a class="btn" href="<?= e(url_path('/solicitacoes/nova')) ?>">Nova solicitacao</a>
        <a class="btn secondary" href="<?= e(url_path('/pacientes/novo')) ?>">Novo paciente</a>
    </div>
</div>

<section class="grid grid-4">
    <div class="stat">
        <strong><?= e($stats['pacientes'] ?? 0) ?></strong>
        <span>Pacientes cadastrados</span>
    </div>
    <div class="stat">
        <strong><?= e($stats['solicitacoes'] ?? 0) ?></strong>
        <span>Solicitacoes</span>
    </div>
    <div class="stat">
        <strong><?= e($stats['pendentes'] ?? 0) ?></strong>
        <span>Em analise ou pendentes</span>
    </div>
    <div class="stat">
        <strong><?= e($stats['agendadas'] ?? 0) ?></strong>
        <span>Agendadas</span>
    </div>
</section>

<section class="panel" style="margin-top: 18px;">
    <h2>Proximas entregas do MVP</h2>
    <p class="muted">Proximas frentes: cadastro da rede, upload protegido de anexos, agenda de vagas, relatorios exportaveis e permissoes por perfil.</p>
</section>
