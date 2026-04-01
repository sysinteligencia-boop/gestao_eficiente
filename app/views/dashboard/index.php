<?php
declare(strict_types=1);
?>

<div class="row">
  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-primary">
      <div class="inner">
        <h3><?= (int)$stats['total'] ?></h3>
        <p>Total de Demandas</p>
      </div>
      <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M2.25 2.25a.75.75 0 000 1.5h1.386c.17 0 .318.114.362.278l2.558 9.592a3.752 3.752 0 00-2.806 3.63c0 .414.336.75.75.75h15.75a.75.75 0 000-1.5H5.378A2.25 2.25 0 017.5 15h11.218a.75.75 0 00.674-.421 60.358 60.358 0 002.96-7.228.75.75 0 00-.525-.965A60.864 60.864 0 005.68 4.509l-.232-.867A1.875 1.875 0 003.636 2.25H2.25zM3.75 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0zM16.5 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0z"></path>
      </svg>
      <a href="<?= url('/demandas') ?>" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
        Ver lista <i class="bi bi-link-45deg"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-success">
      <div class="inner">
        <h3><?= (int)$stats['abertas'] ?></h3>
        <p>Abertas</p>
      </div>
      <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M18.375 2.25c-1.035 0-1.875.84-1.875 1.875v15.75c0 1.035.84 1.875 1.875 1.875h.75c1.035 0 1.875-.84 1.875-1.875V4.125c0-1.036-.84-1.875-1.875-1.875h-.75zM9.75 8.625c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-.75a1.875 1.875 0 01-1.875-1.875V8.625zM3 13.125c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v6.75c0 1.035-.84 1.875-1.875 1.875h-.75A1.875 1.875 0 013 19.875v-6.75z"></path>
      </svg>
      <a href="<?= url('/demandas') ?>?status=ABERTA" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
        Ver abertas <i class="bi bi-link-45deg"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-warning">
      <div class="inner">
        <h3><?= (int)$stats['em_risco'] ?></h3>
        <p>Em Risco</p>
      </div>
      <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M2.25 13.5a8.25 8.25 0 1116.5 0 8.25 8.25 0 01-16.5 0z"></path>
        <path d="M20.25 12a.75.75 0 01.75.75 9.75 9.75 0 11-19.5 0 .75.75 0 011.5 0 8.25 8.25 0 1016.5 0 .75.75 0 01.75-.75z"></path>
        <path d="M12 7.5a.75.75 0 01.75.75v4.19l2.28 1.32a.75.75 0 11-.75 1.299l-2.655-1.536A.75.75 0 0111.25 12V8.25A.75.75 0 0112 7.5z"></path>
      </svg>
      <a href="<?= url('/demandas') ?>?sla=em_risco" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
        Ver em risco <i class="bi bi-link-45deg"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-danger">
      <div class="inner">
        <h3><?= (int)$stats['atrasadas'] ?></h3>
        <p>Atrasadas</p>
      </div>
      <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zm0 1.5a8.25 8.25 0 110 16.5 8.25 8.25 0 010-16.5z"></path>
        <path d="M12 6.75a.75.75 0 01.75.75v4.5h3a.75.75 0 010 1.5H12a.75.75 0 01-.75-.75V7.5a.75.75 0 01.75-.75z"></path>
      </svg>
      <a href="<?= url('/demandas') ?>?sla=atrasada" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
        Ver atrasadas <i class="bi bi-link-45deg"></i>
      </a>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
          <i class="bi bi-clock-history me-2"></i>
          Chamados Recentes do Sistema
        </h5>
        <span class="badge bg-primary"><?= count((array)($recentDemandas ?? [])) ?> recentes</span>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead class="table-light">
              <tr>
                <th>Protocolo</th>
                <th>Demanda</th>
                <th>Status</th>
                <th>Tempo</th>
              </tr>
            </thead>
            <tbody>
              <?php $rec = (array)($recentDemandas ?? []); ?>
              <?php if (empty($rec)): ?>
                <tr>
                  <td colspan="4" class="text-center text-muted" style="padding: 16px;">Nenhum chamado recente.</td>
                </tr>
              <?php else: ?>
                <?php foreach ($rec as $d): ?>
                  <?php
                    $created = (string)($d['created_at'] ?? '');
                    $ageText = '—';
                    if ($created !== '') {
                      $ts = strtotime(str_replace(' ', 'T', $created));
                      if ($ts !== false) {
                        $diff = max(0, time() - $ts);
                        $h = (int)floor($diff / 3600);
                        $m = (int)floor(($diff % 3600) / 60);
                        $ageText = ($h > 0) ? ($h . 'h') : ($m . 'm');
                      }
                    }

                    $status = (string)($d['status'] ?? '');
                    $badge = 'bg-secondary';
                    if ($status === 'ABERTA') {
                      $badge = 'bg-warning text-dark';
                    } elseif ($status === 'RESOLVIDA') {
                      $badge = 'bg-success';
                    } elseif ($status === 'CANCELADA') {
                      $badge = 'bg-secondary';
                    } else {
                      $badge = 'bg-primary';
                    }
                  ?>
                  <tr>
                    <td><a class="fw-bold text-primary text-decoration-none" href="<?= url('/demandas/' . (int)$d['id']) ?>"><?= e((string)$d['code']) ?></a></td>
                    <td><?= e((string)$d['title']) ?></td>
                    <td><span class="badge <?= e($badge) ?>"><?= e($status) ?></span></td>
                    <td><small class="text-muted"><?= e($ageText) ?></small></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
      <div class="card-footer text-center">
        <a href="<?= url('/demandas') ?>" class="text-decoration-none">
          Ver todos os chamados <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card mb-4">
      <div class="card-header bg-light">
        <h5 class="card-title mb-0">
          <i class="bi bi-building me-2"></i>
          <?= e((string)($homeBreakdown['title'] ?? '')) ?>
        </h5>
      </div>
      <div class="card-body">
        <?php $rows = (array)($homeBreakdown['rows'] ?? []); ?>
        <?php if (empty($rows)): ?>
          <div class="text-muted">Sem dados.</div>
        <?php else: ?>
          <?php foreach ($rows as $r): ?>
            <?php
              $pend = (int)($r['pendentes'] ?? 0);
              $atr = (int)($r['atrasadas'] ?? 0);
              $risk = (int)($r['em_risco'] ?? 0);
              $total = max(1, (int)($r['total'] ?? 0));

              $color = 'primary';
              if ($atr > 0) {
                $color = 'danger';
              } elseif ($risk > 0) {
                $color = 'warning';
              } elseif ($pend > 0) {
                $color = 'primary';
              } else {
                $color = 'success';
              }

              $pct = (int)round(min(100, ($pend / $total) * 100));

              $label = (string)($r['label'] ?? '');
              $id = (int)($r['id'] ?? 0);
              $isSecMode = (($homeBreakdown['title'] ?? '') === 'Por Secretaria');
              $link = url('/demandas');
              if ($id > 0) {
                $link .= $isSecMode ? ('?secretaria_id=' . $id) : ('?unidade_id=' . $id);
              }

              $icon = $isSecMode ? 'bi-building' : 'bi-geo-alt';
              $textColor = $color;
              if ($color === 'warning') {
                $textColor = 'warning';
              }
            ?>
            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <div class="d-flex align-items-center" style="min-width:0;">
                  <i class="bi <?= e($icon) ?> text-<?= e($textColor) ?> me-2 fs-5"></i>
                  <a href="<?= e($link) ?>" class="text-decoration-none text-reset text-truncate"><span class="fw-medium"><?= e($label) ?></span></a>
                </div>
                <div class="text-end">
                  <span class="badge bg-<?= e($color) ?> rounded-pill"><?= (int)$pend ?></span>
                </div>
              </div>
              <div class="progress" style="height: 8px;">
                <div class="progress-bar bg-<?= e($color) ?>" role="progressbar" style="width: <?= (int)$pct ?>%"></div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Gráficos -->
