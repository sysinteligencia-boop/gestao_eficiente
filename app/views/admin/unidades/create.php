<?php declare(strict_types=1); ?>
<div class="row">
  <div class="col-12 d-flex no-block align-items-center mb-3">
    <h4 class="page-title mb-0">Nova Unidade</h4>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?= url('/admin/unidades') ?>">
      <?= \App\Core\CSRF::input() ?>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Secretaria</label>
          <select class="form-select" name="secretaria_id">
            <option value="">Nenhuma</option>
            <?php foreach ($secretarias as $s): ?>
              <option value="<?= (int)$s['id'] ?>"><?= e($s['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Setor</label>
          <select class="form-select" name="setor_id">
            <option value="">Nenhum</option>
            <?php foreach ($setores as $s): ?>
              <option value="<?= (int)$s['id'] ?>"><?= e($s['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Nome da unidade</label>
          <input class="form-control" name="name" placeholder="Nome da unidade" required />
        </div>
        <div class="col-md-6">
          <label class="form-label">Tipo</label>
          <input class="form-control" name="type" placeholder="Tipo (ex: Escola, Posto, etc.)" />
        </div>
        <div class="col-12 d-flex justify-content-between">
          <a href="<?= url('/admin/unidades') ?>" class="btn btn-secondary">Voltar</a>
          <button type="submit" class="btn btn-success">Criar Unidade</button>
        </div>
      </div>
    </form>
  </div>
</div>
