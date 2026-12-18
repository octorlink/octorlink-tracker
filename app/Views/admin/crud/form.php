<?php
/** Formulário genérico de cadastro. */
$key = $r['key'];
$groups = $r['groups'] ?? [ucfirst($r['singular']) => array_keys($r['fields'])];
$t = $r['toggle'] ?? null;
?>
<div class="page-head">
  <a class="back-link" href="/admin/<?= e($key) ?>">← <?= e($r['title']) ?></a>
  <span class="page-head-actions">
  <?php if ($row && !empty($r['preview'])): ?>
    <a class="btn btn-ghost btn-sm" href="/admin/<?= e($key) ?>/<?= (int) $row['id'] ?>/visualizar" target="_blank" rel="noopener"><?= icon('eye') ?> Visualizar</a>
  <?php endif; ?>
  <?php if ($row && $key === 'paginas' && $row['status'] === 'published'): ?>
    <a class="btn btn-ghost btn-sm" href="<?= e(page_url($row['slug'])) ?>" target="_blank" rel="noopener"><?= icon('external') ?> Ver no site</a>
  <?php elseif ($row && $key === 'planos' && $row['status'] === 'published'): ?>
    <a class="btn btn-ghost btn-sm" href="<?= e(App\Models\Plan::url($row)) ?>" target="_blank" rel="noopener"><?= icon('external') ?> Ver no site</a>
  <?php elseif ($row && $key === 'blog' && $row['status'] === 'published'): ?>
    <a class="btn btn-ghost btn-sm" href="<?= e(page_url('blog/' . $row['slug'])) ?>" target="_blank" rel="noopener"><?= icon('external') ?> Ver no site</a>
  <?php endif; ?>
  </span>
</div>

<?php if ($errors): ?>
  <div class="alert alert-error" role="alert">
    <strong>Corrija os campos abaixo:</strong>
    <ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
  </div>
<?php endif; ?>

<form method="post" action="/admin/<?= e($key) ?>/salvar" enctype="multipart/form-data" class="form form-cols" data-dirty-check>
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= $row ? (int) $row['id'] : '' ?>">
  <div class="form-main">
    <?php foreach ($groups as $gTitle => $names): ?>
    <section class="card form-section">
      <h2 class="card-title"><?= e($gTitle) ?></h2>
      <div class="fields<?= count($names) > 3 ? ' fields-2' : '' ?>">
        <?php foreach ($names as $name):
          $f = $r['fields'][$name];
          $value = $values[$name] ?? null;
          $error = $errors[$name] ?? null;
          $wide = in_array($f['type'], ['textarea', 'html', 'list', 'image', 'seo_preview'], true) ? ' wide' : '';
        ?>
          <div class="field-wrap<?= $wide ?>"><?php include __DIR__ . '/../_field.php'; ?></div>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endforeach; ?>
  </div>
  <aside class="form-side">
    <div class="card sticky">
      <h2 class="card-title">Salvar</h2>
      <?php if ($row): ?>
        <p class="muted small">Criado em <?= e(date_br($row['created_at'] ?? '', true)) ?><?= !empty($row['updated_at']) ? '<br>Última alteração: ' . e(date_br($row['updated_at'], true)) : '' ?></p>
      <?php endif; ?>
      <button class="btn btn-primary btn-block" type="submit">Salvar</button>
      <button class="btn btn-block" type="submit" name="save_and_close" value="1">Salvar e voltar à lista</button>
      <p class="help">As alterações aparecem no site assim que você salvar.</p>
      <?php if (!empty($r['preview'])): ?>
      <p class="help">Para conferir antes de publicar: salve como <strong>rascunho/inativo</strong> e clique em <strong>Visualizar</strong>. A pré-visualização só abre para quem está logado e não é indexada.</p>
      <?php endif; ?>
    </div>
  </aside>
</form>

<?php if ($row): ?>
<div class="danger-zone card">
  <?php if ($t): $on = (string) $row[$t['field']] === (string) $t['on']; ?>
  <form method="post" action="/admin/<?= e($key) ?>/<?= (int) $row['id'] ?>/status" class="inline">
    <?= csrf_field() ?><input type="hidden" name="back" value="form">
    <button class="btn btn-sm" type="submit"><?= $on ? 'Desativar' : 'Ativar' ?></button>
  </form>
  <?php endif; ?>
  <?php if (!($key === 'paginas' && $row['slug'] === '')): ?>
  <form method="post" action="/admin/<?= e($key) ?>/<?= (int) $row['id'] ?>/excluir" class="inline" data-confirm="Excluir este <?= e($r['singular']) ?>? Esta ação não pode ser desfeita.">
    <?= csrf_field() ?>
    <button class="btn btn-sm btn-danger" type="submit"><?= icon('trash') ?> Excluir <?= e($r['singular']) ?></button>
  </form>
  <?php endif; ?>
</div>
<?php endif; ?>

<dialog class="media-dialog" data-media-dialog>
  <div class="media-dialog-head"><h2>Biblioteca de imagens</h2><button type="button" class="icon-btn" data-media-close><?= icon('x') ?></button></div>
  <div class="media-grid" data-media-grid><p class="muted">Carregando...</p></div>
</dialog>
