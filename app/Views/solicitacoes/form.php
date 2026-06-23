<?php use App\Core\Csrf; ?>

<div class="page-head">
    <div>
        <h1>Nova solicitacao</h1>
        <p class="muted">Registre o pedido para entrada no fluxo da central municipal.</p>
    </div>
    <a class="btn secondary" href="<?= e(url_path('/solicitacoes')) ?>">Voltar</a>
</div>

<section class="panel">
    <form method="post" action="<?= e(url_path('/solicitacoes')) ?>" class="form-grid">
        <?= Csrf::field() ?>
        <label class="full">
            Paciente
            <select name="paciente_id" required>
                <option value="">Selecione</option>
                <?php foreach ($pacientes as $paciente): ?>
                    <option value="<?= e($paciente['id']) ?>"><?= e($paciente['nome']) ?> - CPF <?= e($paciente['cpf']) ?> CNS <?= e($paciente['cns']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Tipo
            <select name="tipo" required>
                <option value="consulta">Consulta especializada</option>
                <option value="exame">Exame</option>
                <option value="procedimento">Procedimento</option>
                <option value="cirurgia_eletiva">Cirurgia eletiva</option>
                <option value="transporte">Transporte sanitario</option>
                <option value="susfacil_apoio">Apoio SUSfacil-MG</option>
            </select>
        </label>
        <label>
            Prioridade
            <select name="prioridade_atual" required>
                <option value="rotina">Rotina</option>
                <option value="prioridade">Prioridade</option>
                <option value="urgencia">Urgencia</option>
                <option value="muito_urgente">Muito urgente</option>
            </select>
        </label>
        <label>
            Especialidade
            <input name="especialidade_nome" placeholder="Ex.: Cardiologia">
        </label>
        <label>
            Procedimento/Exame
            <input name="procedimento_nome" placeholder="Ex.: Ultrassonografia">
        </label>
        <label>
            CID
            <input name="cid" placeholder="Opcional">
        </label>
        <label>
            Unidade solicitante
            <input name="unidade_solicitante_texto" required>
        </label>
        <label>
            Profissional solicitante
            <input name="profissional_solicitante_texto" required>
        </label>
        <label class="full">
            Resumo clinico e justificativa
            <textarea name="resumo_clinico" required></textarea>
        </label>
        <div class="full actions">
            <button type="submit">Enviar para regulacao</button>
        </div>
    </form>
</section>
