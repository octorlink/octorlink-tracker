<?php $vehicle = in_array($planFilter, ['carro', 'moto', 'frota'], true) ? $planFilter : ''; ?>
<section class="section" id="atendimento">
  <div class="container">
    <div class="cta-box">
      <span class="corner tl"></span><span class="corner tr"></span><span class="corner bl"></span><span class="corner br"></span>
      <?php if (t('cta.kicker') !== ''): ?><p class="kicker"><?= e(t('cta.kicker')) ?></p><?php endif; ?>
      <h2><?= hl(t('cta.title')) ?></h2>
      <?php if (t('cta.text')): ?><p><?= e(fill(t('cta.text'))) ?></p><?php endif; ?>
      <a class="btn btn-primary btn-lg" href="<?= e(wa_href('chamada-final', null, $vehicle)) ?>" rel="nofollow" data-wa><?= icon('whatsapp') ?> <?= e(t('cta.button', 'Falar no WhatsApp')) ?></a>
    </div>
  </div>
</section>
