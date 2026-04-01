<?php
declare(strict_types=1);
?>
<div class="row">
  <div class="col-12 d-flex no-block align-items-center mb-3">
    <h4 class="page-title mb-0">Unidades</h4>
    <div class="ms-auto">
      <a href="<?= url('/admin/unidades/novo') ?>" class="btn btn-success">Nova Unidade</a>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>Unidade</th>
            <th>Tipo</th>
            <th>Secretaria</th>
            <th>Setor</th>
            <th>Ativa</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $u): ?>
            <tr>
              <td><?= e($u['name']) ?></td>
              <td><?= e($u['type'] ?? '') ?></td>
              <td><?= e($u['secretaria_name'] ?? '—') ?></td>
              <td><?= e($u['setor_name'] ?? '—') ?></td>
              <td><?= ((int)$u['is_active'] === 1) ? '<span class="badge bg-success">Sim</span>' : '<span class="badge bg-secondary">Não</span>' ?></td>
              <td class="text-end">
                <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#editUni<?= (int)$u['id'] ?>">Editar</button>
              </td>
            </tr>
            <tr class="collapse" id="editUni<?= (int)$u['id'] ?>">
              <td colspan="6">
                <form method="post" action="<?= url('/admin/unidades/' . (int)$u['id']) ?>" class="row g-2">
                  <?= \App\Core\CSRF::input() ?>
                  <div class="col-md-3">
                    <select class="form-select" name="secretaria_id">
                      <option value="">—</option>
                      <?php foreach ($secretarias as $sec): ?>
                        <option value="<?= (int)$sec['id'] ?>" <?= ((int)$sec['id'] === (int)($u['secretaria_id'] ?? 0)) ? 'selected' : '' ?>><?= e($sec['name']) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <select class="form-select" name="setor_id">
                      <option value="">—</option>
                      <?php foreach ($setores as $s): ?>
                        <option value="<?= (int)$s['id'] ?>" <?= ((int)$s['id'] === (int)($u['setor_id'] ?? 0)) ? 'selected' : '' ?>><?= e($s['secretaria_name'] . ' / ' . $s['name']) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-2">
                    <input class="form-control" name="type" value="<?= e($u['type'] ?? '') ?>" />
                  </div>
                  <div class="col-md-3">
                    <input class="form-control" name="name" value="<?= e($u['name']) ?>" required />
                  </div>
                  <div class="col-md-1">
                    <select class="form-select" name="is_active">
                      <option value="1" <?= ((int)$u['is_active'] === 1) ? 'selected' : '' ?>>Ativa</option>
                      <option value="0" <?= ((int)$u['is_active'] === 0) ? 'selected' : '' ?>>Inativa</option>
                    </select>
                  </div>
                  <div class="col-12 d-flex justify-content-end">
                    <button class="btn btn-primary" type="submit">Salvar</button>
                  </div>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$items): ?>
            <tr><td colspan="6" class="text-center text-muted">Sem unidades.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

