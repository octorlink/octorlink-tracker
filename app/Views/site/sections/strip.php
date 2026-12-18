<?php $items = array_slice(lines(t('strip.items')), 0, 4); $icons = ['map-pin', 'phone', 'tool', 'headset']; ?>
<?php if ($items): ?>
<section class="section section-tight strip-section">
  <div class="container">
    <ul class="strip">
      <?php foreach ($items as $k => $it): ?>
      <li><span class="mini-icon"><?= icon($icons[$k % 4]) ?></span><?= e(fill($it)) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; ?>
