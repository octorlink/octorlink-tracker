<section class="section section-soft" id="cobertura">
  <div class="container split">
    <div class="split-text">
      <p class="kicker">Cobertura</p>
      <h2><?= e(t('coverage.title')) ?></h2>
      <div class="lead"><?= paragraphs(t('coverage.text')) ?></div>
      <a class="btn btn-whatsapp" href="<?= e(wa_href('cobertura')) ?>" rel="nofollow" data-wa><?= icon('whatsapp') ?> Consultar disponibilidade</a>
    </div>
    <div class="split-media">
      <ul class="area-list">
        <?php foreach (lines(t('coverage.areas')) as $a): ?><li><?= icon('map-pin') ?><?= e($a) ?></li><?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
