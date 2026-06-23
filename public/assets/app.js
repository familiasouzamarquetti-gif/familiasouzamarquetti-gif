(function () {
  const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

  function escapeHtml(value) {
    return String(value ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function label(value) {
    const labels = {
      solicitado: 'Solicitado',
      em_analise: 'Em analise',
      pendente: 'Pendente',
      autorizado: 'Autorizado',
      agendado: 'Agendado',
      atendido: 'Atendido',
      faltou: 'Faltou',
      cancelado: 'Cancelado',
      negado: 'Negado',
      rotina: 'Rotina',
      prioridade: 'Prioridade',
      urgencia: 'Urgencia',
      muito_urgente: 'Muito urgente',
      consulta: 'Consulta',
      exame: 'Exame',
      procedimento: 'Procedimento',
      cirurgia_eletiva: 'Cirurgia eletiva',
      transporte: 'Transporte',
      susfacil_apoio: 'Apoio SUSfacil-MG',
      pedido_externo: 'Pedido externo',
      resultado_externo: 'Resultado externo',
      laudo_externo: 'Laudo externo',
      documento_externo: 'Documento externo',
      imagem_externa: 'Imagem externa'
    };

    return labels[value] || value || '-';
  }

  function badgeClass(value) {
    if (['muito_urgente', 'urgencia', 'negado', 'cancelado', 'faltou'].includes(value)) return 'danger';
    if (['prioridade', 'pendente', 'em_analise'].includes(value)) return 'warn';
    if (['autorizado', 'agendado', 'atendido'].includes(value)) return 'ok';
    return '';
  }

  function showToast(message, type = 'ok') {
    const toast = document.querySelector('[data-toast]');
    if (!toast) return;

    toast.textContent = message;
    toast.dataset.type = type;
    toast.hidden = false;
    window.clearTimeout(showToast.timer);
    showToast.timer = window.setTimeout(() => {
      toast.hidden = true;
    }, 4200);
  }

  function openModal(name) {
    const modal = document.querySelector(`[data-modal="${name}"]`);
    if (modal) modal.hidden = false;
  }

  function closeModals() {
    document.querySelectorAll('[data-modal]').forEach((modal) => {
      modal.hidden = true;
    });
  }

  document.addEventListener('click', (event) => {
    if (event.target.matches('[data-close-modal]') || event.target.classList.contains('modal-backdrop')) {
      closeModals();
    }
  });

  function initRegulatorPanel(panel) {
    const list = panel.querySelector('[data-regulator-list]');
    const count = panel.querySelector('[data-result-count]');
    const listUrl = panel.dataset.listUrl;
    const detailUrl = panel.dataset.detailUrl;
    const uploadUrl = panel.dataset.uploadUrl;
    const actionUrl = panel.dataset.actionUrl;
    const defaultScope = panel.dataset.defaultScope || '';
    const forceReadonly = panel.dataset.readonlyMode === '1';
    let currentItem = null;

    function filters() {
      const params = new URLSearchParams();
      if (defaultScope) {
        params.set('scope', defaultScope);
      }
      panel.querySelectorAll('[data-filter]').forEach((field) => {
        if (field.value.trim() !== '') {
          params.set(field.dataset.filter, field.value.trim());
        }
      });
      return params;
    }

    function renderList(items) {
      count.textContent = items.length;

      if (!items.length) {
        list.innerHTML = '<div class="empty-state">Nenhuma solicitacao encontrada para os filtros atuais.</div>';
        return;
      }

      list.innerHTML = items.map((item) => `
        <article class="request-row" data-open-detail="${escapeHtml(item.id)}">
          <div class="request-main">
            <span class="request-number">${escapeHtml(item.numero)}</span>
            <strong>${escapeHtml(item.paciente_nome)}</strong>
            <span class="muted">${escapeHtml(item.especialidade_nome || item.procedimento_nome || '-')}</span>
          </div>
          <div class="request-meta">
            <span class="badge ${badgeClass(item.prioridade_atual)}">${label(item.prioridade_atual)}</span>
            <span class="badge ${badgeClass(item.status)}">${label(item.status)}</span>
            <span class="wait-time">${escapeHtml(item.dias_espera ?? 0)} dias</span>
          </div>
        </article>
      `).join('');
    }

    async function loadList() {
      list.innerHTML = '<div class="empty-state">Carregando solicitacoes...</div>';
      try {
        const response = await fetch(`${listUrl}?${filters().toString()}`, {
          headers: { Accept: 'application/json' }
        });
        const data = await response.json();
        if (!data.ok) throw new Error(data.message || 'Falha ao carregar solicitacoes.');
        renderList(data.items);
      } catch (error) {
        list.innerHTML = '<div class="empty-state">Nao foi possivel carregar a lista.</div>';
        showToast(error.message, 'error');
      }
    }

    async function openDetail(id) {
      try {
        const response = await fetch(`${detailUrl}/${id}`, {
          headers: { Accept: 'application/json' }
        });
        const data = await response.json();
        if (!data.ok) throw new Error(data.message || 'Falha ao abrir solicitacao.');
        currentItem = data.item;
        renderDetail(data.item, data.history, data.agendamento, data.anexos || [], forceReadonly || data.readonly);
        openModal('detail');
      } catch (error) {
        showToast(error.message, 'error');
      }
    }

    function renderDetail(item, history, agendamento, anexos, readonly) {
      document.querySelector('[data-detail-number]').textContent = item.numero;
      document.querySelector('[data-detail-patient]').textContent = item.paciente_nome;
      document.querySelector('[data-detail-body]').innerHTML = `
        <div class="detail-grid">
          <div>
            <h3>Paciente</h3>
            <dl>
              <dt>CPF</dt><dd>${escapeHtml(item.cpf || '-')}</dd>
              <dt>CNS</dt><dd>${escapeHtml(item.cns || '-')}</dd>
              <dt>Nascimento</dt><dd>${escapeHtml(item.data_nascimento || '-')}</dd>
              <dt>Telefone</dt><dd>${escapeHtml(item.telefone_principal || '-')}</dd>
              <dt>Unidade/ESF</dt><dd>${escapeHtml(item.unidade_referencia_texto || '-')} / ${escapeHtml(item.equipe_esf || '-')}</dd>
            </dl>
          </div>
          <div>
            <h3>Solicitacao</h3>
            <dl>
              <dt>Tipo</dt><dd>${label(item.tipo)}</dd>
              <dt>Especialidade</dt><dd>${escapeHtml(item.especialidade_nome || '-')}</dd>
              <dt>Procedimento</dt><dd>${escapeHtml(item.procedimento_nome || '-')}</dd>
              <dt>CID</dt><dd>${escapeHtml(item.cid || '-')}</dd>
              <dt>Espera</dt><dd>${escapeHtml(item.dias_espera ?? 0)} dias</dd>
            </dl>
          </div>
        </div>
        <div class="clinical-box">
          <h3>Resumo clinico</h3>
          <p>${escapeHtml(item.resumo_clinico)}</p>
        </div>
        <div class="clinical-box">
          <h3>Agendamento</h3>
          ${agendamento ? `
            <dl>
              <dt>Data/hora</dt><dd>${escapeHtml(agendamento.data_hora_agendada || '-')}</dd>
              <dt>Status</dt><dd>${escapeHtml(agendamento.status || '-')}</dd>
              <dt>Canal</dt><dd>${escapeHtml(agendamento.canal_confirmacao || '-')}</dd>
              <dt>Observacao</dt><dd>${escapeHtml(agendamento.observacao || '-')}</dd>
            </dl>
          ` : '<p class="muted">Ainda nao ha agendamento registrado pela central.</p>'}
        </div>
        <div class="clinical-box">
          <h3>Anexos externos</h3>
          <p class="muted">Use apenas para documentos recebidos de fora do sistema, como laudos externos, resultados externos ou pedidos externos.</p>
          ${anexos.length ? `
            <div class="attachment-list">
              ${anexos.map((anexo) => `
                <a class="attachment-item" href="${escapeHtml(anexo.download_url)}">
                  <strong>${escapeHtml(anexo.nome_arquivo)}</strong>
                  <span>${escapeHtml(label(anexo.tipo))} - ${escapeHtml(anexo.criado_em || '')}</span>
                </a>
              `).join('')}
            </div>
          ` : '<p class="muted">Nenhum anexo externo registrado.</p>'}
          <form class="attachment-form" data-upload-external enctype="multipart/form-data">
            <input type="hidden" name="solicitacao_id" value="${escapeHtml(item.id)}">
            <label>
              Tipo de documento externo
              <select name="tipo" required>
                <option value="pedido_externo">Pedido externo</option>
                <option value="resultado_externo">Resultado de exame externo</option>
                <option value="laudo_externo">Laudo externo</option>
                <option value="documento_externo">Documento externo</option>
                <option value="imagem_externa">Imagem externa</option>
              </select>
            </label>
            <label>
              Arquivo PDF, JPG ou PNG
              <input type="file" name="arquivo" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" required>
            </label>
            <button class="btn secondary" type="submit">Anexar externo</button>
          </form>
        </div>
        <div class="history-box">
          <h3>Historico</h3>
          ${history.length ? history.map((row) => `
            <div class="history-item">
              <strong>${escapeHtml(row.usuario_nome || 'Sistema')}</strong>
              <span>${escapeHtml(row.criado_em)}</span>
              <p>${escapeHtml(row.observacao || '-')}</p>
            </div>
          `).join('') : '<p class="muted">Sem historico registrado.</p>'}
        </div>
      `;

      document.querySelector('[data-detail-actions]').innerHTML = readonly ? `
        <div class="readonly-note">Solicitacao processada pela regulacao. Disponivel apenas para consulta.</div>
        <button class="btn secondary" type="button" data-close-modal>Fechar</button>
      ` : `
        <button class="btn secondary" type="button" data-action="analisar">Em analise</button>
        <button class="btn" type="button" data-action="autorizar">Autorizar</button>
        <button class="btn secondary" type="button" data-action="devolver">Devolver pendencia</button>
        <button class="btn secondary" type="button" data-action="reclassificar">Reclassificar</button>
        <button class="btn secondary" type="button" data-action="agendar">Agendar</button>
        <button class="btn danger" type="button" data-action="negar">Negar</button>
      `;
    }

    function openAction(action) {
      const titles = {
        analisar: 'Colocar em analise',
        autorizar: 'Autorizar solicitacao',
        devolver: 'Devolver com pendencia',
        negar: 'Negar solicitacao',
        reclassificar: 'Reclassificar prioridade',
        agendar: 'Marcar como agendada',
        atendido: 'Registrar atendimento',
        faltou: 'Registrar falta',
        cancelar: 'Cancelar solicitacao'
      };
      const form = document.querySelector('[data-action-form]');
      form.reset();
      form.elements.id.value = currentItem.id;
      form.elements.acao.value = action;
      document.querySelector('[data-action-title]').textContent = titles[action] || 'Registrar acao';
      document.querySelector('[data-action-subtitle]').textContent = currentItem.numero;
      const priorityField = document.querySelector('[data-priority-field]');
      const scheduleFields = document.querySelector('[data-schedule-fields]');
      priorityField.hidden = action !== 'reclassificar';
      scheduleFields.hidden = action !== 'agendar';
      if (action === 'reclassificar') {
        form.elements.prioridade.value = currentItem.prioridade_atual;
      }
      openModal('action');
    }

    async function submitAction(form) {
      const payload = {
        id: form.elements.id.value,
        acao: form.elements.acao.value,
        prioridade: form.elements.prioridade.value,
        justificativa: form.elements.justificativa.value,
        agendamento: {
          data: form.elements.agendamento_data.value,
          hora: form.elements.agendamento_hora.value,
          local: form.elements.agendamento_local.value,
          profissional: form.elements.agendamento_profissional.value,
          canal: form.elements.agendamento_canal.value,
          contato: form.elements.agendamento_contato.value,
          observacao: form.elements.agendamento_observacao.value
        }
      };

      try {
        const response = await fetch(actionUrl, {
          method: 'POST',
          headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrf
          },
          body: JSON.stringify(payload)
        });
        const data = await response.json();
        if (!data.ok) throw new Error(data.message || 'Nao foi possivel registrar a acao.');
        closeModals();
        showToast(data.message || 'Acao registrada.');
        await loadList();
      } catch (error) {
        showToast(error.message, 'error');
      }
    }

    async function uploadExternalAttachment(form) {
      if (!currentItem || !uploadUrl) return;

      const formData = new FormData(form);
      try {
        const response = await fetch(`${uploadUrl}/${currentItem.id}/anexos`, {
          method: 'POST',
          headers: {
            Accept: 'application/json',
            'X-CSRF-Token': csrf
          },
          body: formData
        });
        const data = await response.json();
        if (!data.ok) throw new Error(data.message || 'Nao foi possivel anexar o documento externo.');
        showToast(data.message || 'Anexo externo registrado.');
        await openDetail(currentItem.id);
      } catch (error) {
        showToast(error.message, 'error');
      }
    }

    let timer = null;
    panel.querySelectorAll('[data-filter]').forEach((field) => {
      field.addEventListener('input', () => {
        window.clearTimeout(timer);
        timer = window.setTimeout(loadList, 350);
      });
      field.addEventListener('change', loadList);
    });

    panel.querySelector('[data-clear-filters]').addEventListener('click', () => {
      panel.querySelectorAll('[data-filter]').forEach((field) => {
        field.value = '';
      });
      loadList();
    });

    panel.querySelector('[data-refresh-list]').addEventListener('click', loadList);

    list.addEventListener('click', (event) => {
      const row = event.target.closest('[data-open-detail]');
      if (row) openDetail(row.dataset.openDetail);
    });

    const detailActions = document.querySelector('[data-detail-actions]');
    if (detailActions) {
      detailActions.addEventListener('click', (event) => {
        const button = event.target.closest('[data-action]');
        if (button && currentItem) openAction(button.dataset.action);
      });
    }

    const actionForm = document.querySelector('[data-action-form]');
    if (actionForm) {
      actionForm.addEventListener('submit', (event) => {
        event.preventDefault();
        submitAction(event.currentTarget);
      });
    }

    document.addEventListener('submit', (event) => {
      const form = event.target.closest('[data-upload-external]');
      if (!form) return;
      event.preventDefault();
      uploadExternalAttachment(form);
    });

    loadList();
  }

  function initPatientSearch(panel) {
    const input = panel.querySelector('[data-patient-query]');
    const results = panel.querySelector('[data-patient-results]');
    const count = panel.querySelector('[data-patient-count]');
    const searchUrl = panel.dataset.searchUrl;
    let timer = null;

    function render(items) {
      count.textContent = items.length;

      if (!items.length) {
        results.innerHTML = '<div class="empty-state">Nenhum paciente encontrado.</div>';
        return;
      }

      results.innerHTML = items.map((item) => `
        <a class="request-row" href="${searchUrl.replace('/api/prontuario/pacientes', '/prontuario/pacientes')}/${escapeHtml(item.id)}">
          <div class="request-main">
            <span class="request-number">CPF ${escapeHtml(item.cpf || '-')} - CNS ${escapeHtml(item.cns || '-')}</span>
            <strong>${escapeHtml(item.nome)}</strong>
            <span class="muted">${escapeHtml(item.unidade_referencia_texto || '-')} / ${escapeHtml(item.equipe_esf || '-')}</span>
          </div>
          <div class="request-meta">
            <span class="wait-time">${escapeHtml(item.data_nascimento || '-')}</span>
          </div>
        </a>
      `).join('');
    }

    async function search() {
      const q = input.value.trim();
      if (q.length < 2) {
        count.textContent = '0';
        results.innerHTML = '<div class="empty-state">Pesquise um paciente para iniciar.</div>';
        return;
      }

      results.innerHTML = '<div class="empty-state">Buscando pacientes...</div>';
      try {
        const response = await fetch(`${searchUrl}?q=${encodeURIComponent(q)}`, {
          headers: { Accept: 'application/json' }
        });
        const data = await response.json();
        if (!data.ok) throw new Error(data.message || 'Falha ao pesquisar pacientes.');
        render(data.items);
      } catch (error) {
        results.innerHTML = '<div class="empty-state">Nao foi possivel pesquisar pacientes.</div>';
        showToast(error.message, 'error');
      }
    }

    input.addEventListener('input', () => {
      window.clearTimeout(timer);
      timer = window.setTimeout(search, 300);
    });
  }

  function initReferralToggle() {
    document.querySelectorAll('[data-toggle-referral]').forEach((checkbox) => {
      const fields = document.querySelector('[data-referral-fields]');
      if (!fields) return;
      const sync = () => {
        fields.hidden = !checkbox.checked;
      };
      checkbox.addEventListener('change', sync);
      sync();
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-regulator-panel]').forEach(initRegulatorPanel);
    document.querySelectorAll('[data-patient-search]').forEach(initPatientSearch);
    initReferralToggle();
  });
})();
