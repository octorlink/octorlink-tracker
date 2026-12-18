<?php if ($features): ?>
<section class="section section-soft" id="beneficios">
  <div class="container">
    <div class="section-head">
      <h2><?= e(t('features.title')) ?></h2>
      <?php if (t('features.subtitle')): ?><p><?= e(t('features.subtitle')) ?></p><?php endif; ?>
    </div>
    <div class="grid grid-3">
      <?php foreach ($features as $f): ?>
      <article class="feature-card">
        <span class="feature-icon"><?= icon($f['icon']) ?></span>
        <h3><?= e($f['title']) ?></h3>
        <?php if ($f['description']): ?><p><?= e($f['description']) ?></p><?php endif; ?>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
