<?php declare(strict_types=1); ?>
<div class="row">
  <div class="col-12 d-flex no-block align-items-center mb-3">
    <h4 class="page-title mb-0">Novo Setor</h4>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?= url('/admin/setores') ?>">
      <?= \App\Core\CSRF::input() ?>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Secretaria</label>
          <select class="form-select" name="secretaria_id" required>
            <option value="">Selecione</option>
            <?php foreach ($secretarias as $s): ?>
              <option value="<?= (int)$s['id'] ?>"><?= e($s['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Nome do setor</label>
          <input class="form-control" name="name" placeholder="Nome do setor" required />
        </div>
        <div class="col-md-6">
          <label class="form-label">Responsável (Diretor/Setor/Técnico)</label>
          <select class="form-select" name="responsible_user_id">
            <option value="">Nenhum</option>
            <?php foreach ($users as $u): ?>
              <option value="<?= (int)$u['id'] ?>"><?= e($u['name']) ?> (<?= e($u['role_key']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">E-mail</label>
          <input class="form-control" name="email" placeholder="E-mail" />
        </div>
        <div class="col-md-6">
          <label class="form-label">Telefone</label>
          <input class="form-control" name="phone" placeholder="Telefone" />
        </div>
        <div class="col-md-6">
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
          <a href="<?= url('/admin/setores') ?>" class="btn btn-secondary">Voltar</a>
          <button type="submit" class="btn btn-success">Criar Setor</button>
        </div>
      </div>
    </form>
  </div>
</div>
