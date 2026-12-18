<section class="section" id="perguntas-frequentes">
  <div class="container narrow">
    <div class="section-head"><h2><?= e(t('faq.title')) ?></h2></div>
    <div class="faq-list">
      <?php foreach ($faqs as $i => $f): ?>
      <details class="faq-item"<?= $i === 0 ? ' open' : '' ?>>
        <summary><?= e($f['question']) ?></summary>
        <div class="faq-answer"><?= paragraphs(fill($f['answer'])) ?></div>
      </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
