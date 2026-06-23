<?php use App\Core\Csrf; ?>

<div class="page-head">
    <div>
        <span class="eyebrow">Atendimento APS</span>
        <h1><?= e($paciente['nome']) ?></h1>
        <p class="muted">Registre SOAP, sinais vitais e, se necessario, gere encaminhamento para regulacao.</p>
    </div>
    <a class="btn secondary" href="<?= e(url_path('/prontuario/pacientes/' . $paciente['id'])) ?>">Voltar ao resumo</a>
</div>

<section class="panel">
    <form method="post" action="<?= e(url_path('/prontuario/atendimentos')) ?>" class="form-grid">
        <?= Csrf::field() ?>
        <input type="hidden" name="paciente_id" value="<?= e($paciente['id']) ?>">

        <label>
            Tipo de atendimento
            <select name="tipo_atendimento">
                <option value="consulta_aps">Consulta APS</option>
                <option value="enfermagem">Atendimento de enfermagem</option>
                <option value="medico">Atendimento medico</option>
                <option value="saude_mental">Saude mental</option>
                <option value="odontologia">Odontologia</option>
                <option value="visita_domiciliar">Visita domiciliar</option>
            </select>
        </label>
        <label>
            Unidade solicitante
            <input name="unidade_solicitante_texto" value="<?= e($paciente['unidade_referencia_texto'] ?: '') ?>">
        </label>
        <label class="full">
            Queixa principal / motivo do atendimento
            <input name="queixa_principal" required>
        </label>
        <label>
            CIAP-2
            <input name="ciap_codigo" placeholder="Ex.: K86">
        </label>
        <label>
            CID
            <input name="cid_codigo" placeholder="Ex.: I10">
        </label>

        <div class="form-section full">
            <h2>Sinais vitais</h2>
        </div>
        <label>
            PA sistolica
            <input name="pressao_sistolica" inputmode="numeric">
        </label>
        <label>
            PA diastolica
            <input name="pressao_diastolica" inputmode="numeric">
        </label>
        <label>
            Frequencia cardiaca
            <input name="frequencia_cardiaca" inputmode="numeric">
        </label>
        <label>
            Frequencia respiratoria
            <input name="frequencia_respiratoria" inputmode="numeric">
        </label>
        <label>
            Temperatura
            <input name="temperatura" inputmode="decimal">
        </label>
        <label>
            Saturacao
            <input name="saturacao" inputmode="numeric">
        </label>
        <label>
            Glicemia
            <input name="glicemia" inputmode="numeric">
        </label>
        <label>
            Dor (0 a 10)
            <input name="dor_escala" inputmode="numeric" min="0" max="10">
        </label>

        <div class="form-section full">
            <h2>Antropometria</h2>
        </div>
        <label>
            Peso
            <input name="peso" inputmode="decimal">
        </label>
        <label>
            Altura em metros
            <input name="altura" inputmode="decimal" placeholder="Ex.: 1.72">
        </label>
        <label>
            Perimetro cefalico
            <input name="perimetro_cefalico" inputmode="decimal">
        </label>
        <label>
            Circunferencia abdominal
            <input name="circunferencia_abdominal" inputmode="decimal">
        </label>

        <div class="form-section full">
            <h2>SOAP</h2>
        </div>
        <label class="full">
            Subjetivo
            <textarea name="subjetivo" required></textarea>
        </label>
        <label class="full">
            Objetivo
            <textarea name="objetivo" required></textarea>
        </label>
        <label class="full">
            Avaliacao
            <textarea name="avaliacao" required></textarea>
        </label>
        <label class="full">
            Plano
            <textarea name="plano" required></textarea>
        </label>

        <div class="form-section full">
            <label class="checkbox-line">
                <input type="checkbox" name="gerar_regulacao" value="1" data-toggle-referral>
                Gerar encaminhamento para regulacao a partir deste atendimento
            </label>
        </div>

        <div class="referral-fields full" data-referral-fields hidden>
            <div class="form-grid">
                <label>
                    Especialidade
                    <input name="encaminhamento_especialidade" placeholder="Ex.: Cardiologia">
                </label>
                <label>
                    Procedimento/Exame
                    <input name="encaminhamento_procedimento" placeholder="Opcional">
                </label>
                <label>
                    Prioridade sugerida
                    <select name="encaminhamento_prioridade">
                        <option value="rotina">Rotina</option>
                        <option value="prioridade">Prioridade</option>
                        <option value="urgencia">Urgencia</option>
                        <option value="muito_urgente">Muito urgente</option>
                    </select>
                </label>
                <label class="full">
                    Justificativa do encaminhamento
                    <textarea name="encaminhamento_justificativa"></textarea>
                </label>
            </div>
        </div>

        <div class="full actions">
            <button type="submit">Salvar atendimento</button>
        </div>
    </form>
</section>
