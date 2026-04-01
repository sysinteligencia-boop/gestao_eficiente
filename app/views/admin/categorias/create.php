<?php declare(strict_types=1); ?>
<div class="row">
  <div class="col-12 d-flex no-block align-items-center mb-3">
    <h4 class="page-title mb-0">Nova Categoria</h4>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?= url('/admin/categorias') ?>">
      <?= \App\Core\CSRF::input() ?>
      <div class="row g-3">
        <div class="col-md-8">
          <label class="form-label">Nome da categoria</label>
          <input class="form-control" name="name" placeholder="Nome da categoria" required />
        </div>
        <div class="col-md-4">
          <label class="form-label">Status</label>
          <select class="form-select" name="is_active">
            <option value="1" selected>Ativa</option>
            <option value="0">Inativa</option>
          </select>
        </div>
        <div class="col-12 d-flex justify-content-between">
          <a href="<?= url('/admin/categorias') ?>" class="btn btn-secondary">Voltar</a>
          <button type="submit" class="btn btn-success">Criar Categoria</button>
        </div>
      </div>
    </form>
  </div>
</div>
