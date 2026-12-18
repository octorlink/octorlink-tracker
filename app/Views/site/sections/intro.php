<section class="section intro" id="rastreamento">
  <div class="container narrow center">
    <?php if (t('home.intro_kicker')): ?><p class="kicker"><?= e(t('home.intro_kicker')) ?></p><?php endif; ?>
    <h2><?= e(t('home.intro_title')) ?></h2>
    <div class="lead"><?= paragraphs(fill(t('home.intro_text'))) ?></div>
  </div>
</section>
