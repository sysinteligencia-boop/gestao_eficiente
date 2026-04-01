<?php
declare(strict_types=1);
?>
<div class="row">
  <div class="col-12 d-flex no-block align-items-center mb-3">
    <h4 class="page-title mb-0">Setores</h4>
    <div class="ms-auto">
      <a href="<?= url('/admin/setores/novo') ?>" class="btn btn-success">Novo Setor</a>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>Secretaria</th>
            <th>Setor</th>
            <th>Ativo</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $s): ?>
            <tr>
              <td><?= e($s['secretaria_name']) ?></td>
              <td><?= e($s['name']) ?></td>
              <td><?= ((int)$s['is_active'] === 1) ? '<span class="badge bg-success">Sim</span>' : '<span class="badge bg-secondary">Não</span>' ?></td>
              <td class="text-end">
                <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#editSetor<?= (int)$s['id'] ?>">Editar</button>
              </td>
            </tr>
            <tr class="collapse" id="editSetor<?= (int)$s['id'] ?>">
              <td colspan="4">
                <form method="post" action="<?= url('/admin/setores/' . (int)$s['id']) ?>" class="row g-2">
                  <?= \App\Core\CSRF::input() ?>
                  <div class="col-md-4">
                    <select class="form-select" name="secretaria_id" required>
                      <?php foreach ($secretarias as $sec): ?>
                        <option value="<?= (int)$sec['id'] ?>" <?= ((int)$sec['id'] === (int)$s['secretaria_id']) ? 'selected' : '' ?>><?= e($sec['name']) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-5">
                    <input class="form-control" name="name" value="<?= e($s['name']) ?>" required />
                  </div>
                  <div class="col-md-2">
                    <select class="form-select" name="is_active">
                      <option value="1" <?= ((int)$s['is_active'] === 1) ? 'selected' : '' ?>>Ativo</option>
                      <option value="0" <?= ((int)$s['is_active'] === 0) ? 'selected' : '' ?>>Inativo</option>
                    </select>
                  </div>
                  <div class="col-md-1 d-grid">
                    <button class="btn btn-primary" type="submit">OK</button>
                  </div>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$items): ?>
            <tr><td colspan="4" class="text-center text-muted">Sem setores.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

