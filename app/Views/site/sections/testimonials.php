<section class="section section-soft" id="depoimentos">
  <div class="container">
    <div class="section-head"><h2><?= e(t('testimonials.title')) ?></h2></div>
    <div class="grid grid-3">
      <?php foreach ($testimonials as $d): ?>
      <figure class="testimonial">
        <div class="stars" aria-label="Nota <?= (int) $d['rating'] ?> de 5"><?php for ($i = 1; $i <= 5; $i++): ?><span class="<?= $i <= (int) $d['rating'] ? 'on' : '' ?>"><?= icon('star') ?></span><?php endfor; ?></div>
        <blockquote><?= nl2br(e($d['text'])) ?></blockquote>
        <figcaption>
          <?php if ($d['photo_id']): ?><?= media_img($d['photo_id'], 'avatar', true, $d['name']) ?><?php endif; ?>
          <span><strong><?= e($d['name']) ?></strong><?php if ($d['city']): ?><small><?= e($d['city']) ?></small><?php endif; ?></span>
        </figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
