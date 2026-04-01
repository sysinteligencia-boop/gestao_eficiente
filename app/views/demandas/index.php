<?php
declare(strict_types=1);

$priorityMap = $priorities;

$pagination = $pagination ?? ['page' => 1, 'per_page' => 10, 'total' => 0, 'total_pages' => 1];
$currentPage = (int)($pagination['page'] ?? 1);
$totalPages = (int)($pagination['total_pages'] ?? 1);
$currentPage = max(1, min($currentPage, max(1, $totalPages)));

$baseQuery = $filters ?? [];
unset($baseQuery['page']);
if (!isset($baseQuery['per_page'])) {
  $baseQuery['per_page'] = (int)($pagination['per_page'] ?? 10);
}

$pageUrl = function (int $page) use ($baseQuery): string {
  $q = $baseQuery;
  $q['page'] = max(1, $page);
  return url('/demandas') . '?' . http_build_query($q);
};
?>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Listagem de Demandas</h3>
        <div class="card-tools">
          <a href="<?= url('/demandas/nova') ?>" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle"></i> Nova Demanda
          </a>
          <a href="<?= url('/demandas/relatorio/pdf') ?>?<?= http_build_query($filters) ?>" class="btn btn-primary btn-sm" target="_blank">
            <i class="bi bi-file-earmark-pdf"></i> Relatório PDF
          </a>
          <button class="btn btn-secondary btn-sm" onclick="window.print()">
            <i class="bi bi-printer"></i> Imprimir
          </button>
        </div>
      </div>
      <div class="card-body">
            <form class="row g-3 mb-3" method="get" action="<?= url('/demandas') ?>">
              <div class="col-md-4">
                <input class="form-control" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="Buscar por código, título ou descrição" />
              </div>
              <div class="col-md-2">
                <select class="form-select" name="status">
                  <option value="">Status</option>
                  <?php foreach ($statuses as $k => $label): ?>
                    <option value="<?= e($k) ?>" <?= (($filters['status'] ?? '') === $k) ? 'selected' : '' ?>><?= e($label) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
      <div class="col-md-2">
                <select class="form-select" name="prioridade">
                  <option value="">Prioridade</option>
                  <?php foreach ($priorities as $k => $p): ?>
                    <option value="<?= e($k) ?>" <?= (($filters['prioridade'] ?? '') === $k) ? 'selected' : '' ?>><?= e($p['label']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-2">
                <select class="form-select" name="secretaria_id">
                  <option value="">Secretaria</option>
                  <?php foreach ($secretarias as $s): ?>
                    <option value="<?= (int)$s['id'] ?>" <?= (($filters['secretaria_id'] ?? '') === (string)$s['id']) ? 'selected' : '' ?>><?= e($s['name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-1">
                <select class="form-select" name="per_page">
                  <?php $pp = (string)($filters['per_page'] ?? (string)($pagination['per_page'] ?? 10)); ?>
                  <option value="10" <?= ($pp === '10') ? 'selected' : '' ?>>10</option>
                  <option value="20" <?= ($pp === '20') ? 'selected' : '' ?>>20</option>
                  <option value="50" <?= ($pp === '50') ? 'selected' : '' ?>>50</option>
                  <option value="100" <?= ($pp === '100') ? 'selected' : '' ?>>100</option>
                </select>
              </div>
              <div class="col-md-2">
                <button class="btn btn-primary" type="submit">Filtrar</button>
              </div>
            </form>

            <div class="table-responsive">
              <table class="table table-striped table-hover align-middle">
                <thead>
                  <tr>
                    <th>Código</th>
                    <th>Título</th>
                    <th>Secretaria</th>
                    <th>Categoria</th>
                    <th>Status</th>
                    <th>Prioridade</th>
                    <th>SLA</th>
                    <th>Criado em</th>
                    <th></th>
                  </tr>
                </thead>
        <tbody>
          <?php foreach ($items as $d): ?>
            <tr>
              <td><a href="<?= url('/demandas/' . (int)$d['id']) ?>"><?= e($d['code']) ?></a></td>
              <td><?= e($d['title']) ?></td>
              <td><?= e($d['secretaria_name'] ?? '—') ?></td>
              <td><?= e(trim(((string)($d['categoria_name'] ?? '')) . ((string)($d['subcategoria_name'] ?? '') !== '' ? (' / ' . (string)$d['subcategoria_name']) : '')) ?: '—') ?></td>
              <td><span class="badge bg-info text-dark"><?= e($statuses[$d['status']] ?? $d['status']) ?></span></td>
              <td>
                <?php $p = $priorityMap[$d['priority']] ?? $priorityMap['SEM']; ?>
                <span class="badge <?= e($p['badge']) ?>"><?= e($p['label']) ?></span>
              </td>
              <td>
                <?php
                  $sla = (string)($d['sla_status'] ?? 'SEM_SLA');
                  $slaBadge = 'bg-secondary';
                  if ($sla === 'NO_PRAZO') $slaBadge = 'bg-success';
                  if ($sla === 'EM_RISCO') $slaBadge = 'bg-warning text-dark';
                  if ($sla === 'ATRASADO') $slaBadge = 'bg-danger';
                ?>
                <span class="badge <?= e($slaBadge) ?>"><?= e($sla) ?></span>
              </td>
              <td><?= e(dt_br($d['created_at'])) ?></td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-primary" href="<?= url('/demandas/' . (int)$d['id']) ?>">Abrir</a>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$items): ?>
            <tr><td colspan="9" class="text-center text-muted">Nenhuma demanda encontrada.</td></tr>
          <?php endif; ?>
        </tbody>
              </table>
            </div>
          </div>

          <?php if ($totalPages > 1): ?>
            <div class="card-footer clearfix">
              <ul class="pagination pagination-sm m-0 float-end">
                <li class="page-item <?= ($currentPage <= 1) ? 'disabled' : '' ?>">
                  <a class="page-link" href="<?= e($pageUrl($currentPage - 1)) ?>" tabindex="-1" aria-disabled="<?= ($currentPage <= 1) ? 'true' : 'false' ?>">&laquo;</a>
                </li>

                <?php
                  $start = max(1, $currentPage - 2);
                  $end = min($totalPages, $currentPage + 2);
                  if ($start > 1) {
                    $start = max(1, $end - 4);
                  }
                  if ($end < $totalPages) {
                    $end = min($totalPages, $start + 4);
                  }
                ?>

                <?php if ($start > 1): ?>
                  <li class="page-item"><a class="page-link" href="<?= e($pageUrl(1)) ?>">1</a></li>
                  <?php if ($start > 2): ?>
                    <li class="page-item disabled"><span class="page-link">…</span></li>
                  <?php endif; ?>
                <?php endif; ?>

                <?php for ($p = $start; $p <= $end; $p++): ?>
                  <li class="page-item <?= ($p === $currentPage) ? 'active' : '' ?>">
                    <a class="page-link" href="<?= e($pageUrl($p)) ?>"><?= (int)$p ?></a>
                  </li>
                <?php endfor; ?>

                <?php if ($end < $totalPages): ?>
                  <?php if ($end < $totalPages - 1): ?>
                    <li class="page-item disabled"><span class="page-link">…</span></li>
                  <?php endif; ?>
                  <li class="page-item"><a class="page-link" href="<?= e($pageUrl($totalPages)) ?>"><?= (int)$totalPages ?></a></li>
                <?php endif; ?>

                <li class="page-item <?= ($currentPage >= $totalPages) ? 'disabled' : '' ?>">
                  <a class="page-link" href="<?= e($pageUrl($currentPage + 1)) ?>" aria-disabled="<?= ($currentPage >= $totalPages) ? 'true' : 'false' ?>">&raquo;</a>
                </li>
              </ul>
            </div>
          <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<style media="print">
  .app-header,
  .app-sidebar,
  .app-footer,
  .card-tools,
  .btn,
  form {
    display: none !important;
  }
  .table {
    width: 100%;
  }
  .table th,
  .table td {
    border: 1px solid #000;
    padding: 4px;
    font-size: 10px;
  }
  @page {
    margin: 1cm;
    size: landscape;
  }
</style>
