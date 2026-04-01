<?php
declare(strict_types=1);
?>
<header class="topbar" data-navbarbg="skin5">
  <nav class="navbar top-navbar navbar-expand-md navbar-dark">
    <div class="navbar-header" data-logobg="skin5">
      <a class="navbar-brand" href="<?= url('/') ?>">
        <b class="logo-icon ps-2">
          <img src="<?= url('/modelo%20de%20layout/assets/images/logo-icon.png') ?>" alt="logo" class="light-logo" width="25" />
        </b>
        <span class="logo-text ms-2">
          <img src="<?= url('/modelo%20de%20layout/assets/images/logo-text.png') ?>" alt="logo" class="light-logo" />
        </span>
      </a>
      <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)"><i class="ti-menu ti-close"></i></a>
    </div>
    <div class="navbar-collapse collapse" id="navbarSupportedContent" data-navbarbg="skin5">
      <ul class="navbar-nav float-start me-auto">
        <li class="nav-item d-none d-lg-block">
          <a class="nav-link sidebartoggler waves-effect waves-light" href="javascript:void(0)" data-sidebartype="mini-sidebar">
            <i class="mdi mdi-menu font-24"></i>
          </a>
        </li>
      </ul>
      <ul class="navbar-nav float-end">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-helpdesk="notif-toggle">
            <i class="mdi mdi-bell font-24"></i>
            <span class="badge bg-danger" style="display:none; position:relative; top:-10px; left:-8px;" data-helpdesk="notif-badge">0</span>
          </a>
          <div class="dropdown-menu dropdown-menu-end" style="min-width: 320px;">
            <h6 class="dropdown-header">Notificações</h6>
            <div class="px-3 pb-2" data-helpdesk="notif-list">
              <div class="text-muted">Sem notificações.</div>
            </div>
          </div>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark pro-pic" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <img src="<?= url('/modelo%20de%20layout/assets/images/users/profile.png') ?>" alt="user" class="rounded-circle" width="31" />
          </a>
          <div class="dropdown-menu dropdown-menu-end user-dd animated">
            <div class="d-flex no-block align-items-center p-3 bg-dark text-white mb-2">
              <div class="ms-2">
                <h6 class="mb-0"><?= e($authUser['name'] ?? '') ?></h6>
                <span class="text-muted"><?= e($authUser['role_name'] ?? '') ?></span>
              </div>
            </div>
            <a class="dropdown-item" href="<?= url('/perfil/editar') ?>"><i class="mdi mdi-account me-1"></i> Meu Perfil</a>
            <div class="dropdown-divider"></div>
            <form method="post" action="<?= url('/logout') ?>" class="px-3 pb-2">
              <?= \App\Core\CSRF::input() ?>
              <button class="btn btn-danger w-100" type="submit">Sair</button>
            </form>
          </div>
        </li>
      </ul>
    </div>
  </nav>
</header>
