<?php
$showFiber = setting('plans_show_fiber_price', '1') === '1';
// Nas páginas dos próprios planos o nome não vira link (evita link para a mesma página)
$linkPlans = strpos((string) ($page['slug'] ?? ''), 'planos/') !== 0;
$vehicle = in_array($planFilter, ['carro', 'moto', 'frota'], true) ? $planFilter : '';
$tokens = App\Models\Pricing::tokens();
$fee = function ($v) { return App\Models\Pricing::feeLabel($v); };
$conditions = App\Models\Pricing::publishedConditions();
?>
<div class="divider" aria-hidden="true"><span></span></div>
<section class="section" id="planos" data-plans-section>
  <div class="container">
    <div class="section-head">
      <?php if (t('plans.kicker') !== ''): ?><p class="kicker"><?= e(t('plans.kicker')) ?></p><?php endif; ?>
      <h2><?= hl(t('plans.title')) ?></h2>
      <?php if (t('plans.subtitle')): ?><p><?= e(fill(t('plans.subtitle'))) ?></p><?php endif; ?>
    </div>
    <?php if (!$plans): ?>
      <div class="glass-card center empty-plans">
        <p>Fale com a nossa equipe para conhecer as condições disponíveis para o seu veículo.</p>
        <a class="btn btn-primary" href="<?= e(wa_href('planos-vazio', null, $vehicle)) ?>" rel="nofollow" data-wa><?= icon('whatsapp') ?> Falar no WhatsApp</a>
      </div>
    <?php else: ?>
    <div class="plans-grid plans-count-<?= min(count($plans), 3) ?>">
      <?php foreach ($plans as $p): ?>
      <article class="plan-card<?= $p['is_featured'] ? ' is-featured' : '' ?>" id="plano-<?= e($p['slug']) ?>">
        <?php if ($p['badge'] !== ''): ?><span class="plan-badge">★ <?= e($p['badge']) ?></span><?php endif; ?>
        <?php if ($p['image_id']): ?>
          <div class="plan-img"><?= media_img($p['image_id']) ?></div>
        <?php else: ?>
          <span class="plan-emoji" aria-hidden="true"><?= e(App\Models\Plan::icon($p)) ?></span>
        <?php endif; ?>
        <h3 class="plan-name"><?php if ($linkPlans): ?><a href="<?= e(App\Models\Plan::url($p)) ?>"><?= e($p['name']) ?></a><?php else: ?><?= e($p['name']) ?><?php endif; ?></h3>
        <?php if ($p['description']): ?><p class="plan-desc"><?= e($p['description']) ?></p><?php endif; ?>
        <?php if ($p['benefits']): ?>
        <ul class="plan-benefits">
          <?php foreach ($p['benefits'] as $b): ?><li><?= icon('check') ?><?= e($b) ?></li><?php endforeach; ?>
        </ul>
        <?php endif; ?>
        <div class="plan-foot">
          <div class="plan-price-row">
            <?php if ($p['price_current'] === null): ?>
            <span class="price-label">Valor</span>
            <span class="plan-price plan-price-text"><?= e(App\Models\Pricing::missingText()) ?></span>
            <?php else: ?>
            <span class="price-label"><?= e(t('plans.price_label', 'A partir de')) ?></span>
            <span class="plan-price">
              <?php if ($p['promo_active']): ?><s><?= e(money($p['price_monthly'])) ?></s><?php endif; ?>
              <?= e(money($p['price_current'])) ?><small>/mês</small>
            </span>
            <?php endif; ?>
          </div>
          <?php if ($p['promo_active'] && ($p['promo_label'] !== '' || $p['promo_until'])): ?><p class="plan-promo"><?= e($p['promo_label'] ?: 'Promoção') ?><?= $p['promo_until'] ? ' até ' . e(date_br($p['promo_until'])) : '' ?></p><?php endif; ?>
          <?php if ($p['pricing_visible'] && $p['special_discount_text'] !== ''): ?><p class="plan-promo"><?= e($p['special_discount_text']) ?></p><?php endif; ?>
          <?php if ($p['price_current'] !== null): ?><p class="plan-meta">Instalação: <strong><?= e($fee($p['install_current'])) ?></strong><?php if ($p['install_promo_active'] && $p['install_promo_label'] !== ''): ?> · <?= e($p['install_promo_label']) ?><?= $p['install_promo_until'] ? ' até ' . e(date_br($p['install_promo_until'])) : '' ?><?php endif; ?></p><?php endif; ?>
          <?php if ($p['adhesion_current'] !== null): ?><p class="plan-meta">Adesão: <strong><?= e($fee($p['adhesion_current'])) ?></strong></p><?php endif; ?>
          <?php foreach ($p['price_items'] as $it): if ($it['price'] === null) continue; ?><p class="plan-meta"><?= e($it['label']) ?>: <strong><?= e($fee($it['price'])) ?></strong></p><?php endforeach; ?>
          <?php if ($showFiber && $p['price_fiber'] !== null): ?>
          <p class="plan-fiber"><?= icon('wifi') ?> <span><?= e(t('plans.fiber_label', 'Cliente fibra OctorLink')) ?>: <strong><?= e(money($p['price_fiber'])) ?>/mês</strong> · instalação <strong><?= e($p['install_fiber_current'] === null ? mb_strtolower(App\Models\Pricing::missingText()) : $fee($p['install_fiber_current'])) ?></strong><?php if ($p['adhesion_fiber_current'] !== null): ?> · adesão <strong><?= e($fee($p['adhesion_fiber_current'])) ?></strong><?php endif; ?><?php foreach ($p['price_items'] as $it): if ($it['price_fiber'] === null) continue; ?> · <?= e(mb_strtolower($it['label'])) ?> <strong><?= e($fee($it['price_fiber'])) ?></strong><?php endforeach; ?></span></p>
          <?php endif; ?>
          <?php if ($p['pricing_visible'] && $p['comodato_text'] !== ''): ?><p class="plan-meta"><?= e($p['comodato_text']) ?></p><?php endif; ?>
          <?php $btnText = $p['button_text'] !== '' ? $p['button_text'] : t('plans.button', 'Contratar pelo WhatsApp'); ?>
          <?php if ($p['contract_link'] !== ''): ?>
          <a class="btn btn-primary btn-block" href="<?= e($p['contract_link']) ?>" target="_blank" rel="nofollow noopener" data-contract data-plan="<?= e($p['name']) ?>"><?= e($btnText) ?> <?= icon('arrow-right') ?></a>
          <?php else: ?>
          <a class="btn btn-primary btn-block" href="<?= e(wa_href('plano', $p['id'])) ?>" rel="nofollow" data-wa data-contract data-plan="<?= e($p['name']) ?>"><?= icon('whatsapp') ?> <?= e($btnText) ?></a>
          <?php endif; ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php if ($showFiber && t('plans.callout_title') !== '' && $tokens['{preco_fibra}'] !== ''): ?>
    <div class="callout-bar">
      <div>
        <h3><?= e(t('plans.callout_title')) ?></h3>
        <p><?= e(fill(t('plans.callout_text'))) ?></p>
      </div>
      <div class="callout-price">
        <span class="price-label"><?= e(t('plans.callout_label')) ?></span>
        <span class="plan-price"><?= e($tokens['{preco_fibra}']) ?><small>/mês</small></span>
      </div>
    </div>
    <?php endif; ?>
    <?php $callout2Price = t('plans.callout2_price'); ?>
    <?php if (t('plans.callout2_title') !== '' && strpos($callout2Price, '{') !== false && fill($callout2Price) !== ''): ?>
    <div class="callout-bar">
      <div>
        <h3><?= e(t('plans.callout2_title')) ?></h3>
        <p><?= e(fill(t('plans.callout2_text'))) ?></p>
      </div>
      <div class="callout-price">
        <span class="price-label"><?= e(t('plans.callout2_label')) ?></span>
        <span class="plan-price"><?= e(fill(t('plans.callout2_price'))) ?><small>/mês</small></span>
      </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>
    <?php if ($plans && $conditions): ?>
    <div class="conditions-box" data-conditions>
      <h3><?= e(setting('cc_section_title', 'Condições comerciais')) ?></h3>
      <ul>
        <?php foreach ($conditions as $label => $text): ?><li><strong><?= e($label) ?>:</strong> <?= e($text) ?></li><?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>
    <?php if (fill(t('plans.footnote')) !== ''): ?><p class="plans-footnote"><?= e(fill(t('plans.footnote'))) ?></p><?php endif; ?>
  </div>
</section>
