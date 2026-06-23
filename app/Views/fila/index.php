<div class="page-head">
    <div>
        <h1>Fila unica municipal</h1>
        <p class="muted">Ordenacao inicial por prioridade e data de solicitacao.</p>
    </div>
    <a class="btn secondary" href="<?= e(url_path('/solicitacoes')) ?>">Solicitacoes</a>
</div>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>Posicao</th>
                <th>Paciente</th>
                <th>Especialidade/Procedimento</th>
                <th>Prioridade</th>
                <th>Status</th>
                <th>Entrada</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($itens as $item): ?>
                <tr>
                    <td><strong><?= e($item['posicao']) ?></strong></td>
                    <td><?= e($item['paciente_nome']) ?></td>
                    <td><?= e($item['especialidade_nome'] ?: $item['procedimento_nome']) ?></td>
                    <td><span class="badge warn"><?= e($item['prioridade_atual']) ?></span></td>
                    <td><span class="badge"><?= e($item['status']) ?></span></td>
                    <td><?= e($item['criado_em']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($itens)): ?>
                <tr><td colspan="6" class="muted">Nao ha itens ativos na fila.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
