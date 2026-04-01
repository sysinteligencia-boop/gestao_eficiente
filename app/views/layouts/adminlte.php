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
  <title><?= e((string)config('app.name')) ?> | Gestão Eficiente</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
  <meta name="csrf-token" content="<?= e(\App\Core\CSRF::token()) ?>">
  <meta name="app-base-path" content="<?= e(app_base_path()) ?>">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
  <link rel="stylesheet" href="<?= url('/theme/adminLTE/dist/css/adminlte.min.css') ?>" />

  <style>
    .bg-orange { background-color: #fd7e14 !important; }
    .timeline-card { border-left: 3px solid rgba(0,0,0,.08); padding-left: 12px; padding-top: 6px; padding-bottom: 6px; margin-bottom: 10px; }
    .chat-bubble { border-radius: 12px; padding: 10px 12px; }
    .chat-bubble.me { background: rgba(13,110,253,.12); }
    .chat-bubble.other { background: rgba(25,135,84,.10); }
    .chat-meta { font-size: 12px; opacity: .75; }
    .timeline-date { white-space: nowrap; }
    .preview-img { max-height: 180px; max-width: 100%; border-radius: 8px; }
  </style>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
  <div class="app-wrapper">
    <nav class="app-header navbar navbar-expand bg-body">
      <div class="container-fluid">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
              <i class="bi bi-list"></i>
            </a>
          </li>
          <li class="nav-item d-none d-md-block">
            <a href="<?= url('/') ?>" class="nav-link">Início</a>
          </li>
        </ul>

        <ul class="navbar-nav ms-auto">
          <li class="nav-item dropdown">
            <a class="nav-link" data-bs-toggle="dropdown" href="#">
              <i class="bi bi-bell-fill"></i>
              <span class="navbar-badge badge text-bg-warning" style="display:none;" data-helpdesk="notif-badge">0</span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
              <span class="dropdown-item dropdown-header">Notificações</span>
              <div class="dropdown-divider"></div>
              <div class="px-3 pb-2" data-helpdesk="notif-list">
                <div class="text-muted">Sem notificações.</div>
              </div>
            </div>
          </li>

          <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
              <img
                src="<?= !empty($authUser['photo']) ? url('/public/uploads/avatars/' . e($authUser['photo'])) : url('/theme/adminLTE/dist/assets/img/user2-160x160.jpg') ?>"
                class="user-image rounded-circle shadow"
                alt="User Image"
              />
              <span class="d-none d-md-inline"><?= e($authUser['name'] ?? '') ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
              <li class="user-header bg-primary">
                <img
                  src="<?= !empty($authUser['photo']) ? url('/public/uploads/avatars/' . e($authUser['photo'])) : url('/theme/adminLTE/dist/assets/img/user2-160x160.jpg') ?>"
                  class="rounded-circle shadow"
                  alt="User Image"
                />
                <p>
                  <?= e($authUser['name'] ?? '') ?>
                  <small><?= e($authUser['role_name'] ?? '') ?></small>
                </p>
              </li>
              <li class="user-footer">
                <a href="<?= url('/perfil/editar') ?>" class="btn btn-default btn-flat">Perfil</a>
                <form method="post" action="<?= url('/logout') ?>" style="display:inline;">
                  <?= \App\Core\CSRF::input() ?>
                  <button type="submit" class="btn btn-default btn-flat float-end">Sair</button>
                </form>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>

    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
      <div class="sidebar-brand">
        <a href="<?= url('/') ?>" class="brand-link">
          <img
            src="<?= url('/theme/adminLTE/dist/assets/img/AdminLTELogo.png') ?>"
            alt="Logo"
            class="brand-image opacity-75 shadow"
          />
          <span class="brand-text fw-light"><?= e((string)config('app.name')) ?></span>
        </a>
      </div>

      <div class="sidebar-wrapper">
        <nav class="mt-2">
          <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" data-accordion="false" aria-label="Main navigation">
            <li class="nav-item">
              <a href="<?= url('/') ?>" class="nav-link <?= ((request()->path ?? '/') === '/') ? 'active' : '' ?>">
                <i class="nav-icon bi bi-speedometer"></i>
                <p>Dashboard</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?= url('/demandas') ?>" class="nav-link <?= (str_starts_with((string)(request()->path ?? '/'), '/demandas')) ? 'active' : '' ?>">
                <i class="nav-icon bi bi-list-task"></i>
                <p>Demandas</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?= url('/demandas/nova') ?>" class="nav-link">
                <i class="nav-icon bi bi-plus-circle"></i>
                <p>Abrir Chamado</p>
              </a>
            </li>
            <?php if (in_array(($authUser['role_key'] ?? ''), ['ADMINISTRADOR', 'PREFEITO', 'GESTOR', 'SECRETARIO'], true)): ?>
              <li class="nav-item">
                <a href="<?= url('/demandas/relatorio/pdf') ?>" class="nav-link" target="_blank">
                  <i class="nav-icon bi bi-file-earmark-pdf"></i>
                  <p>Relatório PDF</p>
                </a>
              </li>
            <?php endif; ?>

            <?php if (in_array(($authUser['role_key'] ?? ''), ['ADMINISTRADOR', 'PREFEITO', 'GESTOR', 'SECRETARIO', 'DIRETOR', 'SETOR'], true)): ?>
              <li class="nav-item">
                <a href="<?= url('/relatorios/demandas') ?>" class="nav-link <?= (str_starts_with((string)(request()->path ?? '/'), '/relatorios/demandas')) ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-graph-up"></i>
                  <p>Relatórios</p>
                </a>
              </li>
            <?php endif; ?>

            <?php if (in_array(($authUser['role_key'] ?? ''), ['ADMINISTRADOR', 'PREFEITO', 'GESTOR', 'SECRETARIO'], true)): ?>
              <li class="nav-item">
                <a href="<?= url('/monitoramento/operadores') ?>" class="nav-link <?= (str_starts_with((string)(request()->path ?? '/'), '/monitoramento/operadores')) ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-people-fill"></i>
                  <p>Status dos Operadores</p>
                </a>
              </li>
            <?php endif; ?>
            <?php if (($authUser['role_key'] ?? '') === 'ADMINISTRADOR'): ?>
              <li class="nav-header">Administração</li>
              <li class="nav-item">
                <a href="<?= url('/admin/usuarios') ?>" class="nav-link <?= (str_starts_with((string)(request()->path ?? '/'), '/admin/usuarios')) ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-people"></i>
                  <p>Usuários</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= url('/admin/secretarias') ?>" class="nav-link <?= (str_starts_with((string)(request()->path ?? '/'), '/admin/secretarias')) ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-building"></i>
                  <p>Secretarias</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= url('/admin/setores') ?>" class="nav-link <?= (str_starts_with((string)(request()->path ?? '/'), '/admin/setores')) ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-diagram-3"></i>
                  <p>Setores</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= url('/admin/unidades') ?>" class="nav-link <?= (str_starts_with((string)(request()->path ?? '/'), '/admin/unidades')) ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-geo-alt"></i>
                  <p>Unidades</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= url('/admin/categorias') ?>" class="nav-link <?= (str_starts_with((string)(request()->path ?? '/'), '/admin/categorias')) ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-tags"></i>
                  <p>Categorias</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= url('/admin/subcategorias') ?>" class="nav-link <?= (str_starts_with((string)(request()->path ?? '/'), '/admin/subcategorias')) ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-tag"></i>
                  <p>Subcategorias</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= url('/admin/sla') ?>" class="nav-link <?= (str_starts_with((string)(request()->path ?? '/'), '/admin/sla')) ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-alarm"></i>
                  <p>SLA</p>
                </a>
              </li>
            <?php endif; ?>
          </ul>
        </nav>
      </div>
    </aside>

    <main class="app-main">
      <div class="app-content-header">
        <div class="container-fluid">
          <div class="row">
            <div class="col-sm-6">
              <h1 class="mb-0"><?= e($pageTitle ?? 'Gestão Eficiente') ?></h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-end">
                <li class="breadcrumb-item"><a href="<?= url('/') ?>">Início</a></li>
                <?php if (!empty($breadcrumb)): ?>
                  <?php foreach ($breadcrumb as $label => $url): ?>
                    <?php if (is_numeric($label)): ?>
                      <li class="breadcrumb-item active"><?= e($url) ?></li>
                    <?php else: ?>
                      <li class="breadcrumb-item"><a href="<?= e($url) ?>"><?= e($label) ?></a></li>
                    <?php endif; ?>
                  <?php endforeach; ?>
                <?php else: ?>
                  <li class="breadcrumb-item active">Dashboard</li>
                <?php endif; ?>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <div class="app-content">
        <div class="container-fluid">
          <?php require BASE_PATH . '/app/views/partials/flash.php'; ?>
          <?= $content ?>
        </div>
      </div>
    </main>

    <footer class="app-footer">
      <div class="float-end d-none d-sm-inline">Desenvolvido com AdminLTE</div>
      <strong>
        <span>Copyright &copy; <?= date('Y') ?> <?= e((string)config('app.name')) ?>.</span> Todos os direitos reservados.
      </strong>
    </footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script src="<?= url('/theme/adminLTE/dist/js/adminlte.min.js') ?>"></script>
  <script src="<?= url('/public/assets/helpdesk.js') ?>"></script>
</body>
</html>
