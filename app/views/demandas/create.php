<?php
declare(strict_types=1);
?>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Nova Demanda</h3>
        <div class="card-tools">
          <a href="<?= url('/demandas') ?>" class="btn btn-default btn-sm">
            <i class="bi bi-arrow-left"></i> Voltar
          </a>
        </div>
      </div>
      <div class="card-body">
            <form method="post" action="<?= url('/demandas') ?>" enctype="multipart/form-data" data-helpdesk="create-demand">
              <?= \App\Core\CSRF::input() ?>

              <div class="row g-3">
                <?php if (($role ?? '') !== 'SECRETARIO'): ?>
                <div class="col-md-4">
                  <label class="form-label">Secretaria</label>
                  <select class="form-select" name="secretaria_id" id="secretaria_id" data-helpdesk="secretaria" <?= in_array($role ?? '', ['TECNICO', 'DIRETOR'], true) ? 'disabled' : '' ?>>
                    <option value="">Selecione</option>
                    <?php foreach ($secretarias as $s): ?>
                      <option value="<?= (int)$s['id'] ?>" <?= ((string)($prefill['secretaria_id'] ?? '') === (string)$s['id']) ? 'selected' : '' ?>><?= e($s['name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <?php if (($role ?? '') === 'TECNICO' || ($role ?? '') === 'DIRETOR'): ?>
                    <div class="form-text">Você só pode abrir demandas para sua própria secretaria.</div>
                  <?php elseif (in_array($role ?? '', ['ADMINISTRADOR', 'PREFEITO', 'GESTOR'], true)): ?>
                    <div class="form-text">Você pode abrir demandas para qualquer secretaria e definir setor/unidade.</div>
                  <?php endif; ?>
                </div>
                <?php else: ?>
                <!-- Secretário: pode escolher outra secretaria OU setor/unidade da própria OU para si mesmo -->
                <div class="col-md-4">
                  <label class="form-label">Secretaria</label>
                  <select class="form-select" name="secretaria_id" id="secretaria_id" data-helpdesk="secretaria">
                    <option value="">—</option>
                    <option value="self">Para mim mesmo</option>
                    <?php foreach ($secretarias as $s): ?>
                      <option value="<?= (int)$s['id'] ?>"><?= e($s['name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <div class="form-text">Secretário pode criar para setor/unidade da própria secretaria, solicitar para outra secretaria/prefeito ou para si mesmo.</div>
                </div>
                <?php endif; ?>

                <div class="<?= ($role ?? '') === 'SECRETARIO' ? 'col-md-4' : 'col-md-4' ?>">
                  <label class="form-label">Setor</label>
                  <select class="form-select" name="setor_id" id="setor_id" data-helpdesk="setor" <?= ($role ?? '') === 'DIRETOR' ? 'disabled' : '' ?>>
                    <option value="">Selecione</option>
                    <?php foreach ($setores as $s): ?>
                      <option value="<?= (int)$s['id'] ?>" <?= ((string)($prefill['setor_id'] ?? '') === (string)$s['id']) ? 'selected' : '' ?>><?= e($s['name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="<?= ($role ?? '') === 'SECRETARIO' ? 'col-md-4' : 'col-md-4' ?>">
                  <label class="form-label">Unidade</label>
                  <select class="form-select" name="unidade_id" id="unidade_id" data-helpdesk="unidade" <?= ($role ?? '') === 'DIRETOR' ? 'disabled' : '' ?>>
                    <option value="">Selecione</option>
                    <?php foreach ($unidades as $u): ?>
                      <option value="<?= (int)$u['id'] ?>" <?= ((string)($prefill['unidade_id'] ?? '') === (string)$u['id']) ? 'selected' : '' ?>><?= e($u['name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Categoria</label>
                  <select class="form-select" name="categoria_id" id="categoria_id" data-helpdesk="categoria">
                    <option value="">Selecione</option>
                    <?php foreach ($categorias as $c): ?>
                      <option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <div class="form-text">Sugestão automática pode preencher categoria/subcategoria.</div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Subcategoria</label>
                  <select class="form-select" name="subcategoria_id" id="subcategoria_id" data-helpdesk="subcategoria">
                    <option value="">Selecione</option>
                  </select>
                </div>

        <div class="col-md-8">
          <label class="form-label">Título</label>
          <input class="form-control" name="title" required />
        </div>
        <div class="col-md-4">
          <label class="form-label">Prioridade</label>
          <select class="form-select" name="priority">
            <?php foreach ($priorities as $k => $p): ?>
              <option value="<?= e($k) ?>"><?= e($p['label']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-12">
          <label class="form-label">Descrição</label>
          <textarea class="form-control" rows="6" name="description" id="description" required data-helpdesk="description"></textarea>
        </div>

        <div class="col-12">
          <label class="form-label">Anexos (fotos/documentos)</label>
          <input class="form-control" type="file" name="files[]" multiple />
          <div class="form-text">Tipos permitidos: imagem (jpg/png/webp) e PDF. Limite configurado no sistema.</div>
        </div>

        <div class="col-12 d-flex justify-content-end">
          <button class="btn btn-success" type="submit">Criar Chamado</button>
        </div>
      </div>
    </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if (in_array($role ?? '', ['ADMINISTRADOR', 'PREFEITO', 'GESTOR', 'SECRETARIO'], true)): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const secretariaSel = document.getElementById('secretaria_id');
  const setorSel = document.getElementById('setor_id');
  const unidadeSel = document.getElementById('unidade_id');
  const isSecretario = '<?= e($role ?? '') ?>' === 'SECRETARIO';
  const mySecretariaId = <?= (int)($prefill['secretaria_id'] ?? 0) ?>;

  function loadSetores(secretariaId) {
    setorSel.innerHTML = '<option value="">Selecione</option>';
    unidadeSel.innerHTML = '<option value="">Selecione</option>';
    if (!secretariaId) return;
    fetch(`<?= url('/api/setores/secretaria/') ?>${secretariaId}`)
      .then(r => r.json())
      .then(data => {
        data.items.forEach(s => {
          const o = new Option(s.name, s.id);
          setorSel.add(o);
        });
      });
  }

  function loadUnidades(setorId) {
    unidadeSel.innerHTML = '<option value="">Selecione</option>';
    if (!setorId) return;
    fetch(`<?= url('/api/unidades/setor/') ?>${setorId}`)
      .then(r => r.json())
      .then(data => {
        data.items.forEach(u => {
          const o = new Option(u.name, u.id);
          unidadeSel.add(o);
        });
      });
  }

  secretariaSel.addEventListener('change', () => {
    const selected = secretariaSel.value;
    if (isSecretario && (selected === '' || selected === 'self')) {
      // Secretário não escolheu outra ou escolheu "Para mim mesmo": bloquear setor/unidade
      setorSel.innerHTML = '<option value="">—</option>';
      unidadeSel.innerHTML = '<option value="">—</option>';
      setorSel.disabled = true;
      unidadeSel.disabled = true;
    } else {
      // Secretário escolheu outra secretaria: bloquear setor/unidade
      setorSel.innerHTML = '<option value="">—</option>';
      unidadeSel.innerHTML = '<option value="">—</option>';
      setorSel.disabled = true;
      unidadeSel.disabled = true;
    }
  });

  setorSel.addEventListener('change', () => loadUnidades(setorSel.value));

  // Se já houver secretaria preenchida, carregar os setores (ou bloquear se for o caso)
  if (secretariaSel.value) {
    const selected = parseInt(secretariaSel.value);
    if (isSecretario && selected) {
      setorSel.innerHTML = '<option value="">—</option>';
      unidadeSel.innerHTML = '<option value="">—</option>';
      setorSel.disabled = true;
      unidadeSel.disabled = true;
    } else {
      if (!isSecretario) {
        loadSetores(selected);
      }
    }
  }
});
</script>
<?php endif; ?>

