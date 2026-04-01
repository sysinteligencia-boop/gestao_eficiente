<?php
declare(strict_types=1);
?>
<div class="row">
  <div class="col-12 d-flex no-block align-items-center mb-3">
    <h4 class="page-title mb-0">Secretarias</h4>
    <div class="ms-auto">
      <a href="<?= url('/admin/secretarias/novo') ?>" class="btn btn-success">Nova Secretaria</a>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>Nome</th>
            <th>Secretário</th>
            <th>Contato</th>
            <th>Localização</th>
            <th>SLA padrão (h)</th>
            <th>Ativa</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $s): ?>
            <tr>
              <td><?= e($s['name']) ?></td>
              <td><?= e($s['secretary_name'] ?? '—') ?></td>
              <td><?= e(trim(((string)($s['email'] ?? '') . ' ' . (string)($s['phone'] ?? ''))) ?: '—') ?></td>
              <td><?= e(trim(((string)($s['latitude'] ?? '') . ' ' . (string)($s['longitude'] ?? ''))) ?: '—') ?></td>
              <td><?= (int)$s['sla_hours_default'] ?></td>
              <td><?= ((int)$s['is_active'] === 1) ? '<span class="badge bg-success">Sim</span>' : '<span class="badge bg-secondary">Não</span>' ?></td>
              <td class="text-end">
                <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#editSec<?= (int)$s['id'] ?>">Editar</button>
              </td>
            </tr>
            <tr class="collapse" id="editSec<?= (int)$s['id'] ?>">
              <td colspan="7">
                <form method="post" action="<?= url('/admin/secretarias/' . (int)$s['id']) ?>" class="row g-2">
                  <?= \App\Core\CSRF::input() ?>
                  <div class="col-md-4">
                    <input class="form-control" name="name" value="<?= e($s['name']) ?>" required />
                  </div>
                  <div class="col-md-3">
                    <select class="form-select" name="secretary_user_id">
                      <option value="">Secretário (usuário)</option>
                      <?php foreach ($secretarios as $u): ?>
                        <option value="<?= (int)$u['id'] ?>" <?= ((int)($s['secretary_user_id'] ?? 0) === (int)$u['id']) ? 'selected' : '' ?>><?= e($u['name']) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <input class="form-control" type="number" min="1" name="sla_hours_default" value="<?= (int)$s['sla_hours_default'] ?>" required />
                  </div>
                  <div class="col-md-2">
                    <select class="form-select" name="is_active">
                      <option value="1" <?= ((int)$s['is_active'] === 1) ? 'selected' : '' ?>>Ativa</option>
                      <option value="0" <?= ((int)$s['is_active'] === 0) ? 'selected' : '' ?>>Inativa</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <input class="form-control" name="email" value="<?= e($s['email'] ?? '') ?>" placeholder="E-mail" />
                  </div>
                  <div class="col-md-3">
                    <input class="form-control" name="phone" value="<?= e($s['phone'] ?? '') ?>" placeholder="Telefone" />
                  </div>
                  <div class="col-md-5">
                    <input class="form-control" name="address_full" value="<?= e($s['address_full'] ?? '') ?>" placeholder="Endereço completo" />
                  </div>
                  <div class="col-md-2">
                    <input class="form-control" name="latitude" value="<?= e((string)($s['latitude'] ?? '')) ?>" placeholder="Latitude" />
                  </div>
                  <div class="col-md-2">
                    <input class="form-control" name="longitude" value="<?= e((string)($s['longitude'] ?? '')) ?>" placeholder="Longitude" />
                  </div>
                  <div class="col-md-1 d-grid">
                    <button class="btn btn-primary" type="submit">OK</button>
                  </div>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$items): ?>
            <tr><td colspan="7" class="text-center text-muted">Sem secretarias.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
