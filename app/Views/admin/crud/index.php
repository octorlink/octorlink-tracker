<?php
/** Lista genérica de cadastros. */
$key = $r['key'];
$t = $r['toggle'] ?? null;
$sortable = !empty($r['sortable']);
$fmt = function ($col, $type, $row) use ($r, $pages, $t) {
    $v = $row[$col] ?? null;
    switch ($type) {
        case 'image':
            $m = media($v);
            return $m ? '<img class="thumb" src="' . e('/uploads/' . $m['file']) . '" alt="">' : '<span class="thumb thumb-empty">' . icon('image') . '</span>';
        case 'money':
            return $v === null || $v === '' ? '<span class="muted">—</span>' : e(money($v));
        case 'select':
            $opts = $r['fields'][$col]['options'] ?? [];
            return e($opts[$v] ?? $v);
        case 'page':
            return $v ? e(preg_replace('/ \(.*$/', '', $pages[$v] ?? '—')) : '<span class="muted">' . e($r['fields'][$col]['empty'] ?? '—') . '</span>';
        case 'bool':
            return (int) $v ? '<span class="pill pill-ok">Sim</span>' : '<span class="pill">Não</span>';
        case 'icon':
            return '<span class="icon-cell">' . icon((string) $v) . '</span>';
        case 'date':
            return $v ? e(date_br($v)) : '<span class="muted">—</span>';
        case 'datetime':
            return $v ? e(date_br($v, true)) : '<span class="muted">Nunca</span>';
        case 'slug':
            return '<code>' . e(page_url($v)) . '</code>';
        case 'status':
            if (!$t) return e($v);
            $on = (string) $v === (string) $t['on'];
            $label = $on ? $t['label_on'] : $t['label_off'];
            if ($col === 'status' && isset($r['fields']['status']['options'][$v])) $label = $r['fields']['status']['options'][$v];
            return '<span class="pill ' . ($on ? 'pill-ok' : 'pill-off') . '">' . e(preg_replace('/ \(.*$/', '', $label)) . '</span>';
        default:
            return e(truncate($v, 70));
    }
};
?>
<div class="page-head">
  <div>
    <?php if (!empty($r['description'])): ?><p class="muted"><?= e($r['description']) ?></p><?php endif; ?>
  </div>
  <a class="btn btn-primary" href="/admin/<?= e($key) ?>/novo"><?= icon('plus') ?> Adicionar <?= e($r['singular']) ?></a>
</div>

<?php if (!$rows): ?>
  <div class="card empty">
    <p>Nenhum registro cadastrado ainda.</p>
    <a class="btn btn-primary" href="/admin/<?= e($key) ?>/novo"><?= icon('plus') ?> Adicionar <?= e($r['singular']) ?></a>
  </div>
<?php else: ?>
<?php if ($sortable): ?><p class="help sort-hint"><?= icon('grip') ?> Arraste as linhas para mudar a ordem de exibição no site. A nova ordem é salva na hora.</p><?php endif; ?>
<div class="card table-card">
  <table class="table<?= $sortable ? ' sortable' : '' ?>" <?= $sortable ? 'data-sortable="/admin/' . e($key) . '/ordenar"' : '' ?>>
    <thead>
      <tr>
        <?php if ($sortable): ?><th class="col-grip"><span class="sr-only">Ordem</span></th><?php endif; ?>
        <?php foreach ($r['list'] as $col => $def): ?><th><?= e($def[0]) ?></th><?php endforeach; ?>
        <th class="col-actions">Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $row): ?>
      <tr data-id="<?= (int) $row['id'] ?>"<?= $sortable ? ' draggable="true"' : '' ?>>
        <?php if ($sortable): ?><td class="col-grip"><span class="grip" title="Arraste para ordenar"><?= icon('grip') ?></span></td><?php endif; ?>
        <?php $first = true; foreach ($r['list'] as $col => $def): ?>
          <td data-label="<?= e($def[0]) ?>">
            <?php if ($first && $def[1] === 'text'): $first = false; ?>
              <a class="row-title" href="/admin/<?= e($key) ?>/<?= (int) $row['id'] ?>"><?= $fmt($col, $def[1], $row) ?></a>
              <?php if ($key === 'planos' && !empty($row['is_featured'])): ?><span class="pill pill-accent">Destaque</span><?php endif; ?>
            <?php else: ?>
              <?= $fmt($col, $def[1], $row) ?>
            <?php endif; ?>
          </td>
        <?php endforeach; ?>
        <td class="col-actions">
          <div class="actions">
            <a class="icon-btn" href="/admin/<?= e($key) ?>/<?= (int) $row['id'] ?>" title="Editar"><?= icon('edit') ?><span class="sr-only">Editar</span></a>
            <?php if ($t): $on = (string) $row[$t['field']] === (string) $t['on']; ?>
            <form method="post" action="/admin/<?= e($key) ?>/<?= (int) $row['id'] ?>/status" class="inline">
              <?= csrf_field() ?>
              <button class="btn btn-sm <?= $on ? 'btn-ghost' : 'btn-success' ?>" type="submit"><?= $on ? 'Desativar' : 'Ativar' ?></button>
            </form>
            <?php endif; ?>
            <?php if (!empty($r['duplicable'])): ?>
            <form method="post" action="/admin/<?= e($key) ?>/<?= (int) $row['id'] ?>/duplicar" class="inline">
              <?= csrf_field() ?>
              <button class="icon-btn" type="submit" title="Duplicar"><?= icon('copy') ?><span class="sr-only">Duplicar</span></button>
            </form>
            <?php endif; ?>
            <?php if ($key === 'paginas' && $row['status'] === 'published'): ?>
              <a class="icon-btn" href="<?= e(page_url($row['slug'])) ?>" target="_blank" rel="noopener" title="Ver no site"><?= icon('eye') ?><span class="sr-only">Ver no site</span></a>
            <?php endif; ?>
            <?php if (!($key === 'paginas' && $row['slug'] === '')): ?>
            <form method="post" action="/admin/<?= e($key) ?>/<?= (int) $row['id'] ?>/excluir" class="inline" data-confirm="Excluir este <?= e($r['singular']) ?>? Esta ação não pode ser desfeita.">
              <?= csrf_field() ?>
              <button class="icon-btn danger" type="submit" title="Excluir"><?= icon('trash') ?><span class="sr-only">Excluir</span></button>
            </form>
            <?php endif; ?>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>
