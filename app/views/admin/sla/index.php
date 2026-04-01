<?php
declare(strict_types=1);
?>
<div class="row">
  <div class="col-12 d-flex no-block align-items-center mb-3">
    <h4 class="page-title mb-0">Regras de SLA</h4>
    <div class="ms-auto">
      <a href="<?= url('/admin/sla/novo') ?>" class="btn btn-success">Nova Regra SLA</a>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>Secretaria</th>
            <th>Categoria</th>
            <th>Subcategoria</th>
            <th>Horas</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $s): ?>
            <tr>
              <td><?= e($s['secretaria_name'] ?? '—') ?></td>
              <td><?= e($s['categoria_name'] ?? '—') ?></td>
              <td><?= e($s['subcategoria_name'] ?? '—') ?></td>
              <td><?= (int)$s['hours'] ?></td>
              <td class="text-end">
                <form method="post" action="<?= url('/admin/sla/' . (int)$s['id'] . '/excluir') ?>" onsubmit="return confirm('Excluir regra?')">
                  <?= \App\Core\CSRF::input() ?>
                  <button class="btn btn-sm btn-outline-danger" type="submit">Excluir</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$items): ?>
            <tr><td colspan="5" class="text-center text-muted">Sem regras.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

