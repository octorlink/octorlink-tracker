<div class="divider" aria-hidden="true"><span></span></div>
<section class="section section-tight" id="cobertura">
  <div class="container narrow">
    <div class="glass-card">
      <h2 class="card-title"><?= hl(t('coverage.title')) ?></h2>
      <div class="prose"><?= paragraphs(fill(t('coverage.text'))) ?></div>
      <?php if ($areas = lines(t('coverage.areas'))): ?>
      <ul class="chips"><?php foreach ($areas as $a): ?><li><?= e($a) ?></li><?php endforeach; ?></ul>
      <?php endif; ?>
      <?php if (t('coverage.areas_more_label') !== '' && ($more = lines(t('coverage.areas_more')))): ?>
      <p class="chips-label"><?= e(t('coverage.areas_more_label')) ?></p>
      <ul class="chips"><?php foreach ($more as $a): ?><li><?= e($a) ?></li><?php endforeach; ?></ul>
      <?php endif; ?>
    </div>
  </div>
</section>
