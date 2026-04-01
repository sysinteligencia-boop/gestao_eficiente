<?php
declare(strict_types=1);
?>
<form method="post" action="<?= url('/login') ?>">
  <?= \App\Core\CSRF::input() ?>
  <div class="text-center mb-4">
    <img src="<?= url('/theme/logo.svg') ?>" alt="Prefeitura" style="max-height: 80px; max-width: 100%;">
  </div>
  <div class="input-group mb-3">
    <input type="email" class="form-control" placeholder="E-mail" name="email" required autofocus>
    <div class="input-group-append">
      <div class="input-group-text">
        <span class="bi bi-envelope"></span>
      </div>
    </div>
  </div>
  <div class="input-group mb-3">
    <input type="password" class="form-control" placeholder="Senha" name="password" required>
    <div class="input-group-append">
      <div class="input-group-text">
        <span class="bi bi-lock-fill"></span>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-12">
      <button type="submit" class="btn btn-primary btn-block">Entrar</button>
    </div>
  </div>
</form>

