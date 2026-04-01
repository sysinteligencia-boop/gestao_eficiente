<?php
declare(strict_types=1);

$userId = (int)($authUser['id'] ?? 0);
$roleKey = (string)($authUser['role_key'] ?? '');
$isSecretaryPlus = in_array($roleKey, ['ADMINISTRADOR', 'PREFEITO', 'GESTOR', 'SECRETARIO'], true);
$isTechnician = $roleKey === 'TECNICO';

$canAssignHere = true;
if ($roleKey === 'SECRETARIO') {
  $canAssignHere = ((int)($authUser['secretaria_id'] ?? 0) === (int)($handlingSecretariaId ?? 0));
}

$priorityMap = $priorities;
$p = $priorityMap[$demanda['priority']] ?? $priorityMap['SEM'];

$sla = (string)($demanda['sla_status'] ?? 'SEM_SLA');
$slaBadge = 'bg-secondary';
if ($sla === 'NO_PRAZO') $slaBadge = 'bg-success';
if ($sla === 'EM_RISCO') $slaBadge = 'bg-warning text-dark';
if ($sla === 'ATRASADO') $slaBadge = 'bg-danger';
?>

<div class="row">
  <div class="col-12 d-flex no-block align-items-center mb-3">
    <h4 class="page-title mb-0">Chamado <?= e($demanda['code']) ?></h4>
    <div class="ms-auto text-end">
      <a class="btn btn-outline-secondary" href="<?= url('/demandas') ?>">Voltar</a>
      <?php if (!empty($canEdit)): ?>
        <a class="btn btn-outline-warning" href="<?= url('/demandas/' . (int)$demanda['id'] . '/editar') ?>">Editar</a>
      <?php endif; ?>
      <a class="btn btn-outline-primary" href="<?= url('/demandas/' . $demanda['id'] . '/pdf') ?>" target="_blank">Imprimir Demanda</a>
      <a class="btn btn-outline-info" href="<?= url('/demandas/' . $demanda['id'] . '/andamento/pdf') ?>" target="_blank">Relatório de Andamento</a>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div class="me-3 d-flex flex-column gap-1" style="min-width: 0;">
            <h5 class="mb-0 d-block" style="word-break: normal; overflow-wrap: break-word; white-space: normal;">
              <?= e($demanda['title']) ?>
            </h5>
            <div class="text-muted d-block" style="word-break: normal; overflow-wrap: break-word; white-space: normal;">
              Aberto por <?= e($demanda['opened_by_name']) ?> em <?= e(dt_br($demanda['created_at'])) ?>
            </div>
          </div>
          <div class="d-flex flex-wrap justify-content-end gap-1">
            <span class="badge bg-info text-dark"><?= e($statuses[$demanda['status']] ?? $demanda['status']) ?></span>
            <span class="badge <?= e($p['badge']) ?>"><?= e($p['label']) ?></span>
            <span class="badge <?= e($slaBadge) ?>"><?= e($sla) ?></span>
          </div>
        </div>

        <hr />

        <div class="row g-2">
          <div class="col-md-4"><strong>Secretaria:</strong> <?= e($demanda['secretaria_name'] ?? '—') ?></div>
          <div class="col-md-4"><strong>Setor:</strong> <?= e($demanda['setor_name'] ?? '—') ?></div>
          <div class="col-md-4"><strong>Unidade:</strong> <?= e($demanda['unidade_name'] ?? '—') ?></div>
          <div class="col-md-4"><strong>Categoria:</strong> <?= e($demanda['categoria_name'] ?? '—') ?></div>
          <div class="col-md-4"><strong>Subcategoria:</strong> <?= e($demanda['subcategoria_name'] ?? '—') ?></div>
          <div class="col-md-4"><strong>Técnico:</strong> <?= e($demanda['technician_name'] ?? '—') ?></div>
          <div class="col-md-4"><strong>SLA vence:</strong> <?= e(dt_br($demanda['sla_due_at'] ?? null)) ?></div>
          <div class="col-md-4"><strong>Resolução:</strong> <?= e($demanda['resolution_tag'] ?? '—') ?></div>
        </div>

        <hr />
        <div class="mb-3">
          <strong>Descrição</strong>
          <div class="mt-2"><?= nl2br(e($demanda['description'])) ?></div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <h5 class="card-title d-block mb-3">Timeline</h5>

        <?php
          $secMap = [];
          foreach (($secretarias ?? []) as $s) {
            $secMap[(int)$s['id']] = (string)$s['name'];
          }
          $labelForAction = function (array $h) use ($statuses, $secMap): string {
            $action = (string)($h['action'] ?? '');
            $meta = [];
            if (!empty($h['meta_json'])) {
              $meta = json_decode((string)$h['meta_json'], true);
              if (!is_array($meta)) $meta = [];
            }

            if ($action === 'DEMANDA_CRIADA') return 'Solicitação de Helpdesk';
            if ($action === 'COMENTARIO') return 'Comentário';
            if ($action === 'ANEXO') return 'Anexo adicionado';
            if ($action === 'PRIORIDADE') return 'Prioridade alterada';
            if ($action === 'DESPACHO_SECRETARIA') return 'Despacho da Secretaria';
            if ($action === 'ATRIBUICAO_TECNICO') return 'Atribuição de Técnico';
            if ($action === 'ROTEAMENTO') {
              $toId = (int)($meta['to_secretaria_id'] ?? $meta['secretaria_id'] ?? 0);
              $toName = $toId ? ($secMap[$toId] ?? ('Secretaria #' . $toId)) : '—';
              return 'Encaminhado para ' . $toName;
            }
            if ($action === 'SLA_ALTERADO') return 'SLA alterado';
            if ($action === 'STATUS') {
              $to = (string)($meta['to'] ?? '');
              $toLabel = $to !== '' ? ($statuses[$to] ?? $to) : '—';
              return 'Status: ' . $toLabel;
            }
            return $action;
          };
        ?>

        <div class="d-flex flex-column">
          <?php foreach ($history as $h): ?>
            <div class="timeline-card">
              <div class="d-flex justify-content-between align-items-baseline gap-2">
                <div style="min-width: 0;"><strong><?= e($labelForAction($h)) ?></strong></div>
                <div class="text-muted timeline-date"><?= e(dt_br($h['created_at'])) ?></div>
              </div>
              <div class="text-muted">
                <?= e($h['user_name'] ?? 'Sistema') ?>
              </div>
            </div>
          <?php endforeach; ?>

          <?php foreach ($comments as $c): ?>
            <div class="timeline-card">
              <div class="chat-meta d-flex justify-content-between align-items-baseline gap-2">
                <div style="min-width: 0;"><strong><?= e($c['user_name']) ?></strong> (<?= e($c['role_key']) ?>)</div>
                <div class="timeline-date"><?= e(dt_br($c['created_at'])) ?></div>
              </div>
              <div class="chat-bubble <?= ((int)$c['user_id'] === $userId) ? 'me' : 'other' ?>">
                <?= nl2br(e($c['message'])) ?>
              </div>
            </div>
          <?php endforeach; ?>

          <?php if (!$history && !$comments): ?>
            <div class="text-muted">Sem interações.</div>
          <?php endif; ?>
        </div>

        <hr />

        <form method="post" action="<?= url('/demandas/' . (int)$demanda['id'] . '/comentarios') ?>">
          <?= \App\Core\CSRF::input() ?>
          <label class="form-label">Adicionar comentário</label>
          <textarea class="form-control mb-2" name="message" rows="3" required></textarea>
          <div class="d-flex justify-content-end">
            <button class="btn btn-primary" type="submit">Enviar</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Anexos</h5>

        <?php foreach ($attachments as $a): ?>
          <?php
            $isImage = str_starts_with((string)$a['mime_type'], 'image/');
            $fileUrl = url('/public/uploads/' . $a['stored_name']);
          ?>
          <div class="mb-3">
            <div class="d-flex justify-content-between">
              <a href="<?= e($fileUrl) ?>" target="_blank" data-helpdesk="file" data-url="<?= e($fileUrl) ?>" data-mime="<?= e($a['mime_type']) ?>"><?= e($a['original_name']) ?></a>
              <span class="text-muted"><?= e(dt_br($a['created_at'])) ?></span>
            </div>
          </div>
        <?php endforeach; ?>

        <?php if (!$attachments): ?>
          <div class="text-muted mb-2">Sem anexos.</div>
        <?php endif; ?>

        <form method="post" action="<?= url('/demandas/' . (int)$demanda['id'] . '/anexos') ?>" enctype="multipart/form-data">
          <?= \App\Core\CSRF::input() ?>
          <label class="form-label">Enviar anexo</label>
          <input class="form-control mb-2" type="file" name="file" required />
          <button class="btn btn-outline-primary w-100" type="submit">Upload</button>
        </form>
      </div>
    </div>

    <?php if ($isSecretaryPlus): ?>
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Ações da Secretaria</h5>

        <form method="post" action="<?= url('/demandas/' . (int)$demanda['id'] . '/sla') ?>" class="mb-3">
          <?= \App\Core\CSRF::input() ?>
          <label class="form-label">SLA vence (ajuste manual)</label>
          <div class="input-group">
            <?php
              $slaValue = '';
              if (!empty($demanda['sla_due_at'])) {
                $slaValue = str_replace(' ', 'T', substr((string)$demanda['sla_due_at'], 0, 16));
              }
            ?>
            <input class="form-control" type="datetime-local" name="sla_due_at" value="<?= e($slaValue) ?>" />
            <button class="btn btn-outline-primary" type="submit">Salvar</button>
          </div>
          <div class="form-text">Após resolvido/cancelado, apenas o administrador pode alterar.</div>
        </form>

        <form method="post" action="<?= url('/demandas/' . (int)$demanda['id'] . '/rotear') ?>" class="mb-3" data-helpdesk="routing">
          <?= \App\Core\CSRF::input() ?>
          <label class="form-label">Roteamento: Secretaria responsável</label>
          <div class="row g-2 mb-2">
            <div class="col-12">
              <div class="form-text">Selecione apenas a secretaria responsável. A secretaria escolherá o técnico dela; se não houver, encaminhe para outra.</div>
            </div>
            <div class="col-md-12">
              <select class="form-select" name="secretaria_id" data-helpdesk="route-secretaria">
                <option value="">Selecione a secretaria</option>
                <?php foreach ($secretarias as $s): ?>
                  <option value="<?= (int)$s['id'] ?>" <?= ((int)($demanda['secretaria_id'] ?? 0) === (int)$s['id']) ? 'selected' : '' ?>><?= e($s['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="d-flex justify-content-end">
            <button class="btn btn-outline-primary" type="submit">Rotejar</button>
          </div>
        </form>

        <form method="post" action="<?= url('/demandas/' . (int)$demanda['id'] . '/prioridade') ?>" class="mb-3">
          <?= \App\Core\CSRF::input() ?>
          <label class="form-label">Prioridade</label>
          <div class="input-group">
            <select class="form-select" name="priority">
              <?php foreach ($priorities as $k => $pp): ?>
                <option value="<?= e($k) ?>" <?= ((string)$demanda['priority'] === $k) ? 'selected' : '' ?>><?= e($pp['label']) ?></option>
              <?php endforeach; ?>
            </select>
            <button class="btn btn-primary" type="submit">Salvar</button>
          </div>
        </form>

        <form method="post" action="<?= url('/demandas/' . (int)$demanda['id'] . '/despacho') ?>" class="mb-3">
          <?= \App\Core\CSRF::input() ?>
          <label class="form-label">Despacho (obrigatório para encaminhar)</label>
          <textarea class="form-control mb-2" name="text" rows="3" required><?= e((string)($demanda['secretaria_dispatch_text'] ?? '')) ?></textarea>
          <button class="btn btn-success w-100" type="submit">Registrar Despacho</button>
        </form>

        <?php if ($canAssignHere): ?>
        <form method="post" action="<?= url('/demandas/' . (int)$demanda['id'] . '/atribuir') ?>" data-helpdesk="assign">
          <?= \App\Core\CSRF::input() ?>
          <label class="form-label">Atribuir técnico</label>
          <div class="input-group">
            <select class="form-select" name="assigned_user_id" data-helpdesk="route-tecnico">
              <option value="">—</option>
              <?php foreach ($techniciansBySecretaria as $t): ?>
                <option value="<?= (int)$t['id'] ?>" <?= ((int)($demanda['assigned_user_id'] ?? 0) === (int)$t['id']) ? 'selected' : '' ?>><?= e($t['name']) ?></option>
              <?php endforeach; ?>
            </select>
            <button class="btn btn-primary" type="submit">Atribuir</button>
          </div>
          <?php if (!empty($demanda['secretaria_id']) && empty($techniciansBySecretaria)): ?>
            <div class="form-text text-warning">Secretaria sem técnicos. Encaminhe para outra secretaria.</div>
          <?php endif; ?>
        </form>
        <?php else: ?>
          <div class="text-muted">Atribuição de técnico somente pela secretaria responsável atual.</div>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Status</h5>
        <form method="post" action="<?= url('/demandas/' . (int)$demanda['id'] . '/status') ?>">
          <?= \App\Core\CSRF::input() ?>
          <label class="form-label">Novo status</label>
          <select class="form-select mb-2" name="status">
            <?php foreach ($statuses as $k => $label): ?>
              <option value="<?= e($k) ?>" <?= ((string)$demanda['status'] === $k) ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
          <label class="form-label">Marcação técnica</label>
          <select class="form-select mb-2" name="resolution_tag">
            <?php foreach ($resolutionTags as $k => $label): ?>
              <option value="<?= e($k) ?>" <?= ((string)($demanda['resolution_tag'] ?? '') === (string)$k) ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
          <label class="form-label">Outra marcação (opcional)</label>
          <input class="form-control mb-2" name="resolution_custom" placeholder="Digite outra marcação..." />
          <button class="btn btn-outline-success w-100" type="submit">Atualizar</button>
          <?php if (!$canOverride): ?>
            <div class="form-text">O sistema valida permissões e fluxo automaticamente.</div>
          <?php endif; ?>
        </form>
      </div>
    </div>

    <div class="modal fade" id="filePreviewModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Visualizar anexo</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div id="filePreviewBody"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
