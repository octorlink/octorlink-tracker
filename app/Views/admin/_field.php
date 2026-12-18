<?php
/**
 * Renderiza um campo de formulário do painel.
 * Variáveis: $name, $f (definição), $value, $error, $pages, $inputName (opcional)
 */
$inputName = $inputName ?? $name;
$id = 'f_' . preg_replace('/[^a-z0-9_]/i', '_', $inputName);
$type = $f['type'];
$req = !empty($f['required']) ? ' required' : '';
$help = $f['help'] ?? '';
$wrapClass = 'field field-' . $type . ($error ? ' has-error' : '');
?>
<div class="<?= e($wrapClass) ?>">
<?php if ($type === 'checkbox'): ?>
  <label class="switch">
    <input type="checkbox" name="<?= e($inputName) ?>" value="1"<?= (string) $value === '1' ? ' checked' : '' ?>>
    <span class="switch-ui" aria-hidden="true"></span>
    <span class="switch-label"><?= e($f['label']) ?></span>
  </label>
<?php elseif ($type === 'note'): ?>
  <span class="label"><?= e($f['label']) ?></span>
  <p class="help"><?= e($help) ?></p>
  <?php if (!empty($f['link'])): ?><a class="btn btn-sm" href="<?= e($f['link']) ?>"><?= e($f['link_text'] ?? 'Abrir') ?></a><?php endif; ?>
<?php elseif ($type === 'seo_preview'): ?>
  <span class="label"><?= e($f['label']) ?></span>
  <div class="serp" data-serp data-base="<?= e(base_url()) ?>" data-prefix="<?= e($f['prefix'] ?? '') ?>" data-suffix="<?= e(setting('title_suffix', ' | OctorLink Tracker')) ?>">
    <span class="serp-url"></span>
    <span class="serp-title"></span>
    <span class="serp-desc"></span>
  </div>
