<?php /* Barras horizontais simples. Variáveis: $items (label, n), $total, $empty */ ?>
<?php if (!$items): ?><p class="muted small"><?= e($empty ?? 'Sem dados no período.') ?></p><?php else: $max = max(array_column($items, 'n')); ?>
<ul class="bars">
  <?php foreach ($items as $it): $pct = $max ? round($it['n'] / $max * 100) : 0; ?>
  <li>
    <span class="bar-label" title="<?= e($it['label']) ?>"><?= e($it['label'] !== '' ? $it['label'] : '(não informado)') ?></span>
    <svg class="bar" viewBox="0 0 100 8" preserveAspectRatio="none" aria-hidden="true"><rect x="0" y="0" width="100" height="8" rx="4" class="bar-bg"/><rect x="0" y="0" width="<?= max(2, $pct) ?>" height="8" rx="4" class="bar-fg"/></svg>
    <span class="bar-value"><?= (int) $it['n'] ?></span>
  </li>
  <?php endforeach; ?>
</ul>
<?php endif; ?>
