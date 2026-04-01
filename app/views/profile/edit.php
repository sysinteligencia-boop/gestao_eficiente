<?php
declare(strict_types=1);
?>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Editar Dados Pessoais</h3>
        <div class="card-tools">
          <a href="<?= url('/') ?>" class="btn btn-default btn-sm">
            <i class="bi bi-arrow-left"></i> Voltar
          </a>
        </div>
      </div>
      <div class="card-body">
        <form class="row g-3" method="post" enctype="multipart/form-data" action="<?= url('/perfil/atualizar') ?>">
          <?= \App\Core\CSRF::input() ?>

          <div class="col-md-4 text-center">
            <label class="form-label">Foto</label>
            <div>
              <img id="avatar-preview" src="<?= !empty($user['photo']) ? url('/public/uploads/avatars/' . e($user['photo'])) : url('/theme/adminLTE/dist/assets/img/user2-160x160.jpg') ?>" alt="Foto" class="rounded-circle" width="120" height="120" style="object-fit: cover; border: 3px solid #f2f2f2;">
            </div>
            <input type="file" name="photo" id="photo" class="form-control mt-2" accept="image/*" onchange="document.getElementById('avatar-preview').src = URL.createObjectURL(event.target.files[0])">
            <small class="form-text">JPG, PNG ou GIF. Máx 2MB.</small>
          </div>

          <div class="col-md-8">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Nome</label>
                <input type="text" class="form-control" name="name" value="<?= e($user['name'] ?? '') ?>" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">E-mail</label>
                <input type="email" class="form-control" name="email" value="<?= e($user['email'] ?? '') ?>" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Telefone</label>
                <input type="text" class="form-control" name="phone" value="<?= e($user['phone'] ?? '') ?>" placeholder="(00) 00000-0000">
              </div>
              <div class="col-md-6">
                <label class="form-label">Papel</label>
                <input type="text" class="form-control" value="<?= e($user['role_name'] ?? '') ?>" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label">Nova Senha (opcional)</label>
                <input type="password" class="form-control" name="password" placeholder="Deixe em branco para não alterar">
              </div>
              <div class="col-md-6">
                <label class="form-label">Confirmar Nova Senha</label>
                <input type="password" class="form-control" name="password_confirm" placeholder="Confirme a nova senha">
              </div>
            </div>
          </div>

          <div class="col-12 d-flex justify-content-end">
            <button class="btn btn-success" type="submit">Salvar Alterações</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
