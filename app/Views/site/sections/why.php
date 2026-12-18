<?php
$items = [];
foreach (lines(t('why.items')) as $ln) {
    $parts = array_map('trim', explode('|', $ln, 2));
    $items[] = [$parts[0], $parts[1] ?? ''];
}
$icons = ['shield', 'message', 'wifi', 'calendar', 'check'];
$mid = (int) floor((count($items) - 1) / 2);
?>
<?php if ($items): ?>
<div class="divider" aria-hidden="true"><span></span></div>
<section class="section" id="diferenciais">
  <div class="container">
    <div class="section-head">
      <?php if (t('why.kicker') !== ''): ?><p class="kicker"><?= e(t('why.kicker')) ?></p><?php endif; ?>
      <h2><?= hl(t('why.title')) ?></h2>
      <?php if (t('why.subtitle')): ?><p><?= e(fill(t('why.subtitle'))) ?></p><?php endif; ?>
    </div>
    <div class="why-grid why-count-<?= min(count($items), 5) ?>">
      <?php foreach ($items as $k => $it): ?>
      <article class="why-card<?= $k === $mid ? ' is-hot' : '' ?>">
        <span class="why-icon<?= $k % 2 ? ' alt' : '' ?>"><?= icon($icons[$k % count($icons)]) ?></span>
        <h3><?= e($it[0]) ?></h3>
        <?php if ($it[1] !== ''): ?><p><?= e(fill($it[1])) ?></p><?php endif; ?>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