<div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Demandas por Status</h3>
      </div>
      <div class="card-body">
        <canvas id="chartStatus" height="140"></canvas>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Demandas por Prioridade</h3>
      </div>
      <div class="card-body">
        <canvas id="chartPriority" height="140"></canvas>
      </div>
    </div>
  </div>
</div>

<?php if (!empty($secretariaMonthly['series'])): ?>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Evolução por Secretaria (últimos 6 meses)</h3>
      </div>
      <div class="card-body">
        <canvas id="chartSecretariaMonthly" height="120"></canvas>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<?php if ($isExec): ?>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Top Secretarias</h3>
      </div>
      <div class="card-body">
        <canvas id="chartSecretaria" height="110"></canvas>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<?php if (!$isExec && !empty($setoresStats)): ?>
<div class="row">
  <div class="col-md-4">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Demandas por Setor</h3>
      </div>
      <div class="card-body">
        <canvas id="chartSetores" height="120"></canvas>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Demandas por Diretor</h3>
      </div>
      <div class="card-body">
        <canvas id="chartDiretores" height="120"></canvas>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Demandas por Técnico</h3>
      </div>
      <div class="card-body">
        <canvas id="chartTecnicos" height="120"></canvas>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  window.__DASHBOARD__ = {
    byStatus: <?= json_encode($byStatus, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
    byPriority: <?= json_encode($byPriority, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
    bySecretaria: <?= json_encode($bySecretaria, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
    secretariaMonthly: <?= json_encode($secretariaMonthly ?? ['months' => [], 'series' => []], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
    isExec: <?= $isExec ? 'true' : 'false' ?>,
    setoresStats: <?= json_encode($setoresStats ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
    diretoresStats: <?= json_encode($diretoresStats ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
    tecnicosStats: <?= json_encode($tecnicosStats ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
  };
</script>
<script>
  (function() {
    const data = window.__DASHBOARD__;
    const ctxStatus = document.getElementById('chartStatus');
    const ctxPriority = document.getElementById('chartPriority');
    const ctxSecretaria = document.getElementById('chartSecretaria');
    const ctxSecretariaMonthly = document.getElementById('chartSecretariaMonthly');

    if (ctxStatus) {
      new Chart(ctxStatus, {
        type: 'doughnut',
        data: {
          labels: data.byStatus.map(r => r.status),
          datasets: [{ data: data.byStatus.map(r => r.total), backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545', '#6c757d'] }]
        }
      });
    }
    if (ctxPriority) {
      new Chart(ctxPriority, {
        type: 'doughnut',
        data: {
          labels: data.byPriority.map(r => r.label),
          datasets: [{ data: data.byPriority.map(r => r.total), backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545', '#6c757d'] }]
        }
      });
    }
    if (ctxSecretaria && data.isExec) {
      new Chart(ctxSecretaria, {
        type: 'bar',
        data: {
          labels: data.bySecretaria.map(r => r.label),
          datasets: [{ label: 'Demandas', data: data.bySecretaria.map(r => r.total), backgroundColor: '#007bff' }]
        },
        options: { scales: { y: { beginAtZero: true } } }
      });
    }

    if (ctxSecretariaMonthly && data.secretariaMonthly && data.secretariaMonthly.series && data.secretariaMonthly.series.length) {
      const monthLabels = (data.secretariaMonthly.months || []).map((ym) => {
        const parts = String(ym).split('-');
        const y = parseInt(parts[0] || '0', 10);
        const m = parseInt(parts[1] || '1', 10);
        const d = new Date(y, Math.max(0, m - 1), 1);
        return d.toLocaleString('pt-BR', { month: 'short' }) + '/' + String(y).slice(-2);
      });

      const palette = [
        { border: '#0d6efd', bg: 'rgba(13,110,253,0.20)' },
        { border: '#20c997', bg: 'rgba(32,201,151,0.20)' },
        { border: '#ffc107', bg: 'rgba(255,193,7,0.25)' },
      ];

      const datasets = data.secretariaMonthly.series.map((s, idx) => {
        const c = palette[idx % palette.length];
        return {
          label: s.label,
          data: s.data,
          borderColor: c.border,
          backgroundColor: c.bg,
          fill: true,
          tension: 0.4,
          pointRadius: 3,
          pointHoverRadius: 4,
        };
      });

      new Chart(ctxSecretariaMonthly, {
        type: 'line',
        data: {
          labels: monthLabels,
          datasets,
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          interaction: { mode: 'index', intersect: false },
          plugins: {
            legend: { position: 'top' },
            tooltip: { enabled: true },
          },
          scales: {
            y: { beginAtZero: true },
          },
        }
      });
    }

    const ctxSetores = document.getElementById('chartSetores');
    const ctxDiretores = document.getElementById('chartDiretores');
    const ctxTecnicos = document.getElementById('chartTecnicos');

    if (ctxSetores && data.setoresStats.length) {
      new Chart(ctxSetores, {
        type: 'bar',
        data: {
          labels: data.setoresStats.map(r => r.label),
          datasets: [{ label: 'Demandas', data: data.setoresStats.map(r => r.total), backgroundColor: '#17a2b8' }]
        },
        options: { scales: { y: { beginAtZero: true } } }
      });
    }
    if (ctxDiretores && data.diretoresStats.length) {
      new Chart(ctxDiretores, {
        type: 'bar',
        data: {
          labels: data.diretoresStats.map(r => r.label),
          datasets: [{ label: 'Demandas', data: data.diretoresStats.map(r => r.total), backgroundColor: '#6f42c1' }]
        },
        options: { scales: { y: { beginAtZero: true } } }
      });
    }
    if (ctxTecnicos && data.tecnicosStats.length) {
      new Chart(ctxTecnicos, {
        type: 'bar',
        data: {
          labels: data.tecnicosStats.map(r => r.label),
          datasets: [{ label: 'Demandas', data: data.tecnicosStats.map(r => r.total), backgroundColor: '#e83e8c' }]
        },
        options: { scales: { y: { beginAtZero: true } } }
      });
    }
  })();
</script>
