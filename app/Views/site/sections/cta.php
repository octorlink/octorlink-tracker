<?php $vehicle = in_array($planFilter, ['carro', 'moto', 'frota'], true) ? $planFilter : ''; ?>
<section class="section cta-band">
  <div class="container center">
    <h2><?= e(t('cta.title')) ?></h2>
    <?php if (t('cta.text')): ?><p><?= e(fill(t('cta.text'))) ?></p><?php endif; ?>
    <a class="btn btn-whatsapp btn-lg" href="<?= e(wa_href('chamada-final', null, $vehicle)) ?>" rel="nofollow" data-wa><?= icon('whatsapp') ?> <?= e(t('cta.button', 'Falar no WhatsApp')) ?></a>
  </div>
</section>
