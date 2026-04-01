<?php declare(strict_types=1); ?>
<div class="row">
  <div class="col-12 d-flex no-block align-items-center mb-3">
    <h4 class="page-title mb-0">Nova Regra de SLA</h4>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?= url('/admin/sla') ?>">
      <?= \App\Core\CSRF::input() ?>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Secretaria (opcional)</label>
          <select class="form-select" name="secretaria_id">
            <option value="">Todas</option>
            <?php foreach ($secretarias as $s): ?>
              <option value="<?= (int)$s['id'] ?>"><?= e($s['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Categoria (opcional)</label>
          <select class="form-select" name="categoria_id">
            <option value="">Todas</option>
            <?php foreach ($categorias as $c): ?>
              <option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Subcategoria (opcional)</label>
          <select class="form-select" name="subcategoria_id">
            <option value="">Todas</option>
            <?php foreach ($subcategorias as $sc): ?>
              <option value="<?= (int)$sc['id'] ?>"><?= e($sc['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">SLA (horas)</label>
          <input class="form-control" type="number" min="1" name="hours" placeholder="SLA em horas" required />
        </div>
        <div class="col-12 d-flex justify-content-between">
          <a href="<?= url('/admin/sla') ?>" class="btn btn-secondary">Voltar</a>
          <button type="submit" class="btn btn-success">Criar Regra SLA</button>
        </div>
      </div>
    </form>
  </div>
</div>
