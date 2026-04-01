<?php
declare(strict_types=1);
?>
<div class="row">
  <div class="col-12 d-flex no-block align-items-center mb-3">
    <h4 class="page-title mb-0">Categorias</h4>
    <div class="ms-auto">
      <a href="<?= url('/admin/categorias/novo') ?>" class="btn btn-success">Nova Categoria</a>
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
            <th>Ativa</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $c): ?>
            <tr>
              <td><?= e($c['name']) ?></td>
              <td><?= ((int)$c['is_active'] === 1) ? '<span class="badge bg-success">Sim</span>' : '<span class="badge bg-secondary">Não</span>' ?></td>
              <td class="text-end">
                <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#editCat<?= (int)$c['id'] ?>">Editar</button>
              </td>
            </tr>
            <tr class="collapse" id="editCat<?= (int)$c['id'] ?>">
              <td colspan="3">
                <form method="post" action="<?= url('/admin/categorias/' . (int)$c['id']) ?>" class="row g-2">
                  <?= \App\Core\CSRF::input() ?>
                  <div class="col-md-9">
                    <input class="form-control" name="name" value="<?= e($c['name']) ?>" required />
                  </div>
                  <div class="col-md-2">
                    <select class="form-select" name="is_active">
                      <option value="1" <?= ((int)$c['is_active'] === 1) ? 'selected' : '' ?>>Ativa</option>
                      <option value="0" <?= ((int)$c['is_active'] === 0) ? 'selected' : '' ?>>Inativa</option>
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
            <tr><td colspan="3" class="text-center text-muted">Sem categorias.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

