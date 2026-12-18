<div class="page-head"><p class="muted">Edite títulos, descrições e chamadas comerciais de cada seção do site. Use <code>{preco_fibra}</code>, <code>{menor_preco}</code>, <code>{instalacao}</code> ou <code>{instalacao_fibra}</code> para mostrar os valores atuais dos planos. Nos títulos, coloque um trecho entre <code>*asteriscos*</code> para destacá-lo na cor da marca.</p></div>
<nav class="tabs" aria-label="Grupos de textos">
  <?php foreach (array_keys($groups) as $g): ?><a href="#<?= e(slugify($g)) ?>"><?= e($g) ?></a><?php endforeach; ?>
</nav>
<?php foreach ($groups as $g => $blocks): $gid = slugify($g); ?>
<form method="post" action="/admin/textos" enctype="multipart/form-data" class="card form-section form" id="<?= e($gid) ?>" data-dirty-check>
  <?= csrf_field() ?>
  <input type="hidden" name="_group" value="<?= e($gid) ?>">
  <div class="card-head"><h2 class="card-title"><?= e($g) ?></h2><button class="btn btn-primary btn-sm" type="submit">Salvar</button></div>
  <div class="fields">
    <?php foreach ($blocks as $b):
      $name = 'b' . $b['id'];
      $f = ['label' => $b['label'], 'type' => $b['type'] === 'image' ? 'image' : ($b['type'] === 'textarea' ? 'textarea' : 'text'), 'rows' => 4];
      $value = $b['value']; $error = null; $pages = []; $inputName = $name; ?>
      <div class="field-wrap"><?php include __DIR__ . '/_field.php'; unset($inputName); ?></div>
    <?php endforeach; ?>
  </div>
</form>
<?php endforeach; ?>
<dialog class="media-dialog" data-media-dialog>
  <div class="media-dialog-head"><h2>Biblioteca de imagens</h2><button type="button" class="icon-btn" data-media-close><?= icon('x') ?></button></div>
  <div class="media-grid" data-media-grid></div>
</dialog>
