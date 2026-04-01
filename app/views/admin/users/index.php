<?php
declare(strict_types=1);
?>
<div class="row">
  <div class="col-12 d-flex no-block align-items-center mb-3">
    <h4 class="page-title mb-0">Usuários</h4>
    <div class="ms-auto text-end">
      <a class="btn btn-success" href="<?= url('/admin/usuarios/novo') ?>">Novo usuário</a>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Perfil</th>
            <th>Secretaria</th>
            <th>Setor</th>
            <th>Telefone</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $u): ?>
            <tr>
              <td><?= e($u['name']) ?></td>
              <td><?= e($u['email']) ?></td>
              <td><?= e($u['role_name']) ?></td>
              <td><?= e($u['secretaria_name'] ?? '—') ?></td>
              <td><?= e($u['setor_name'] ?? '—') ?></td>
              <td><?= e($u['phone'] ?? '—') ?></td>
              <td>
                <?php if ((int)$u['is_active'] === 1): ?>
                  <span class="badge bg-success">Ativo</span>
                <?php else: ?>
                  <span class="badge bg-secondary">Inativo</span>
                <?php endif; ?>
              </td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-primary" href="<?= url('/admin/usuarios/' . (int)$u['id'] . '/editar') ?>">Editar</a>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$items): ?>
            <tr><td colspan="8" class="text-center text-muted">Sem usuários.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
