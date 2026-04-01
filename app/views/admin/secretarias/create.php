<?php declare(strict_types=1); ?>
<div class="row">
  <div class="col-12 d-flex no-block align-items-center mb-3">
    <h4 class="page-title mb-0">Nova Secretaria</h4>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?= url('/admin/secretarias') ?>">
      <?= \App\Core\CSRF::input() ?>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Nome da secretaria</label>
          <input class="form-control" name="name" placeholder="Nome da secretaria" required />
        </div>
        <div class="col-md-6">
          <label class="form-label">Secretário (usuário)</label>
          <select class="form-select" name="secretary_user_id">
            <option value="">Nenhum</option>
            <?php foreach ($secretarios as $u): ?>
              <option value="<?= (int)$u['id'] ?>"><?= e($u['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">E-mail</label>
          <input class="form-control" name="email" placeholder="E-mail" />
        </div>
        <div class="col-md-4">
          <label class="form-label">Telefone</label>
          <input class="form-control" name="phone" placeholder="Telefone" />
        </div>
        <div class="col-md-4">
          <label class="form-label">SLA padrão (horas)</label>
          <input class="form-control" type="number" min="1" name="sla_hours_default" value="48" required />
        </div>
        <div class="col-12">
          <label class="form-label">Endereço completo</label>
          <input class="form-control" name="address_full" placeholder="Endereço completo" />
        </div>
        <div class="col-md-6">
          <label class="form-label">Latitude</label>
          <input class="form-control" name="latitude" placeholder="Latitude" />
        </div>
        <div class="col-md-6">
          <label class="form-label">Longitude</label>
          <input class="form-control" name="longitude" placeholder="Longitude" />
        </div>
        <div class="col-12 d-flex justify-content-between">
          <a href="<?= url('/admin/secretarias') ?>" class="btn btn-secondary">Voltar</a>
          <button type="submit" class="btn btn-success">Criar Secretaria</button>
        </div>
      </div>
    </form>
  </div>
</div>
