<?php
declare(strict_types=1);

$online = (array)($online ?? []);
$offline = (array)($offline ?? []);
$counts = (array)($counts ?? ['online' => 0, 'offline24' => 0]);

$fmtSince = function ($ts): string {
  if ($ts === null) return '-';
  $diff = max(0, time() - (int)$ts);
  $h = (int)floor($diff / 3600);
  $m = (int)floor(($diff % 3600) / 60);
  if ($h <= 0 && $m <= 0) return 'agora';
  if ($h <= 0) return $m . 'm';
  return $h . 'h ' . $m . 'm';
};

$avatar = function (string $name): string {
  $parts = preg_split('/\s+/', trim($name));
  $a = strtoupper(substr((string)($parts[0] ?? 'U'), 0, 1));
  $b = strtoupper(substr((string)($parts[1] ?? ''), 0, 1));
  return $a . ($b !== '' ? $b : '');
};

$roleColor = function (string $roleKey): string {
  $roleKey = strtoupper($roleKey);
  if ($roleKey === 'ADMINISTRADOR') return 'danger';
  if ($roleKey === 'PREFEITO') return 'dark';
  if ($roleKey === 'GESTOR') return 'primary';
  if ($roleKey === 'SECRETARIO') return 'primary';
  if ($roleKey === 'DIRETOR') return 'info';
  if ($roleKey === 'TECNICO') return 'warning';
  return 'secondary';
};
?>

