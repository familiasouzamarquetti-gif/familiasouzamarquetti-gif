<div class="page-head">
    <div>
        <span class="eyebrow">Resumo clinico integrado</span>
        <h1><?= e($paciente['nome']) ?></h1>
        <p class="muted">CPF <?= e($paciente['cpf'] ?: '-') ?> - CNS <?= e($paciente['cns'] ?: '-') ?> - Nascimento <?= e($paciente['data_nascimento']) ?></p>
    </div>
    <div class="actions">
        <a class="btn" href="<?= e(url_path('/prontuario/pacientes/' . $paciente['id'] . '/atendimento-aps')) ?>">Novo atendimento APS</a>
        <a class="btn secondary" href="<?= e(url_path('/prontuario')) ?>">Buscar paciente</a>
    </div>
</div>

<section class="clinical-layout">
    <aside class="clinical-sidebar">
        <div class="panel">
            <h2>Cadastro</h2>
            <dl class="stacked-dl">
                <dt>Telefone</dt><dd><?= e($paciente['telefone_principal'] ?: '-') ?></dd>
                <dt>Unidade</dt><dd><?= e($paciente['unidade_referencia_texto'] ?: '-') ?></dd>
                <dt>ESF/Microarea</dt><dd><?= e(($paciente['equipe_esf'] ?: '-') . ' / ' . ($paciente['microarea'] ?: '-')) ?></dd>
                <dt>Mae</dt><dd><?= e($paciente['nome_mae'] ?: '-') ?></dd>
            </dl>
        </div>

        <div class="panel">
            <h2>Ultimos sinais</h2>
            <?php if ($ultimoSinal): ?>
                <dl class="stacked-dl">
                    <dt>PA</dt><dd><?= e(($ultimoSinal['pressao_sistolica'] ?: '-') . '/' . ($ultimoSinal['pressao_diastolica'] ?: '-')) ?></dd>
                    <dt>FC</dt><dd><?= e($ultimoSinal['frequencia_cardiaca'] ?: '-') ?></dd>
                    <dt>Temp.</dt><dd><?= e($ultimoSinal['temperatura'] ?: '-') ?></dd>
                    <dt>Sat.</dt><dd><?= e($ultimoSinal['saturacao'] ?: '-') ?></dd>
                    <dt>Data</dt><dd><?= e($ultimoSinal['registrado_em']) ?></dd>
                </dl>
            <?php else: ?>
                <p class="muted">Sem sinais vitais registrados.</p>
            <?php endif; ?>
        </div>

        <div class="panel">
            <h2>Antropometria</h2>
            <?php if ($ultimaAntropometria): ?>
                <dl class="stacked-dl">
                    <dt>Peso</dt><dd><?= e($ultimaAntropometria['peso'] ?: '-') ?></dd>
                    <dt>Altura</dt><dd><?= e($ultimaAntropometria['altura'] ?: '-') ?></dd>
                    <dt>IMC</dt><dd><?= e($ultimaAntropometria['imc'] ?: '-') ?></dd>
                </dl>
            <?php else: ?>
                <p class="muted">Sem antropometria registrada.</p>
            <?php endif; ?>
        </div>
    </aside>

    <div class="clinical-main">
        <section class="panel">
            <h2>Alertas clinicos</h2>
            <div class="clinical-tags">
                <?php foreach ($alergias as $alergia): ?>
                    <span class="tag danger">Alergia: <?= e($alergia['agente']) ?></span>
                <?php endforeach; ?>
                <?php foreach ($condicoes as $condicao): ?>
                    <span class="tag"><?= e($condicao['tipo']) ?>: <?= e($condicao['descricao']) ?></span>
                <?php endforeach; ?>
                <?php if (empty($alergias) && empty($condicoes)): ?>
                    <span class="muted">Nenhuma alergia ou condicao cronica ativa registrada neste modulo.</span>
                <?php endif; ?>
            </div>
        </section>

        <section class="panel">
            <h2>Historico de atendimentos</h2>
            <div class="timeline">
                <?php foreach ($atendimentos as $atendimento): ?>
                    <article class="timeline-item">
                        <span class="eyebrow"><?= e($atendimento['origem']) ?> - <?= e($atendimento['data_inicio']) ?></span>
                        <h3><?= e($atendimento['queixa_principal'] ?: 'Atendimento sem queixa registrada') ?></h3>
                        <p><strong>Avaliacao:</strong> <?= e($atendimento['avaliacao'] ?: '-') ?></p>
                        <p><strong>Plano:</strong> <?= e($atendimento['plano'] ?: '-') ?></p>
                    </article>
                <?php endforeach; ?>
                <?php if (empty($atendimentos)): ?>
                    <div class="empty-state">Nenhum atendimento registrado no prontuario municipal.</div>
                <?php endif; ?>
            </div>
        </section>

        <section class="panel">
            <h2>Historico regulatorio</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Numero</th>
                        <th>Especialidade/Procedimento</th>
                        <th>Prioridade</th>
                        <th>Status</th>
                        <th>Data</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($solicitacoes as $solicitacao): ?>
                        <tr>
                            <td><?= e($solicitacao['numero']) ?></td>
                            <td><?= e($solicitacao['especialidade_nome'] ?: $solicitacao['procedimento_nome']) ?></td>
                            <td><span class="badge warn"><?= e($solicitacao['prioridade_atual']) ?></span></td>
                            <td><span class="badge"><?= e($solicitacao['status']) ?></span></td>
                            <td><?= e($solicitacao['criado_em']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($solicitacoes)): ?>
                        <tr><td colspan="5" class="muted">Nenhuma solicitacao regulatoria para este paciente.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</section>
