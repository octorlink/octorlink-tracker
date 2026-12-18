<section class="section" id="como-funciona">
  <div class="container">
    <div class="section-head">
      <h2><?= e(t('how.title')) ?></h2>
      <?php if (t('how.subtitle')): ?><p><?= e(t('how.subtitle')) ?></p><?php endif; ?>
    </div>
    <ol class="steps">
      <?php for ($i = 1; $i <= 4; $i++): if (!t("how.step{$i}_title")) continue; ?>
      <li class="step">
        <span class="step-num"><?= $i ?></span>
        <h3><?= e(t("how.step{$i}_title")) ?></h3>
        <p><?= e(t("how.step{$i}_text")) ?></p>
      </li>
      <?php endfor; ?>
    </ol>
  </div>
</section>
