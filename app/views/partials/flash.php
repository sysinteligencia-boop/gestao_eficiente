<?php
declare(strict_types=1);

if (!is_array($flash) || empty($flash['message'])) {
    return;
}

$type = (string)($flash['type'] ?? 'info');
$message = (string)($flash['message'] ?? '');
?>
<div class="alert alert-<?= e($type) ?> alert-dismissible fade show" role="alert">
  <?= e($message) ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>

