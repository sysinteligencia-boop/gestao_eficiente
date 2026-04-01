<?php
declare(strict_types=1);
?>
<div class="row">
  <div class="col-12 d-flex no-block align-items-center mb-3">
    <h4 class="page-title mb-0">Subcategorias</h4>
    <div class="ms-auto">
      <a href="<?= url('/admin/subcategorias/novo') ?>" class="btn btn-success">Nova Subcategoria</a>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>Categoria</th>
            <th>Subcategoria</th>
            <th>Ativa</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $s): ?>
            <tr>
              <td><?= e($s['categoria_name']) ?></td>
              <td><?= e($s['name']) ?></td>
              <td><?= ((int)$s['is_active'] === 1) ? '<span class="badge bg-success">Sim</span>' : '<span class="badge bg-secondary">Não</span>' ?></td>
              <td class="text-end">
                <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#editSub<?= (int)$s['id'] ?>">Editar</button>
              </td>
            </tr>
            <tr class="collapse" id="editSub<?= (int)$s['id'] ?>">
              <td colspan="4">
                <form method="post" action="<?= url('/admin/subcategorias/' . (int)$s['id']) ?>" class="row g-2">
                  <?= \App\Core\CSRF::input() ?>
                  <div class="col-md-4">
                    <select class="form-select" name="categoria_id" required>
                      <?php foreach ($categorias as $c): ?>
                        <option value="<?= (int)$c['id'] ?>" <?= ((int)$c['id'] === (int)$s['categoria_id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-5">
                    <input class="form-control" name="name" value="<?= e($s['name']) ?>" required />
                  </div>
                  <div class="col-md-2">
                    <select class="form-select" name="is_active">
                      <option value="1" <?= ((int)$s['is_active'] === 1) ? 'selected' : '' ?>>Ativa</option>
                      <option value="0" <?= ((int)$s['is_active'] === 0) ? 'selected' : '' ?>>Inativa</option>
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
            <tr><td colspan="4" class="text-center text-muted">Sem subcategorias.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

