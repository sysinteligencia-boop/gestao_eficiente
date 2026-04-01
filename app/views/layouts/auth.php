<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html dir="ltr" lang="pt-br">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="<?= e(\App\Core\CSRF::token()) ?>">
    <meta name="app-base-path" content="<?= e(app_base_path()) ?>">
    <title><?= e((string)config('app.name')) ?> - Login</title>
    <link rel="icon" type="image/png" sizes="16x16" href="<?= url('/modelo%20de%20layout/assets/images/favicon.png') ?>" />
    <link href="<?= url('/modelo%20de%20layout/dist/css/style.min.css') ?>" rel="stylesheet" />
  </head>
  <body>
    <div class="main-wrapper">
      <div class="preloader">
        <div class="lds-ripple">
          <div class="lds-pos"></div>
          <div class="lds-pos"></div>
        </div>
      </div>
      <div class="auth-wrapper d-flex no-block justify-content-center align-items-center bg-dark">
        <div class="auth-box bg-dark border-top border-secondary">
          <?php require BASE_PATH . '/app/views/partials/flash.php'; ?>
          <?= $content ?>
        </div>
      </div>
    </div>
    <script src="<?= url('/modelo%20de%20layout/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') ?>"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        var p = document.querySelector('.preloader');
        if (p) p.style.display = 'none';
      });
    </script>
  </body>
</html>
