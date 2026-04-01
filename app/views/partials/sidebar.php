<?php
declare(strict_types=1);

$roleKey = (string)($authUser['role_key'] ?? '');
$isAdmin = $roleKey === 'ADMINISTRADOR';
$isExec = in_array($roleKey, ['ADMINISTRADOR', 'PREFEITO', 'GESTOR'], true);
$isSecretaryPlus = in_array($roleKey, ['ADMINISTRADOR', 'PREFEITO', 'GESTOR', 'SECRETARIO'], true);
?>
<aside class="left-sidebar" data-sidebarbg="skin5">
  <div class="scroll-sidebar">
    <nav class="sidebar-nav">
      <ul id="sidebarnav" class="pt-4">
        <li class="sidebar-item">
          <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?= url('/') ?>" aria-expanded="false">
            <i class="mdi mdi-view-dashboard"></i><span class="hide-menu">Dashboard</span>
          </a>
        </li>

        <li class="sidebar-item">
          <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?= url('/demandas') ?>" aria-expanded="false">
            <i class="mdi mdi-ticket"></i><span class="hide-menu">Demandas</span>
          </a>
        </li>

        <li class="sidebar-item">
          <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?= url('/demandas/nova') ?>" aria-expanded="false">
            <i class="mdi mdi-plus-box"></i><span class="hide-menu">Abrir Chamado</span>
          </a>
        </li>

        <?php if ($isSecretaryPlus): ?>
        <li class="sidebar-item">
          <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?= url('/relatorios/demandas') ?>" aria-expanded="false">
            <i class="mdi mdi-file-chart"></i><span class="hide-menu">Relatórios</span>
          </a>
        </li>
        <?php endif; ?>

        <?php if ($isAdmin): ?>
        <li class="nav-small-cap"><i class="mdi mdi-dots-horizontal"></i><span class="hide-menu">Administração</span></li>

        <li class="sidebar-item">
          <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?= url('/admin/usuarios') ?>" aria-expanded="false">
            <i class="mdi mdi-account-multiple"></i><span class="hide-menu">Usuários</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?= url('/admin/secretarias') ?>" aria-expanded="false">
            <i class="mdi mdi-domain"></i><span class="hide-menu">Secretarias</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?= url('/admin/setores') ?>" aria-expanded="false">
            <i class="mdi mdi-sitemap"></i><span class="hide-menu">Setores</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?= url('/admin/unidades') ?>" aria-expanded="false">
            <i class="mdi mdi-home-map-marker"></i><span class="hide-menu">Unidades</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?= url('/admin/categorias') ?>" aria-expanded="false">
            <i class="mdi mdi-tag-multiple"></i><span class="hide-menu">Categorias</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?= url('/admin/subcategorias') ?>" aria-expanded="false">
            <i class="mdi mdi-tag"></i><span class="hide-menu">Subcategorias</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?= url('/admin/sla') ?>" aria-expanded="false">
            <i class="mdi mdi-timer"></i><span class="hide-menu">SLA</span>
          </a>
        </li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</aside>

