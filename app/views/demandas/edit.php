<?php
declare(strict_types=1);
?>

<div class="row">
  <div class="col-12 d-flex no-block align-items-center mb-3">
    <h4 class="page-title mb-0">Editar Chamado <?= e($demanda['code'] ?? '') ?></h4>
    <div class="ms-auto text-end">
      <a class="btn btn-outline-secondary" href="<?= url('/demandas/' . (int)$demanda['id']) ?>">Voltar</a>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?= url('/demandas/' . (int)$demanda['id'] . '/editar') ?>">
      <?= \App\Core\CSRF::input() ?>
      <div class="row g-3">
        <div class="col-12">
          <label class="form-label">Título</label>
          <input class="form-control" name="title" value="<?= e((string)($demanda['title'] ?? '')) ?>" required />
        </div>

        <div class="col-12">
          <label class="form-label">Descrição</label>
          <textarea class="form-control" name="description" rows="6" required><?= e((string)($demanda['description'] ?? '')) ?></textarea>
        </div>

        <div class="col-12 d-flex justify-content-end">
          <button class="btn btn-primary" type="submit">Salvar alterações</button>
        </div>
      </div>
    </form>
  </div>
</div>
