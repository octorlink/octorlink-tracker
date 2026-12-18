<?php $img = t('app.image'); ?>
<section class="section section-dark" id="aplicativo">
  <div class="container split">
    <div class="split-text">
      <p class="kicker">Aplicativo</p>
      <h2><?= e(t('app.title')) ?></h2>
      <div class="lead"><?= paragraphs(t('app.text')) ?></div>
      <?php if ($pts = lines(t('app.points'))): ?>
      <ul class="check-list">
        <?php foreach ($pts as $pt): ?><li><?= icon('check') ?><?= e($pt) ?></li><?php endforeach; ?>
      </ul>
      <?php endif; ?>
      <a class="btn btn-whatsapp" href="<?= e(wa_href('aplicativo')) ?>" rel="nofollow" data-wa><?= icon('whatsapp') ?> Quero o rastreador</a>
    </div>
    <div class="split-media">
      <?php if ($img && media($img)): ?>
        <div class="app-shot"><?= media_img($img) ?></div>
      <?php else: ?>
        <div class="phone-mock" role="img" aria-label="Ilustração do aplicativo de rastreamento no celular">
          <div class="phone-screen">
            <div class="mock-map">
              <span class="mock-road r1"></span><span class="mock-road r2"></span><span class="mock-road r3"></span>
              <span class="mock-pin"><?= icon('map-pin') ?></span>
            </div>
            <div class="mock-card">
              <span class="mock-line w70"></span><span class="mock-line w40"></span>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
