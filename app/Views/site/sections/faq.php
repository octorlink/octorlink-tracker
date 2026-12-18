<section class="section" id="perguntas-frequentes">
  <div class="container narrow-sm">
    <div class="section-head">
      <?php if (t('faq.kicker') !== ''): ?><p class="kicker"><?= e(t('faq.kicker')) ?></p><?php endif; ?>
      <h2><?= hl(t('faq.title')) ?></h2>
      <?php if (t('faq.subtitle') !== ''): ?><p><?= e(fill(t('faq.subtitle'))) ?></p><?php endif; ?>
    </div>
    <div class="faq-list">
      <?php foreach ($faqs as $f): ?>
      <details class="faq-item">
        <summary><?= e($f['question']) ?><span class="faq-plus" aria-hidden="true"><?= icon('plus') ?></span></summary>
        <div class="faq-answer"><?= paragraphs(fill($f['answer'], false)) ?></div>
      </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
