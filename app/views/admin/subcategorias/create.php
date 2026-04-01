<?php declare(strict_types=1); ?>
<div class="row">
  <div class="col-12 d-flex no-block align-items-center mb-3">
    <h4 class="page-title mb-0">Nova Subcategoria</h4>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?= url('/admin/subcategorias') ?>">
      <?= \App\Core\CSRF::input() ?>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Categoria</label>
          <select class="form-select" name="categoria_id" required>
            <option value="">Selecione</option>
            <?php foreach ($categorias as $c): ?>
              <option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Nome da subcategoria</label>
          <input class="form-control" name="name" placeholder="Nome da subcategoria" required />
        </div>
        <div class="col-12 d-flex justify-content-between">
          <a href="<?= url('/admin/subcategorias') ?>" class="btn btn-secondary">Voltar</a>
          <button type="submit" class="btn btn-success">Criar Subcategoria</button>
        </div>
      </div>
    </form>
  </div>
</div>
