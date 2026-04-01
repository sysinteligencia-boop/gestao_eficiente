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
    <title><?= e((string)config('app.name')) ?></title>
    <link rel="icon" type="image/png" sizes="16x16" href="<?= url('/modelo%20de%20layout/assets/images/favicon.png') ?>" />
    <link href="<?= url('/modelo%20de%20layout/dist/css/style.min.css') ?>" rel="stylesheet" />
    <style>
      .bg-orange { background-color: #fd7e14 !important; }
      .timeline-card { border-left: 3px solid rgba(0,0,0,.08); padding-left: 12px; margin-bottom: 10px; }
      .chat-bubble { border-radius: 12px; padding: 10px 12px; }
      .chat-bubble.me { background: rgba(13,110,253,.12); }
      .chat-bubble.other { background: rgba(25,135,84,.10); }
      .chat-meta { font-size: 12px; opacity: .75; }
      .preview-img { max-height: 180px; max-width: 100%; border-radius: 8px; }

      /* Garantir que o ícone de notificações apareça */
      .navbar-nav .nav-link .mdi-bell { display: inline-block !important; }
      .navbar-nav .nav-link .badge { display: inline-block !important; }

      /* Responsividade: menu recolhível em mobile */
      @media (max-width: 768px) {
        .left-sidebar {
          position: fixed;
          top: 0;
          left: 0;
          width: 250px;
          height: 100vh;
          z-index: 1000;
          transform: translateX(-100%);
          transition: transform 0.3s;
          background: #2c3e50;
        }
        .left-sidebar.show {
          transform: translateX(0);
        }
        .page-wrapper {
          margin-left: 0 !important;
        }
        .navbar-brand .logo-text {
          display: none;
        }
        .overlay {
          position: fixed;
          top: 0;
          left: 0;
          width: 100%;
          height: 100%;
          background: rgba(0,0,0,0.5);
          z-index: 999;
          display: none;
        }
        .overlay.show {
          display: block;
        }
      }
    </style>
  </head>
  <body>
    <div class="preloader">
      <div class="lds-ripple">
        <div class="lds-pos"></div>
        <div class="lds-pos"></div>
      </div>
    </div>

    <div id="main-wrapper" data-layout="vertical" data-navbarbg="skin5" data-sidebartype="full" data-sidebar-position="absolute" data-header-position="absolute" data-boxed-layout="full">
      <div class="overlay" id="mobile-overlay"></div>
      <?php require BASE_PATH . '/app/views/partials/topbar.php'; ?>
      <?php require BASE_PATH . '/app/views/partials/sidebar.php'; ?>

      <div class="page-wrapper">
        <div class="container-fluid">
          <?php require BASE_PATH . '/app/views/partials/flash.php'; ?>
          <?= $content ?>
        </div>
      </div>
    </div>

    <script src="<?= url('/modelo%20de%20layout/assets/libs/jquery/dist/jquery.min.js') ?>"></script>
    <script src="<?= url('/modelo%20de%20layout/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= url('/modelo%20de%20layout/dist/js/sidebarmenu.js') ?>"></script>
    <script src="<?= url('/modelo%20de%20layout/dist/js/app-style-switcher.js') ?>"></script>
    <script src="<?= url('/modelo%20de%20layout/dist/js/waves.js') ?>"></script>
    <script src="<?= url('/modelo%20de%20layout/dist/js/custom.min.js') ?>"></script>
    <script src="<?= url('/public/assets/helpdesk.js') ?>"></script>
    <script>
      // Garantir que o menu mobile seja recolhível
      $(document).ready(function() {
        $('.nav-toggler').on('click', function(e) {
          e.preventDefault();
          $('.left-sidebar').toggleClass('show');
          $('#mobile-overlay').toggleClass('show');
        });

        // Fechar menu ao clicar no overlay (mobile)
        $('#mobile-overlay').on('click', function() {
          $('.left-sidebar').removeClass('show');
          $(this).removeClass('show');
        });

        // Fechar menu ao redimensionar para desktop
        $(window).on('resize', function() {
          if ($(window).width() > 768) {
            $('.left-sidebar').removeClass('show');
            $('#mobile-overlay').removeClass('show');
          }
        });

        // Garantir que o dropdown de notificações apareça
        $('[data-helpdesk="notif-toggle"]').on('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          $(this).next('.dropdown-menu').toggle();
        });

        // Fechar dropdown de notificações ao clicar fora
        $(document).on('click', function(e) {
          if (!$(e.target).closest('[data-helpdesk="notif-toggle"], .dropdown-menu').length) {
            $('.dropdown-menu').hide();
          }
        });

        // Garantir que dropdowns do Bootstrap funcionem
        $('.dropdown-toggle').dropdown();
      });
    </script>
  </body>
</html>
