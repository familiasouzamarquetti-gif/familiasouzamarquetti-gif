<div class="page-head">
    <div>
        <h1>Solicitacoes</h1>
        <p class="muted">Pedidos registrados pelas UBS/ESF para analise da regulacao.</p>
    </div>
    <a class="btn" href="<?= e(url_path('/solicitacoes/nova')) ?>">Nova solicitacao</a>
</div>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>Numero</th>
                <th>Paciente</th>
                <th>Tipo</th>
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
                    <td><?= e($solicitacao['paciente_nome']) ?></td>
                    <td><?= e($solicitacao['tipo']) ?></td>
                    <td><?= e($solicitacao['especialidade_nome'] ?: $solicitacao['procedimento_nome']) ?></td>
                    <td><span class="badge warn"><?= e($solicitacao['prioridade_atual']) ?></span></td>
                    <td><span class="badge"><?= e($solicitacao['status']) ?></span></td>
                    <td><?= e($solicitacao['criado_em']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($solicitacoes)): ?>
                <tr><td colspan="7" class="muted">Nenhuma solicitacao registrada.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