<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="m-0">
          <i class="bi bi-people-fill me-2"></i>Status dos Operadores
        </h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="<?= url('/') ?>">Início</a></li>
          <li class="breadcrumb-item active">Monitoramento</li>
          <li class="breadcrumb-item active">Status dos Operadores</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <div class="row mb-4">
      <div class="col-md-6">
        <div class="card bg-success text-white border-0">
          <div class="card-body d-flex align-items-center justify-content-between">
            <div>
              <h5 class="card-title mb-0">
                <i class="bi bi-wifi me-2"></i>Operadores Online
              </h5>
              <h2 class="mt-2 mb-0"><?= (int)($counts['online'] ?? 0) ?></h2>
              <small>no momento</small>
            </div>
            <div class="fs-1 opacity-50">
              <i class="bi bi-people-fill"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card bg-danger text-white border-0">
          <div class="card-body d-flex align-items-center justify-content-between">
            <div>
              <h5 class="card-title mb-0">
                <i class="bi bi-wifi-off me-2"></i>Operadores Offline
              </h5>
              <h2 class="mt-2 mb-0"><?= (int)count($offline) ?></h2>
              <small>últimas 24h: <?= (int)($counts['offline24'] ?? 0) ?></small>
            </div>
            <div class="fs-1 opacity-50">
              <i class="bi bi-people"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="card border-success mb-4">
      <div class="card-header bg-success text-white py-3">
        <div class="d-flex justify-content-between align-items-center">
          <h5 class="mb-0"><i class="bi bi-circle-fill me-2"></i>Operadores Online</h5>
          <span class="badge bg-white text-success fs-6"><?= (int)($counts['online'] ?? 0) ?></span>
        </div>
      </div>
      <div class="card-body">
        <?php if (empty($online)): ?>
          <div class="text-center text-muted py-4">
            <i class="bi bi-inbox fs-1"></i>
            <p class="mt-2">Nenhum operador online no momento</p>
          </div>
        <?php else: ?>
          <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-3">
            <?php foreach ($online as $u): ?>
              <?php $c = $roleColor((string)($u['role_key'] ?? '')); ?>
              <div class="col">
                <div class="card h-100">
                  <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                      <div class="position-relative">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg-<?= e($c) ?> text-white opacity-75" style="width:44px;height:44px;">
                          <?= e($avatar((string)($u['name'] ?? ''))) ?>
                        </div>
                        <span class="position-absolute bottom-0 end-0 translate-middle p-1 bg-success border border-light rounded-circle" title="Online"></span>
                      </div>
                      <div class="ms-3 flex-grow-1" style="min-width:0;">
                        <h6 class="mb-0 fw-bold text-truncate"><?= e((string)($u['name'] ?? '')) ?></h6>
                        <small class="text-muted"><?= e((string)($u['role_name'] ?? '')) ?></small>
                      </div>
                    </div>

                    <div class="text-muted" style="font-size: 0.9rem;">
                      <div class="d-flex gap-2 align-items-center mb-1"><i class="bi bi-building"></i><span class="text-truncate"><?= e((string)($u['secretaria_name'] ?? '—')) ?></span></div>
                      <div class="d-flex gap-2 align-items-center mb-1"><i class="bi bi-clock-history"></i><span>Ativo há <?= e($fmtSince($u['last_seen_ts'] ?? null)) ?></span></div>
                      <div class="d-flex gap-2 align-items-center"><i class="bi bi-calendar"></i><span>Último acesso: <?= e(dt_br((string)($u['last_seen_at'] ?? null))) ?></span></div>
                    </div>
                  </div>
                  <div class="card-footer bg-transparent border-0 pt-0">
                    <div class="d-grid gap-1">
                      <button class="btn btn-sm btn-outline-secondary" onclick="verHistorico(<?= (int)$u['id'] ?>)"><i class="bi bi-clock-history me-1"></i>Histórico</button>
                      <?php if ((int)($u['is_active'] ?? 1) === 1): ?>
                        <button class="btn btn-sm btn-outline-dark" onclick="bloquearUsuario(<?= (int)$u['id'] ?>)"><i class="bi bi-slash-circle me-1"></i>Bloquear</button>
                      <?php else: ?>
                        <button class="btn btn-sm btn-outline-success" onclick="desbloquearUsuario(<?= (int)$u['id'] ?>)"><i class="bi bi-unlock me-1"></i>Desbloquear</button>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="card border-danger">
      <div class="card-header bg-danger text-white py-3">
        <div class="d-flex justify-content-between align-items-center">
          <h5 class="mb-0"><i class="bi bi-circle me-2"></i>Operadores Offline</h5>
          <span class="badge bg-white text-danger fs-6"><?= (int)count($offline) ?></span>
        </div>
      </div>
      <div class="card-body">
        <?php if (empty($offline)): ?>
          <div class="text-center text-muted py-4">
            <i class="bi bi-inbox fs-1"></i>
            <p class="mt-2">Nenhum operador offline</p>
          </div>
        <?php else: ?>
          <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-3">
            <?php foreach ($offline as $u): ?>
              <?php $c = $roleColor((string)($u['role_key'] ?? '')); ?>
              <div class="col">
                <div class="card h-100">
                  <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                      <div class="position-relative">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg-<?= e($c) ?> text-white opacity-75" style="width:44px;height:44px;">
                          <?= e($avatar((string)($u['name'] ?? ''))) ?>
                        </div>
                        <span class="position-absolute bottom-0 end-0 translate-middle p-1 bg-secondary border border-light rounded-circle" title="Offline"></span>
                      </div>
                      <div class="ms-3 flex-grow-1" style="min-width:0;">
                        <h6 class="mb-0 fw-bold text-truncate text-muted"><?= e((string)($u['name'] ?? '')) ?></h6>
                        <small class="text-muted"><?= e((string)($u['role_name'] ?? '')) ?></small>
                      </div>
                    </div>

                    <div class="text-muted" style="font-size: 0.9rem;">
                      <div class="d-flex gap-2 align-items-center mb-1"><i class="bi bi-building"></i><span class="text-truncate"><?= e((string)($u['secretaria_name'] ?? '—')) ?></span></div>
                      <div class="d-flex gap-2 align-items-center mb-1"><i class="bi bi-clock-history"></i><span>Offline há <?= e($fmtSince($u['last_seen_ts'] ?? null)) ?></span></div>
                      <div class="d-flex gap-2 align-items-center"><i class="bi bi-calendar"></i><span>Último acesso: <?= e(dt_br((string)($u['last_seen_at'] ?? null))) ?></span></div>
                    </div>
                  </div>
                  <div class="card-footer bg-transparent border-0 pt-0">
                    <div class="d-grid gap-1">
                      <button class="btn btn-sm btn-outline-secondary" onclick="verHistorico(<?= (int)$u['id'] ?>)"><i class="bi bi-clock-history me-1"></i>Histórico</button>
                      <?php if ((int)($u['is_active'] ?? 1) === 1): ?>
                        <button class="btn btn-sm btn-outline-dark" onclick="bloquearUsuario(<?= (int)$u['id'] ?>)"><i class="bi bi-slash-circle me-1"></i>Bloquear</button>
                      <?php else: ?>
                        <button class="btn btn-sm btn-outline-success" onclick="desbloquearUsuario(<?= (int)$u['id'] ?>)"><i class="bi bi-unlock me-1"></i>Desbloquear</button>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="text-center mt-3">
      <small class="text-muted">
        <i class="bi bi-arrow-repeat me-1"></i>
        Atualizado automaticamente a cada 30 segundos |
        <span id="ultima-atualizacao"><?= e(date('H:i:s')) ?></span>
      </small>
    </div>

  </div>
