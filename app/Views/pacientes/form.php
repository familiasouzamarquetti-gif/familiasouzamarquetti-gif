<?php use App\Core\Csrf; ?>

<div class="page-head">
    <div>
        <h1>Novo paciente</h1>
        <p class="muted">O CPF e o CNS sao usados para reduzir duplicidades.</p>
    </div>
    <a class="btn secondary" href="<?= e(url_path('/pacientes')) ?>">Voltar</a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert error"><?= e($error) ?></div>
<?php endif; ?>

<section class="panel">
    <form method="post" action="<?= e(url_path('/pacientes')) ?>" class="form-grid">
        <?= Csrf::field() ?>
        <label class="full">
            Nome completo
            <input name="nome" value="<?= e($paciente['nome'] ?? '') ?>" required>
        </label>
        <label>
            CPF
            <input name="cpf" value="<?= e($paciente['cpf'] ?? '') ?>" inputmode="numeric">
        </label>
        <label>
            CNS
            <input name="cns" value="<?= e($paciente['cns'] ?? '') ?>" inputmode="numeric">
        </label>
        <label>
            Data de nascimento
            <input type="date" name="data_nascimento" value="<?= e($paciente['data_nascimento'] ?? '') ?>" required>
        </label>
        <label>
            Sexo
            <select name="sexo">
                <option value="">Selecione</option>
                <option value="F">Feminino</option>
                <option value="M">Masculino</option>
                <option value="I">Ignorado</option>
            </select>
        </label>
        <label class="full">
            Nome da mae
            <input name="nome_mae" value="<?= e($paciente['nome_mae'] ?? '') ?>">
        </label>
        <label>
            Telefone principal
            <input name="telefone_principal" value="<?= e($paciente['telefone_principal'] ?? '') ?>">
        </label>
        <label>
            Municipio
            <input name="municipio" value="<?= e($paciente['municipio'] ?? '') ?>">
        </label>
        <label>
            UF
            <input name="uf" value="<?= e($paciente['uf'] ?? 'MG') ?>" maxlength="2">
        </label>
        <label>
            Bairro
            <input name="bairro" value="<?= e($paciente['bairro'] ?? '') ?>">
        </label>
        <label class="full">
            Endereco
            <input name="endereco_logradouro" value="<?= e($paciente['endereco_logradouro'] ?? '') ?>">
        </label>
        <label>
            Unidade de referencia
            <input name="unidade_referencia_texto" value="<?= e($paciente['unidade_referencia_texto'] ?? '') ?>">
        </label>
        <label>
            ESF
            <input name="equipe_esf" value="<?= e($paciente['equipe_esf'] ?? '') ?>">
        </label>
        <label>
            Microarea
            <input name="microarea" value="<?= e($paciente['microarea'] ?? '') ?>">
        </label>
        <div class="full actions">
            <button type="submit">Salvar paciente</button>
        </div>
    </form>
</section>
