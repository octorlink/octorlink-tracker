<div class="divider" aria-hidden="true"><span></span></div>
<section class="section" id="como-funciona">
  <div class="container">
    <div class="section-head">
      <?php if (t('how.kicker') !== ''): ?><p class="kicker"><?= e(t('how.kicker')) ?></p><?php endif; ?>
      <h2><?= hl(t('how.title')) ?></h2>
      <?php if (t('how.subtitle')): ?><p><?= e(fill(t('how.subtitle'))) ?></p><?php endif; ?>
    </div>
    <?php $steps = []; for ($i = 1; $i <= 4; $i++) { if (t("how.step{$i}_title") !== '') $steps[] = [t("how.step{$i}_title"), t("how.step{$i}_text")]; } ?>
    <ol class="steps steps-<?= count($steps) ?>">
      <?php foreach ($steps as $k => $st): ?>
      <li class="step">
        <span class="step-num"><?= sprintf('%02d', $k + 1) ?></span>
        <h3><?= e($st[0]) ?></h3>
        <p><?= e(fill($st[1])) ?></p>
        <?php if ($k < count($steps) - 1): ?><span class="step-arrow" aria-hidden="true"><?= icon('chevron-right') ?></span><?php endif; ?>
      </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