<?php else: ?>
  <label for="<?= e($id) ?>" class="label"><?= e($f['label']) ?><?= $req ? ' <span class="req">*</span>' : '' ?></label>

  <?php if ($type === 'textarea'): ?>
    <textarea id="<?= e($id) ?>" name="<?= e($inputName) ?>" rows="<?= (int) ($f['rows'] ?? 3) ?>"<?= $req ?><?= !empty($f['counter']) ? ' data-counter="' . (int) $f['counter'] . '"' : '' ?><?= !empty($f['max']) ? ' maxlength="' . (int) $f['max'] . '"' : '' ?>><?= e($value) ?></textarea>

  <?php elseif ($type === 'html'): ?>
    <div class="editor">
      <div class="editor-toolbar" role="toolbar" aria-label="Formatação">
        <button type="button" data-wrap="h2" title="Título H2">H2</button>
        <button type="button" data-wrap="h3" title="Subtítulo H3">H3</button>
        <button type="button" data-wrap="p" title="Parágrafo">¶</button>
        <button type="button" data-wrap="strong" title="Negrito"><b>B</b></button>
        <button type="button" data-wrap="em" title="Itálico"><i>I</i></button>
        <button type="button" data-list="ul" title="Lista">• Lista</button>
        <button type="button" data-link title="Link">Link</button>
        <button type="button" data-preview title="Pré-visualizar">Visualizar</button>
      </div>
      <textarea id="<?= e($id) ?>" name="<?= e($inputName) ?>" rows="16" class="code"><?= e($value) ?></textarea>
      <div class="editor-preview prose" hidden></div>
    </div>

  <?php elseif ($type === 'money'): ?>
    <div class="input-prefix"><span>R$</span>
      <input id="<?= e($id) ?>" type="text" inputmode="decimal" name="<?= e($inputName) ?>" value="<?= $value === null || $value === '' ? '' : e(money_number($value)) ?>" placeholder="0,00"<?= $req ?>>
    </div>

  <?php elseif ($type === 'number'): ?>
    <input id="<?= e($id) ?>" type="number" name="<?= e($inputName) ?>" value="<?= e((int) $value) ?>" step="1">

  <?php elseif ($type === 'date'): ?>
    <input id="<?= e($id) ?>" type="date" name="<?= e($inputName) ?>" value="<?= e(substr((string) $value, 0, 10)) ?>">

  <?php elseif ($type === 'select' || $type === 'icon'): ?>
    <select id="<?= e($id) ?>" name="<?= e($inputName) ?>"<?= $type === 'icon' ? ' data-icon-select' : '' ?>>
      <?php foreach ($f['options'] as $k => $lbl): ?>
        <option value="<?= e($k) ?>"<?= (string) $value === (string) $k ? ' selected' : '' ?>><?= e($lbl) ?></option>
      <?php endforeach; ?>
    </select>
    <?php if ($type === 'icon'): ?><span class="icon-preview"><?= icon((string) $value) ?></span><?php endif; ?>

  <?php elseif ($type === 'page'): ?>
    <select id="<?= e($id) ?>" name="<?= e($inputName) ?>">
      <option value=""><?= e($f['empty'] ?? '—') ?></option>
      <?php foreach ($pages as $pid => $plabel): ?>
        <option value="<?= (int) $pid ?>"<?= (int) $value === (int) $pid ? ' selected' : '' ?>><?= e($plabel) ?></option>
      <?php endforeach; ?>
    </select>

  <?php elseif ($type === 'image'): $m = media($value); ?>
    <div class="image-field" data-image-field>
      <input type="hidden" name="<?= e($inputName) ?>" value="<?= $m ? (int) $m['id'] : '' ?>" data-image-id>
      <div class="image-preview<?= $m ? '' : ' is-empty' ?>" data-image-preview>
        <?php if ($m): ?><img src="<?= e('/uploads/' . $m['file']) ?>" alt=""><?php else: ?><span>Sem imagem</span><?php endif; ?>
      </div>
      <div class="image-actions">
        <button type="button" class="btn btn-sm" data-media-pick>Escolher da biblioteca</button>
        <label class="btn btn-sm file-btn">Enviar nova<input type="file" name="<?= e($inputName) ?>_file" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml" data-image-file></label>
        <button type="button" class="btn btn-sm btn-danger-ghost" data-image-clear<?= $m ? '' : ' hidden' ?>>Remover</button>
      </div>
      <input type="text" name="<?= e($inputName) ?>_alt" class="image-alt" placeholder="Texto alternativo da nova imagem (descreva a imagem)" data-image-alt hidden>
      <?php if ($m): ?><p class="help">Texto alternativo: <?= $m['alt_text'] !== '' ? e($m['alt_text']) : '<em>vazio, edite em Imagens</em>' ?></p><?php endif; ?>
    </div>

  <?php elseif ($type === 'list'): $items = is_array($value) ? $value : []; ?>
    <ul class="list-field" data-list-field data-name="<?= e($inputName) ?>[]">
      <?php foreach ($items as $it): ?>
        <li draggable="true"><span class="grip" title="Arraste para ordenar"><?= icon('grip') ?></span><input type="text" name="<?= e($inputName) ?>[]" value="<?= e($it) ?>" maxlength="255"><button type="button" class="icon-btn" data-list-remove title="Remover"><?= icon('x') ?></button></li>
      <?php endforeach; ?>
    </ul>
    <button type="button" class="btn btn-sm" data-list-add><?= icon('plus') ?> Adicionar benefício</button>

  <?php elseif ($type === 'password'): ?>
    <input id="<?= e($id) ?>" type="password" name="<?= e($inputName) ?>" autocomplete="new-password" minlength="10">

  <?php elseif ($type === 'slug'): ?>
    <div class="input-prefix input-slug"><span><?= e(preg_replace('~^https?://~', '', base_url())) ?>/<?= e($f['prefix'] ?? '') ?></span>
      <input id="<?= e($id) ?>" type="text" name="<?= e($inputName) ?>" value="<?= e($value) ?>" data-slug<?= $value === '' && isset($row) && $row ? ' readonly' : '' ?>>
      <span>/</span>
    </div>

  <?php else: /* text, url, email */ ?>
    <input id="<?= e($id) ?>" type="<?= $type === 'email' ? 'email' : 'text' ?>" name="<?= e($inputName) ?>" value="<?= e($value) ?>"<?= $req ?><?= !empty($f['max']) ? ' maxlength="' . (int) $f['max'] . '"' : '' ?><?= !empty($f['counter']) ? ' data-counter="' . (int) $f['counter'] . '"' : '' ?><?= !empty($f['placeholder']) ? ' placeholder="' . e($f['placeholder']) . '"' : '' ?><?= !empty($f['suggestions']) ? ' list="' . e($id) . '_list"' : '' ?>>
    <?php if (!empty($f['suggestions'])): ?>
      <datalist id="<?= e($id) ?>_list"><?php foreach ($f['suggestions'] as $s): ?><option value="<?= e($s) ?>"><?php endforeach; ?></datalist>
      <div class="chips"><?php foreach ($f['suggestions'] as $s): ?><button type="button" class="chip" data-fill="<?= e($id) ?>" data-value="<?= e($s) ?>"><?= e($s) ?></button><?php endforeach; ?><button type="button" class="chip chip-muted" data-fill="<?= e($id) ?>" data-value="">Sem etiqueta</button></div>
    <?php endif; ?>
  <?php endif; ?>
<?php endif; ?>
<?php if ($error): ?><p class="error-text"><?= e($error) ?></p><?php endif; ?>
<?php if ($help && $type !== 'seo_preview' && $type !== 'note'): ?><p class="help"><?= e($help) ?></p><?php endif; ?>
</div>