</div>

<div class="modal fade" id="modalHistorico" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-clock-history me-2"></i>Histórico do usuário</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="historico-conteudo" class="text-muted">Carregando...</div>
      </div>
    </div>
  </div>
</div>

<script>
const MONITORAMENTO_ACOES_URL = <?= json_encode(url('/monitoramento/operadores/acoes'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

function bloquearUsuario(usuarioId) {
  if (!confirm('Bloquear este usuário? Ele não conseguirá mais acessar.')) return;
  const fd = new FormData();
  fd.append('acao', 'bloquear');
  fd.append('usuario_id', String(usuarioId));

  fetch(MONITORAMENTO_ACOES_URL, { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-CSRF-Token': CSRF_TOKEN } })
    .then(r => r.json())
    .then(data => {
      if (data.sucesso) {
        alert(data.mensagem);
        location.reload();
      } else {
        alert('Erro: ' + (data.mensagem || 'Falha'));
      }
    });
}

function desbloquearUsuario(usuarioId) {
  if (!confirm('Desbloquear este usuário?')) return;
  const fd = new FormData();
  fd.append('acao', 'desbloquear');
  fd.append('usuario_id', String(usuarioId));

  fetch(MONITORAMENTO_ACOES_URL, { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-CSRF-Token': CSRF_TOKEN } })
    .then(r => r.json())
    .then(data => {
      if (data.sucesso) {
        alert(data.mensagem);
        location.reload();
      } else {
        alert('Erro: ' + (data.mensagem || 'Falha'));
      }
    });
}

function verHistorico(usuarioId) {
  document.getElementById('historico-conteudo').textContent = 'Carregando...';
  new bootstrap.Modal(document.getElementById('modalHistorico')).show();

  fetch(MONITORAMENTO_ACOES_URL + '?acao=historico&usuario_id=' + encodeURIComponent(String(usuarioId)), { credentials: 'same-origin' })
    .then(r => r.json())
    .then(data => {
      if (!data.sucesso) {
        document.getElementById('historico-conteudo').textContent = 'Erro: ' + (data.mensagem || 'Falha');
        return;
      }

      const logs = data.dados || [];
      if (!logs.length) {
        document.getElementById('historico-conteudo').textContent = 'Nenhum log encontrado.';
        return;
      }

      let html = '<div class="table-responsive"><table class="table table-sm table-striped">';
      html += '<thead><tr><th>Data</th><th>Ação</th><th>Rota</th><th>IP</th></tr></thead><tbody>';
      logs.forEach(l => {
        html += '<tr>';
        html += '<td>' + (l.data_hora ?? '') + '</td>';
        html += '<td><code>' + (l.acao ?? '') + '</code></td>';
        html += '<td>' + (l.tabela_afetada ?? '') + '</td>';
        html += '<td><small>' + (l.ip_address ?? '') + '</small></td>';
        html += '</tr>';
      });
      html += '</tbody></table></div>';

      document.getElementById('historico-conteudo').innerHTML = html;
    })
    .catch(err => {
      console.error(err);
      document.getElementById('historico-conteudo').textContent = 'Erro ao carregar histórico.';
    });
}

setInterval(function() { location.reload(); }, 30000);
setInterval(function() {
  const agora = new Date();
  document.getElementById('ultima-atualizacao').textContent = agora.toLocaleTimeString('pt-BR');
}, 1000);
</script>
