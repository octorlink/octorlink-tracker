<?php $showFiber = setting('plans_show_fiber_price', '1') === '1'; ?>
<section class="section section-plans" id="planos">
  <div class="container">
    <div class="section-head">
      <h2><?= e(t('plans.title')) ?></h2>
      <?php if (t('plans.subtitle')): ?><p><?= e(fill(t('plans.subtitle'))) ?></p><?php endif; ?>
    </div>
    <?php if (!$plans): ?>
      <div class="empty-plans">
        <p>Fale com a nossa equipe para conhecer as condições disponíveis para o seu veículo.</p>
        <a class="btn btn-whatsapp" href="<?= e(wa_href('planos-vazio', null, in_array($planFilter, ['carro','moto','frota'], true) ? $planFilter : '')) ?>" rel="nofollow" data-wa><?= icon('whatsapp') ?> Falar no WhatsApp</a>
      </div>
    <?php else: ?>
    <div class="plans-grid plans-count-<?= min(count($plans), 4) ?>">
      <?php foreach ($plans as $p): ?>
      <article class="plan-card<?= $p['is_featured'] ? ' is-featured' : '' ?>" id="plano-<?= e($p['slug']) ?>">
        <?php if ($p['badge'] !== ''): ?><span class="plan-badge"><?= e($p['badge']) ?></span><?php endif; ?>
        <?php if ($p['image_id']): ?><div class="plan-img"><?= media_img($p['image_id']) ?></div><?php endif; ?>
        <p class="plan-type"><?= e(vehicle_label($p['vehicle_type'])) ?></p>
        <h3 class="plan-name"><?= e($p['name']) ?></h3>
        <?php if ($p['description']): ?><p class="plan-desc"><?= e($p['description']) ?></p><?php endif; ?>

        <div class="plan-prices">
          <?php if ($showFiber && $p['price_fiber_client'] !== null && $p['price_fiber_client'] !== ''): ?>
          <div class="price-box price-fiber">
            <span class="price-label"><?= e(t('plans.fiber_label', 'Cliente fibra OctorLink')) ?></span>
            <span class="price"><small>R$</small><?= e(money_number($p['price_fiber_client'])) ?><small>/mês</small></span>
            <span class="price-note">Instalação: <?= ($p['install_fee_fiber'] === null || $p['install_fee_fiber'] === '') ? 'consulte' : ((float) $p['install_fee_fiber'] == 0 ? '<strong>grátis</strong>' : e(money($p['install_fee_fiber']))) ?></span>
            <?php if ($p['fiber_conditions'] !== ''): ?><span class="price-note"><?= e($p['fiber_conditions']) ?></span><?php endif; ?>
          </div>
          <?php endif; ?>
          <div class="price-box">
            <span class="price-label"><?= e(t('plans.regular_label', 'Sem internet OctorLink')) ?></span>
            <?php if ($p['promo_active']): ?>
              <span class="price-old">de <?= e(money($p['price_monthly'])) ?></span>
              <span class="price"><small>R$</small><?= e(money_number($p['price_promo'])) ?><small>/mês</small></span>
              <?php if ($p['promo_label'] !== '' || $p['promo_until']): ?><span class="price-promo"><?= e($p['promo_label'] ?: 'Promoção') ?><?= $p['promo_until'] ? ' até ' . e(date_br($p['promo_until'])) : '' ?></span><?php endif; ?>
            <?php else: ?>
              <span class="price"><small>R$</small><?= e(money_number($p['price_monthly'])) ?><small>/mês</small></span>
            <?php endif; ?>
            <span class="price-note">Instalação: <?= ($p['install_fee'] === null || $p['install_fee'] === '') ? 'consulte' : ((float) $p['install_fee'] == 0 ? '<strong>grátis</strong>' : e(money($p['install_fee']))) ?></span>
          </div>
        </div>

        <?php if ($p['benefits']): ?>
        <ul class="plan-benefits">
          <?php foreach ($p['benefits'] as $b): ?><li><?= icon('check') ?><?= e($b) ?></li><?php endforeach; ?>
        </ul>
        <?php endif; ?>
        <?php if ($p['comodato_text'] !== ''): ?><p class="plan-comodato"><?= icon('shield') ?> <?= e($p['comodato_text']) ?></p><?php endif; ?>

        <a class="btn btn-whatsapp btn-block" href="<?= e(wa_href('plano', $p['id'])) ?>" rel="nofollow" data-wa><?= icon('whatsapp') ?> <?= e(t('plans.button', 'Contratar pelo WhatsApp')) ?></a>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php if (t('plans.footnote')): ?><p class="plans-footnote"><?= e(fill(t('plans.footnote'))) ?></p><?php endif; ?>
  </div>
</section>
