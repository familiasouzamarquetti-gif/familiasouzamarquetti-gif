<div class="page-head">
    <div>
        <h1>Pacientes</h1>
        <p class="muted">Cadastro municipal com CPF, CNS, unidade de referencia, ESF e microarea.</p>
    </div>
    <a class="btn" href="<?= e(url_path('/pacientes/novo')) ?>">Novo paciente</a>
</div>

<section class="panel">
    <form method="get" action="<?= e(url_path('/pacientes')) ?>" class="actions">
        <input name="q" value="<?= e($q ?? '') ?>" placeholder="Buscar por nome, CPF ou CNS">
        <button type="submit">Buscar</button>
    </form>
</section>

<section class="panel" style="margin-top: 16px;">
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>Nome</th>
                <th>CPF</th>
                <th>CNS</th>
                <th>Nascimento</th>
                <th>Telefone</th>
                <th>Unidade/ESF</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($pacientes as $paciente): ?>
                <tr>
                    <td><?= e($paciente['nome']) ?></td>
                    <td><?= e($paciente['cpf']) ?></td>
                    <td><?= e($paciente['cns']) ?></td>
                    <td><?= e($paciente['data_nascimento']) ?></td>
                    <td><?= e($paciente['telefone_principal']) ?></td>
                    <td><?= e($paciente['unidade_referencia_texto']) ?> / <?= e($paciente['equipe_esf']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($pacientes)): ?>
                <tr><td colspan="6" class="muted">Nenhum paciente encontrado.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
