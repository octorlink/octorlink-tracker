<?php if (trim(t('home.intro_text')) !== ''): ?>
<section class="section section-tight" id="rastreamento">
  <div class="container narrow">
    <div class="glass-card prose">
      <?php $paras = preg_split("/\n\s*\n/", trim(fill(t('home.intro_text'), false))); ?>
      <?php foreach ($paras as $k => $para): ?>
        <p><?php if ($k === 0 && t('home.intro_title') !== ''): ?><strong><?= e(t('home.intro_title')) ?></strong> <?php endif; ?><?= nl2br(e($para)) ?></p>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
