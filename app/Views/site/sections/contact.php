<?php
$cards = [];
$cards[] = ['phone', 'WhatsApp / Telefone', setting('contact_phone') ?: 'Falar no WhatsApp', wa_href('contato'), true];
if (setting('contact_email')) $cards[] = ['mail', 'E-mail', setting('contact_email'), 'mailto:' . setting('contact_email'), false];
if (setting('business_hours')) {
    $cards[] = ['clock', 'Horários', setting('business_hours'), '', false];
} elseif (setting('instagram_url')) {
    $handle = '@' . trim((string) parse_url(setting('instagram_url'), PHP_URL_PATH), '/');
    $cards[] = ['instagram', 'Instagram', $handle !== '@' ? $handle : 'Instagram', setting('instagram_url'), false];
}
if (setting('contact_address')) $cards[] = ['map-pin', 'Endereço', setting('contact_address'), '', false];
?>
<section class="section" id="contato">
  <div class="container">
    <div class="section-head">
      <?php if (t('contact.kicker') !== ''): ?><p class="kicker"><?= e(t('contact.kicker')) ?></p><?php endif; ?>
      <h2><?= hl(t('contact.title')) ?></h2>
      <?php if (t('contact.subtitle') !== ''): ?><p><?= e(fill(t('contact.subtitle'))) ?></p><?php endif; ?>
    </div>
    <div class="contact-box">
      <div class="contact-grid contact-count-<?= min(count($cards), 4) ?>">
        <?php foreach ($cards as $c): ?>
        <div class="contact-card">
          <span class="mini-icon"><?= icon($c[0]) ?></span>
          <p class="contact-label"><?= e($c[1]) ?></p>
          <?php if ($c[3] !== ''): ?>
            <a href="<?= e($c[3]) ?>"<?= $c[4] ? ' rel="nofollow" data-wa' : ($c[0] === 'instagram' ? ' target="_blank" rel="noopener"' : '') ?>><?= nl2br(e($c[2])) ?></a>
          <?php else: ?>
            <p><?= nl2br(e($c[2])) ?></p>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
