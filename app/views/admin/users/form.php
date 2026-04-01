<?php
declare(strict_types=1);

$isEdit = ($mode ?? 'create') === 'edit';
?>
<div class="row">
  <div class="col-12 d-flex no-block align-items-center mb-3">
    <h4 class="page-title mb-0"><?= $isEdit ? 'Editar Usuário' : 'Novo Usuário' ?></h4>
    <div class="ms-auto text-end">
      <a class="btn btn-outline-secondary" href="<?= url('/admin/usuarios') ?>">Voltar</a>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?= $isEdit ? url('/admin/usuarios/' . (int)$user['id']) : url('/admin/usuarios') ?>">
      <?= \App\Core\CSRF::input() ?>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Nome</label>
          <input class="form-control" name="name" value="<?= e($user['name'] ?? '') ?>" required />
        </div>
        <div class="col-md-4">
          <label class="form-label">E-mail</label>
          <input class="form-control" name="email" value="<?= e($user['email'] ?? '') ?>" required />
        </div>
        <div class="col-md-4">
          <label class="form-label">Perfil</label>
          <select class="form-select" name="role_id" required>
            <option value="">Selecione</option>
            <?php foreach ($roles as $r): ?>
              <option value="<?= (int)$r['id'] ?>" <?= ((string)($user['role_id'] ?? '') === (string)$r['id']) ? 'selected' : '' ?>><?= e($r['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Telefone</label>
          <input class="form-control" name="phone" value="<?= e($user['phone'] ?? '') ?>" />
        </div>
        <div class="col-md-8">
          <label class="form-label">Endereço completo</label>
          <input class="form-control" name="address_full" value="<?= e($user['address_full'] ?? '') ?>" />
        </div>
        <div class="col-md-6">
          <label class="form-label">Função (cargo)</label>
          <input class="form-control" name="job_title" value="<?= e($user['job_title'] ?? '') ?>" placeholder="Ex.: Secretário de Educação, Diretor Escolar..." />
        </div>

        <div class="col-md-4">
          <label class="form-label">Secretaria</label>
          <select class="form-select" name="secretaria_id">
            <option value="">—</option>
            <?php foreach ($secretarias as $s): ?>
              <option value="<?= (int)$s['id'] ?>" <?= ((string)($user['secretaria_id'] ?? '') === (string)$s['id']) ? 'selected' : '' ?>><?= e($s['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Setor</label>
          <select class="form-select" name="setor_id">
            <option value="">—</option>
            <?php foreach ($setores as $s): ?>
              <option value="<?= (int)$s['id'] ?>" <?= ((string)($user['setor_id'] ?? '') === (string)$s['id']) ? 'selected' : '' ?>><?= e($s['secretaria_name'] . ' / ' . $s['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Unidade</label>
          <select class="form-select" name="unidade_id">
            <option value="">—</option>
            <?php foreach ($unidades as $u): ?>
              <option value="<?= (int)$u['id'] ?>" <?= ((string)($user['unidade_id'] ?? '') === (string)$u['id']) ? 'selected' : '' ?>><?= e($u['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label">Ativo</label>
          <select class="form-select" name="is_active">
            <option value="1" <?= ((int)($user['is_active'] ?? 1) === 1) ? 'selected' : '' ?>>Sim</option>
            <option value="0" <?= ((int)($user['is_active'] ?? 1) === 0) ? 'selected' : '' ?>>Não</option>
          </select>
        </div>

        <?php if (!$isEdit): ?>
          <div class="col-md-3">
            <label class="form-label">Senha</label>
            <input class="form-control" type="password" name="password" required />
          </div>
        <?php endif; ?>

        <div class="col-12 d-flex justify-content-end">
          <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Salvar' : 'Criar' ?></button>
        </div>
      </div>
    </form>

    <?php if ($isEdit): ?>
      <hr />
      <form method="post" action="<?= url('/admin/usuarios/' . (int)$user['id'] . '/senha') ?>" class="row g-3">
        <?= \App\Core\CSRF::input() ?>
        <div class="col-md-4">
          <label class="form-label">Nova senha</label>
          <input class="form-control" type="password" name="password" required />
        </div>
        <div class="col-12">
          <button class="btn btn-outline-danger" type="submit">Atualizar senha</button>
        </div>
      </form>
    <?php endif; ?>
  </div>
</div>
