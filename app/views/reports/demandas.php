<?php
declare(strict_types=1);
?>
<div class="row">
  <div class="col-12 d-flex no-block align-items-center mb-3">
    <h4 class="page-title mb-0">Relatório de Demandas</h4>
    <div class="ms-auto text-end">
      <a class="btn btn-outline-primary" href="<?= url('/relatorios/demandas?format=csv') ?>">CSV</a>
      <a class="btn btn-outline-primary" href="<?= url('/relatorios/demandas?format=xls') ?>">Excel</a>
      <a class="btn btn-outline-danger" href="<?= url('/relatorios/demandas?format=pdf') ?>">PDF</a>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>Código</th>
            <th>Título</th>
            <th>Status</th>
            <th>Prioridade</th>
            <th>SLA</th>
            <th>Secretaria</th>
            <th>Técnico</th>
            <th>Criado em</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $d): ?>
            <tr>
              <td><?= e($d['code']) ?></td>
              <td><?= e($d['title']) ?></td>
              <td><?= e($d['status']) ?></td>
              <td><?= e($d['priority']) ?></td>
              <td><?= e($d['sla_status']) ?></td>
              <td><?= e($d['secretaria_name']) ?></td>
              <td><?= e($d['technician_name']) ?></td>
              <td><?= e(dt_br($d['created_at'])) ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$items): ?>
            <tr><td colspan="8" class="text-center text-muted">Sem dados.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
