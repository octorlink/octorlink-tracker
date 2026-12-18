<div class="page-head"><p class="muted">Envie e substitua imagens. As imagens são otimizadas automaticamente (WebP, até 2000 px). Preencha o texto alternativo: ele ajuda no SEO e na acessibilidade.</p></div>
<form method="post" action="/admin/imagens/enviar" enctype="multipart/form-data" class="card upload-box form">
  <?= csrf_field() ?>
  <div class="fields fields-2">
    <div class="field"><label class="label" for="files">Imagens (JPG, PNG, WebP, GIF ou SVG, até <?= (int) config('max_upload_mb', 5) ?> MB)</label><input id="files" type="file" name="files[]" multiple accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml" required></div>
    <div class="field"><label class="label" for="alt">Texto alternativo</label><input id="alt" type="text" name="alt_text" maxlength="255" placeholder="Ex.: Técnico instalando rastreador em moto"></div>
  </div>
  <button class="btn btn-primary" type="submit"><?= icon('plus') ?> Enviar</button>
</form>

<?php if (!$rows): ?>
  <div class="card empty"><p>Nenhuma imagem enviada ainda.</p></div>
<?php else: ?>
<div class="media-library">
  <?php foreach ($rows as $m): ?>
  <article class="card media-item">
    <a href="<?= e('/uploads/' . $m['file']) ?>" target="_blank" rel="noopener" class="media-thumb"><img src="<?= e('/uploads/' . $m['file']) ?>" alt="" loading="lazy"></a>
    <p class="muted small"><?= (int) $m['width'] ?> × <?= (int) $m['height'] ?> px · <?= e(number_format(($m['size_bytes'] ?? 0) / 1024, 0, ',', '.')) ?> KB<?= !$m['alt_text'] ? ' · <strong class="warn">sem texto alternativo</strong>' : '' ?></p>
    <form method="post" action="/admin/imagens/<?= (int) $m['id'] ?>/salvar" class="form compact">
      <?= csrf_field() ?>
      <label class="label">Texto alternativo<input type="text" name="alt_text" value="<?= e($m['alt_text']) ?>" maxlength="255"></label>
      <label class="label">Título (opcional)<input type="text" name="title" value="<?= e($m['title']) ?>" maxlength="190"></label>
      <div class="input-copy"><input type="text" readonly value="<?= e('/uploads/' . $m['file']) ?>" aria-label="Endereço da imagem"><button type="button" class="btn btn-sm" data-copy>Copiar</button></div>
      <button class="btn btn-sm btn-primary" type="submit">Salvar</button>
    </form>
    <div class="media-item-actions">
      <form method="post" action="/admin/imagens/<?= (int) $m['id'] ?>/substituir" enctype="multipart/form-data" class="inline">
        <?= csrf_field() ?>
        <label class="btn btn-sm file-btn">Substituir<input type="file" name="file" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml" data-autosubmit></label>
      </form>
      <form method="post" action="/admin/imagens/<?= (int) $m['id'] ?>/excluir" class="inline" data-confirm="Excluir esta imagem?">
        <?= csrf_field() ?>
        <button class="btn btn-sm btn-danger-ghost" type="submit">Excluir</button>
      </form>
    </div>
  </article>
  <?php endforeach; ?>
</div>
<?php endif; ?>
