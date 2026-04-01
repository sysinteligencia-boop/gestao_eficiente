(() => {
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  const app_base_path = (document.querySelector('meta[name="app-base-path"]')?.getAttribute('content') || '').replace(/\/$/, '');

  const apiGet = async (path) => {
    const res = await fetch(path, {
      headers: { Accept: 'application/json' },
      credentials: 'same-origin',
    });
    return res.json();
  };

  const apiPost = async (path, body) => {
    const res = await fetch(path, {
      method: 'POST',
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
        'X-CSRF-Token': csrfToken,
      },
      body: new URLSearchParams(body).toString(),
      credentials: 'same-origin',
    });
    return res.json();
  };

  const debounce = (fn, ms) => {
    let t = null;
    return (...args) => {
      window.clearTimeout(t);
      t = window.setTimeout(() => fn(...args), ms);
    };
  };

  const fillSelect = (select, items, labelKey = 'name') => {
    const current = select.value;
    select.innerHTML = '<option value="">Selecione</option>';
    for (const it of items) {
      const opt = document.createElement('option');
      opt.value = String(it.id);
      opt.textContent = String(it[labelKey] ?? it.name ?? it.id);
      select.appendChild(opt);
    }
    if (current) select.value = current;
  };

  const initCreateDemand = () => {
    const form = document.querySelector('[data-helpdesk="create-demand"]');
    if (!form) return;

    const secretaria = document.querySelector('[data-helpdesk="secretaria"]');
    const setor = document.querySelector('[data-helpdesk="setor"]');
    const unidade = document.querySelector('[data-helpdesk="unidade"]');
    const categoria = document.querySelector('[data-helpdesk="categoria"]');
    const subcategoria = document.querySelector('[data-helpdesk="subcategoria"]');
    const description = document.querySelector('[data-helpdesk="description"]');

    if (secretaria && setor) {
      secretaria.addEventListener('change', async () => {
        setor.innerHTML = '<option value="">Carregando...</option>';
        unidade.innerHTML = '<option value="">Selecione</option>';
        const data = await apiGet(`${app_base_path}/api/v1/secretarias/${encodeURIComponent(secretaria.value)}/setores`);
        fillSelect(setor, data.items || []);
      });
    }

    if (setor && unidade) {
      setor.addEventListener('change', async () => {
        unidade.innerHTML = '<option value="">Carregando...</option>';
        const data = await apiGet(`${app_base_path}/api/v1/setores/${encodeURIComponent(setor.value)}/unidades`);
        fillSelect(unidade, data.items || []);
      });
    }

    if (categoria && subcategoria) {
      categoria.addEventListener('change', async () => {
        subcategoria.innerHTML = '<option value="">Carregando...</option>';
        const data = await apiGet(`${app_base_path}/api/v1/categorias/${encodeURIComponent(categoria.value)}/subcategorias`);
        fillSelect(subcategoria, data.items || []);
      });
    }

    if (description && categoria) {
      const doSuggest = debounce(async () => {
        const text = description.value.trim();
        if (text.length < 20) return;
        const data = await apiPost(`${app_base_path}/api/v1/categorias/sugerir`, { text });
        if (!data?.suggestion) return;
        const sug = data.suggestion;
        if (sug.categoria_id && categoria.value !== String(sug.categoria_id)) {
          categoria.value = String(sug.categoria_id);
          categoria.dispatchEvent(new Event('change'));
        }
        if (sug.subcategoria_id) {
          window.setTimeout(() => {
            subcategoria.value = String(sug.subcategoria_id);
          }, 500);
        }
      }, 500);
      description.addEventListener('input', doSuggest);
    }
  };

  const initRoutingPanel = () => {
    const panel = document.querySelector('[data-helpdesk="routing"]');
    if (!panel) return;

    const sec = panel.querySelector('[data-helpdesk="route-secretaria"]');
    const tec = document.querySelector('[data-helpdesk="route-tecnico"]');

    const loadTecnicos = async () => {
      if (!sec || !tec) return;
      tec.innerHTML = '<option value="">Carregando...</option>';
      if (!sec.value) {
        tec.innerHTML = '<option value="">—</option>';
        return;
      }
      const data = await apiGet(`/api/v1/secretarias/${encodeURIComponent(sec.value)}/tecnicos`);
      const items = data.items || [];
      if (!items.length) {
        tec.innerHTML = '<option value="">—</option>';
        return;
      }
      fillSelect(tec, items, 'name');
    };

    if (sec) sec.addEventListener('change', loadTecnicos);
  };

  const initDashboardCharts = () => {
    if (!window.Chart || !window.__DASHBOARD__) return;
    const data = window.__DASHBOARD__;

    const toSeries = (rows) => {
      const labels = rows.map((r) => String(r.label ?? r.status ?? r.priority ?? ''));
      const values = rows.map((r) => Number(r.total ?? 0));
      return { labels, values };
    };

    const st = toSeries(data.byStatus || []);
    const pr = toSeries(data.byPriority || []);
    const se = toSeries(data.bySecretaria || []);

    const ctxStatus = document.getElementById('chartStatus')?.getContext('2d');
    if (ctxStatus) {
      new Chart(ctxStatus, {
        type: 'bar',
        data: {
          labels: st.labels,
          datasets: [{ label: 'Demandas', data: st.values, backgroundColor: 'rgba(13,110,253,.6)' }],
        },
        options: { responsive: true, maintainAspectRatio: false },
      });
    }

    const ctxPriority = document.getElementById('chartPriority')?.getContext('2d');
    if (ctxPriority) {
      new Chart(ctxPriority, {
        type: 'doughnut',
        data: {
          labels: pr.labels,
          datasets: [{ data: pr.values, backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#fd7e14', '#dc3545', '#6c757d'] }],
        },
        options: { responsive: true, maintainAspectRatio: false },
      });
    }

    const ctxSec = document.getElementById('chartSecretaria')?.getContext('2d');
    if (ctxSec && data.isExec) {
      new Chart(ctxSec, {
        type: 'bar',
        data: {
          labels: se.labels,
          datasets: [{ label: 'Demandas', data: se.values, backgroundColor: 'rgba(25,135,84,.6)' }],
        },
        options: { responsive: true, maintainAspectRatio: false },
      });
    }
  };

  const initFilePreview = () => {
    const links = document.querySelectorAll('[data-helpdesk="file"]');
    if (!links.length) return;

    const modalEl = document.getElementById('filePreviewModal');
    const bodyEl = document.getElementById('filePreviewBody');
    if (!modalEl || !bodyEl || !window.bootstrap) return;

    const modal = new window.bootstrap.Modal(modalEl);

    for (const a of links) {
      a.addEventListener('click', (ev) => {
        ev.preventDefault();
        const url = a.getAttribute('data-url') || a.getAttribute('href');
        const mime = (a.getAttribute('data-mime') || '').toLowerCase();
        bodyEl.innerHTML = '';

        if (mime.startsWith('image/')) {
          const img = document.createElement('img');
          img.src = url;
          img.style.maxWidth = '100%';
          img.style.borderRadius = '8px';
          bodyEl.appendChild(img);
        } else {
          const iframe = document.createElement('iframe');
          iframe.src = url;
          iframe.style.width = '100%';
          iframe.style.height = '70vh';
          iframe.style.border = '0';
          bodyEl.appendChild(iframe);
        }

        modal.show();
      });
    }
  };

  const initNotifications = () => {
    const badge = document.querySelector('[data-helpdesk="notif-badge"]');
    const list = document.querySelector('[data-helpdesk="notif-list"]');
    if (!badge || !list) return;

    let lastCount = 0;

    const render = (items) => {
      if (!items || !items.length) {
        list.innerHTML = '<div class="text-muted">Sem notificações.</div>';
        return;
      }
      const html = items
        .map((it) => {
          const actor = it.actor_name ? String(it.actor_name) : 'Sistema';
          const action = String(it.action || '');
          const when = String(it.created_at_br || it.created_at || '');
          return `<a class="dropdown-item" href="${app_base_path}/demandas/${it.demanda_id}"><strong>${action}</strong><div class="text-muted" style="font-size:12px;">${actor} • ${when}</div></a>`;
        })
        .join('');
      list.innerHTML = html;
    };

    const poll = async () => {
      try {
        const data = await apiGet(`${app_base_path}/api/v1/notifications`);
        if (!data?.ok) return;
        const count = Number(data.count || 0);
        if (count > 0) {
          badge.textContent = String(count);
          badge.style.display = 'inline-block';
          render(data.items || []);
        } else {
          badge.style.display = 'none';
        }

        if (count > lastCount) {
          const toast = document.createElement('div');
          toast.className = 'toast align-items-center text-bg-primary border-0 show';
          toast.setAttribute('role', 'alert');
          toast.style.position = 'fixed';
          toast.style.right = '16px';
          toast.style.bottom = '16px';
          toast.style.zIndex = '1080';
          toast.innerHTML = `<div class="d-flex"><div class="toast-body">Chegou atualização em demandas.</div><button type="button" class="btn-close btn-close-white me-2 m-auto"></button></div>`;
          document.body.appendChild(toast);
          toast.querySelector('button')?.addEventListener('click', () => toast.remove());
          window.setTimeout(() => toast.remove(), 3500);
        }
        lastCount = count;
      } catch (e) {
      }
    };

    poll();
    window.setInterval(poll, 15000);
  };

  const initDemandsAutoRefresh = () => {
    const table = document.querySelector('table');
    const tbody = table?.querySelector('tbody');
    if (!tbody) return;
    if (!location.pathname.endsWith('/demandas') && !location.pathname.endsWith('/demandas/')) return;

    const formatBr = (value) => {
      if (!value) return '—';
      const iso = String(value).replace(' ', 'T');
      const d = new Date(iso);
      if (Number.isNaN(d.getTime())) return String(value);
      const pad = (n) => String(n).padStart(2, '0');
      return `${pad(d.getDate())}/${pad(d.getMonth() + 1)}/${d.getFullYear()} ${pad(d.getHours())}:${pad(d.getMinutes())}`;
    };

    const refresh = async () => {
      try {
        const data = await apiGet(`${app_base_path}/api/v1/demandas`);
        if (!data?.ok || !Array.isArray(data.items)) return;

        const rows = data.items
          .map((d) => {
            const id = Number(d.id);
            const code = String(d.code || '');
            const title = String(d.title || '');
            const sec = String(d.secretaria_name || '—');
            const cat = String(d.categoria_name || '');
            const sub = String(d.subcategoria_name || '');
            const catText = (cat + (sub ? ` / ${sub}` : '')).trim() || '—';
            const status = String(d.status || '');
            const priority = String(d.priority || '');
            const sla = String(d.sla_status || '');
            const created = formatBr(d.created_at || '');
            return `<tr>
              <td><a href="${app_base_path}/demandas/${id}">${code}</a></td>
              <td>${title}</td>
              <td>${sec}</td>
              <td>${catText}</td>
              <td><span class="badge bg-info text-dark">${status}</span></td>
              <td><span class="badge bg-secondary">${priority}</span></td>
              <td><span class="badge bg-secondary">${sla}</span></td>
              <td>${created}</td>
              <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="${app_base_path}/demandas/${id}">Abrir</a></td>
            </tr>`;
          })
          .join('');

        tbody.innerHTML = rows || '<tr><td colspan="9" class="text-center text-muted">Nenhuma demanda encontrada.</td></tr>';
      } catch (e) {
      }
    };

    window.setInterval(refresh, 20000);
  };

  document.addEventListener('DOMContentLoaded', () => {
    initCreateDemand();
    initRoutingPanel();
    initFilePreview();
    initDashboardCharts();
    initNotifications();
    initDemandsAutoRefresh();
  });
})();
