<?php
declare(strict_types=1);
/**
 * Sistema: Gestão Eficiente
 * Arquivo: layout.php
 * Tipo: Layout Principal (Master Page)
 * Autor: Mauricio Maciel Vaz Cavalcante Machado
 * E-mail: sysinteligencia@gmail.com
 * Data: 26/03/2026
 * Versão: 1.0
 * Licença: Uso interno / Proprietário
 * Descrição: Template base responsável pela estrutura visual do sistema
 */
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title><?= e((string)config('app.name')) ?> | Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
  <meta name="csrf-token" content="<?= e(\App\Core\CSRF::token()) ?>">
  <meta name="app-base-path" content="<?= e(app_base_path()) ?>">

  <!-- Fontes -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" crossorigin="anonymous" />

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />

  <!-- AdminLTE CSS -->
  <link rel="stylesheet" href="<?= url('/theme/adminLTE/dist/css/adminlte.css') ?>">

  <style>
    .login-page {
      background: #2f0370;
    }
    .login-box {
      width: 360px;
      margin: 7% auto;
    }
    @media (max-width: 576px) {
      .login-box {
        width: 90%;
        margin: 5% auto;
      }
    }
  </style>
</head>
<body class="hold-transition login-page">
  <div class="login-box">
    <div class="login-logo">
      <a href="<?= url('/') ?>">
        <b><?= e((string)config('app.name')) ?></b>
      </a>
    </div>

    <div class="card">
      <div class="card-body login-card-body">
        <p class="login-box-msg">Faça login para iniciar sua sessão</p>

        <?php if (isset($_SESSION['flash']['danger'])): ?>
          <div class="alert alert-danger">
            <?= e($_SESSION['flash']['danger']) ?>
            <?php unset($_SESSION['flash']['danger']); ?>
          </div>
        <?php endif; ?>

        <?= $content ?>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= url('/theme/adminLTE/dist/js/adminlte.js') ?>"></script>
</body>
</html>
