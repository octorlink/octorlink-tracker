<div class="page-head"><p class="muted"><?= e($group['description']) ?></p></div>
<?php if ($errors): ?>
  <div class="alert alert-error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<form method="post" action="/admin/<?= e($key) ?>" enctype="multipart/form-data" class="form form-cols" data-dirty-check>
  <?= csrf_field() ?>
  <div class="form-main">
    <?php $sections = $group['sections'] ?? ['' => array_keys($group['fields'])]; ?>
    <?php foreach ($sections as $secTitle => $secFields): ?>
    <section class="card form-section">
      <?php if ($secTitle !== ''): ?><h2 class="card-title"><?= e($secTitle) ?></h2><?php endif; ?>
      <div class="fields fields-2">
        <?php $pages = []; foreach ($secFields as $name): $f = $group['fields'][$name];
          if ($f['type'] === 'link') { $f['type'] = 'text'; }
          $value = $values[$name] ?? ''; $error = $errors[$name] ?? null;
          $wide = in_array($f['type'], ['textarea', 'image'], true) ? ' wide' : ''; ?>
          <div class="field-wrap<?= $wide ?>"><?php include __DIR__ . '/_field.php'; ?></div>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endforeach; ?>
    <?php if ($key === 'whatsapp'): ?>
    <section class="card">
      <h2 class="card-title">Teste os links</h2>
      <p class="muted small">Cada link abre o WhatsApp com a mensagem configurada (salve antes de testar). Estes testes não entram no relatório de cliques.</p>
      <?php if (!empty($preview)): ?>
      <ul class="test-links">
        <li><a href="https://wa.me/<?= e($preview) ?>?text=<?= e(rawurlencode(setting('whatsapp_msg_default'))) ?>" target="_blank" rel="noopener">Mensagem geral</a></li>
        <li><a href="https://wa.me/<?= e($preview) ?>?text=<?= e(rawurlencode(setting('whatsapp_msg_carro'))) ?>" target="_blank" rel="noopener">Carros</a></li>
        <li><a href="https://wa.me/<?= e($preview) ?>?text=<?= e(rawurlencode(setting('whatsapp_msg_moto'))) ?>" target="_blank" rel="noopener">Motos</a></li>
        <li><a href="https://wa.me/<?= e($preview) ?>?text=<?= e(rawurlencode(setting('whatsapp_msg_frota'))) ?>" target="_blank" rel="noopener">Frotas</a></li>
      </ul>
      <p class="muted small">Número usado: +<?= e($preview) ?></p>
      <?php else: ?><p class="alert alert-warning">Informe o número para testar.</p><?php endif; ?>
      <p><a href="/admin/cliques" class="link-arrow">Ver relatório de cliques</a></p>
    </section>
    <?php endif; ?>
  </div>
  <aside class="form-side">
    <div class="card sticky">
      <button class="btn btn-primary btn-block" type="submit">Salvar alterações</button>
      <p class="help">As alterações aparecem no site assim que você salvar.</p>
    </div>
  </aside>
</form>
<dialog class="media-dialog" data-media-dialog>
  <div class="media-dialog-head"><h2>Biblioteca de imagens</h2><button type="button" class="icon-btn" data-media-close><?= icon('x') ?></button></div>
  <div class="media-grid" data-media-grid></div>
</dialog>
