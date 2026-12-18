<?php
$vehicle = in_array($planFilter, ['carro', 'moto', 'frota'], true) ? $planFilter : '';
$simple = $page['template'] === 'simple';
$h1 = $page['h1'] ?: $page['title'];
$appImg = t('app.image');
// Sem banner cadastrado, o topo usa o selo padrão e a introdução da página.
$slides = $banners ?: [[
    'title' => $isHome ? '' : t('hero.eyebrow'), 'subtitle' => $page['intro'], 'button_text' => '', 'button_link' => '',
    'image_id' => null, 'image_mobile_id' => null,
]];
if (!$isHome && !$banners) {
    $slides[0]['title'] = t('hero.eyebrow');
}
?>
<section class="hero<?= $simple ? ' hero-sm' : '' ?>" aria-label="Apresentação">
  <div class="hero-stars" aria-hidden="true"></div>
  <div class="container hero-grid"<?= count($slides) > 1 ? ' data-slider' : '' ?>>
    <?php foreach ($slides as $i => $b): $hasImg = !empty($b['image_id']); ?>
    <div class="hero-slide<?= $i === 0 ? ' is-active' : '' ?>"<?= $i > 0 ? ' aria-hidden="true"' : '' ?>>
      <div class="hero-copy">
        <?php if ($b['title'] !== ''): ?><p class="eyebrow"><span class="dot"></span><?= e(fill($b['title'])) ?></p><?php endif; ?>
        <?php if ($i === 0): ?><h1 class="hero-title"><?= hl($h1, true) ?></h1><?php else: ?><p class="hero-title"><?= hl($h1, true) ?></p><?php endif; ?>
        <?php if (!$simple): ?>
          <?php
            $text = trim((string) $b['subtitle']);
            $price = t('hero.price');
            // Esconde a frase de preço se não houver plano publicado para calcular o valor
            if ($price !== '' && strpos($price, '{menor_preco}') !== false && App\Models\Plan::priceTokens()['{menor_preco}'] === '') {
                $price = '';
            }
          ?>
          <?php if ($text !== '' || $price !== ''): ?>
          <p class="hero-text"><?= e(fill($text)) ?><?php if ($price !== ''): ?> <strong><?= e(fill($price)) ?></strong><?php endif; ?></p>
          <?php endif; ?>
          <div class="hero-actions">
            <?php if ($b['button_link'] !== ''): ?>
              <a class="btn btn-primary btn-lg" href="<?= e($b['button_link']) ?>"><?= e($b['button_text'] ?: 'Saiba mais') ?></a>
            <?php else: ?>
              <a class="btn btn-primary btn-lg" href="<?= e(wa_href($isHome ? 'banner' : 'topo-pagina', null, $vehicle)) ?>" rel="nofollow" data-wa><?= icon('whatsapp') ?> <?= e($b['button_text'] ?: ($vehicle === 'frota' ? 'Solicitar proposta' : 'Falar com a equipe no WhatsApp')) ?></a>
            <?php endif; ?>
            <?php if ($page['show_how'] && t('hero.secondary') !== ''): ?><a class="btn btn-outline btn-lg" href="#como-funciona"><?= e(t('hero.secondary')) ?> <?= icon('arrow-down') ?></a><?php endif; ?>
          </div>
          <?php if (t('hero.trust') !== ''): ?><p class="hero-trust"><?= icon('check') ?> <?= e(fill(t('hero.trust'))) ?></p><?php endif; ?>
        <?php elseif ($page['intro']): ?>
          <p class="hero-text"><?= e(fill($page['intro'], false)) ?></p>
        <?php endif; ?>
      </div>
      <?php if (!$simple): ?>
      <div class="hero-visual"<?= $hasImg ? '' : ' aria-hidden="true"' ?>>
        <?php if ($hasImg): $mm = media($b['image_mobile_id']); ?>
          <picture class="hero-img">
            <?php if ($mm): ?><source media="(max-width: 700px)" srcset="<?= e('/uploads/' . $mm['file']) ?>"><?php endif; ?>
            <?= media_img($b['image_id'], '', $i > 0) ?>
          </picture>
        <?php elseif ($appImg && media($appImg)): ?>
          <div class="phone-mock"><div class="phone-screen phone-shot"><?= media_img($appImg, '', $i > 0) ?></div></div>
        <?php else: ?>
          <div class="phone-mock">
            <div class="phone-screen">
              <div class="mock-status"><span>9:41</span><span class="mock-live"><i></i> <?= e(t('app.mock_label', 'OctorLink Tracker')) ?></span></div>
              <div class="mock-map">
                <span class="mock-road r1"></span><span class="mock-road r2"></span><span class="mock-road r3"></span><span class="mock-road r4"></span>
                <span class="mock-pulse"></span><span class="mock-pin"><?= icon('map-pin') ?></span>
              </div>
              <div class="mock-card">
                <span class="mock-chip">Localização</span>
                <strong>Eunápolis - BA</strong>
                <span class="mock-line w70"></span><span class="mock-line w40"></span>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
    <?php if (count($slides) > 1): ?>
      <div class="hero-dots">
        <?php foreach ($slides as $i => $b): ?><button type="button" class="<?= $i === 0 ? 'is-active' : '' ?>" aria-label="Destaque <?= $i + 1 ?>" data-slide="<?= $i ?>"></button><?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
