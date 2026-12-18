<?php $vehicle = in_array($planFilter, ['carro', 'moto', 'frota'], true) ? $planFilter : ''; ?>
<section class="section" id="destaque">
  <div class="container">
    <div class="panel">
      <div class="panel-copy">
        <?php if (t('panel.kicker') !== ''): ?><p class="pill"><span class="dot"></span><?= e(t('panel.kicker')) ?></p><?php endif; ?>
        <h2 class="panel-title"><?= hl(t('panel.title')) ?></h2>
        <?php if (t('panel.text') !== ''): ?><p class="panel-text"><?= e(fill(t('panel.text'))) ?></p><?php endif; ?>
        <?php $calloutBig = fill(t('panel.callout_big')); $calloutText = fill(t('panel.callout')); ?>
        <?php if ($calloutText !== '' && (t('panel.callout_big') === '' || $calloutBig !== '')): ?>
        <div class="panel-callout">
          <?php if ($calloutBig !== ''): ?><span class="callout-big"><?= e($calloutBig) ?></span><?php endif; ?>
          <p><?= e($calloutText) ?></p>
        </div>
        <?php endif; ?>
        <div class="panel-actions">
          <a class="btn btn-primary" href="<?= e(wa_href('destaque', null, $vehicle)) ?>" rel="nofollow" data-wa><?= icon('whatsapp') ?> <?= e(t('panel.button', 'Fazer minha cotação')) ?></a>
          <?php if ($page['show_plans']): ?><a class="link-arrow" href="#planos">Ver os planos <?= icon('arrow-right') ?></a><?php endif; ?>
        </div>
        <?php if (t('panel.note') !== ''): ?><p class="panel-note"><?= e(fill(t('panel.note'))) ?></p><?php endif; ?>
      </div>
      <?php if ($features): ?>
      <div class="panel-grid">
        <?php foreach ($features as $k => $f): ?>
        <article class="mini-card<?= $k === 0 ? ' is-hot' : '' ?>">
          <span class="mini-icon"><?= icon($f['icon']) ?></span>
          <div>
            <h3><?= e($f['title']) ?></h3>
            <?php if ($f['description']): ?><p><?= e(fill($f['description'])) ?></p><?php endif; ?>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
      <span class="panel-watermark" aria-hidden="true">GPS</span>
    </div>
  </div>
</section>
