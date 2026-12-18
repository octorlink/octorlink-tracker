<?php
$vehicle = in_array($planFilter, ['carro', 'moto', 'frota'], true) ? $planFilter : '';
if ($isHome && $banners): ?>
<section class="hero hero-home" aria-label="Destaques">
  <div class="hero-slider" data-slider>
    <?php foreach ($banners as $i => $b): ?>
    <div class="hero-slide<?= $i === 0 ? ' is-active' : '' ?>"<?= $i > 0 ? ' aria-hidden="true"' : '' ?>>
      <?php if ($b['image_id']): $m = media($b['image_id']); $mm = media($b['image_mobile_id']); ?>
        <picture class="hero-bg">
          <?php if ($mm): ?><source media="(max-width: 700px)" srcset="<?= e('/uploads/' . $mm['file']) ?>"><?php endif; ?>
          <?= media_img($b['image_id'], '', $i > 0) ?>
        </picture>
      <?php endif; ?>
      <div class="container hero-content">
        <?php if ($i === 0): ?><h1 class="hero-kicker"><?= e($page['h1']) ?></h1><?php else: ?><p class="hero-kicker"><?= e($page['h1']) ?></p><?php endif; ?>
        <p class="hero-title"><?= e(fill($b['title'])) ?></p>
        <?php if ($b['subtitle'] !== ''): ?><p class="hero-text"><?= e(fill($b['subtitle'])) ?></p><?php endif; ?>
        <div class="hero-actions">
          <?php if ($b['button_link'] !== ''): ?>
            <a class="btn btn-primary btn-lg" href="<?= e($b['button_link']) ?>"><?= e($b['button_text'] ?: 'Saiba mais') ?></a>
          <?php else: ?>
            <a class="btn btn-whatsapp btn-lg" href="<?= e(wa_href('banner')) ?>" rel="nofollow" data-wa><?= icon('whatsapp') ?> <?= e($b['button_text'] ?: 'Falar no WhatsApp') ?></a>
          <?php endif; ?>
          <?php if ($page['show_plans']): ?><a class="btn btn-ghost btn-lg" href="#planos">Ver planos</a><?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php if (count($banners) > 1): ?>
      <div class="hero-dots" role="tablist">
        <?php foreach ($banners as $i => $b): ?><button type="button" class="<?= $i === 0 ? 'is-active' : '' ?>" aria-label="Banner <?= $i + 1 ?>" data-slide="<?= $i ?>"></button><?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
  <?php if (empty($banners[0]['image_id'])): ?>
  <div class="hero-visual" aria-hidden="true">
    <div class="phone-mock"><div class="phone-screen"><div class="mock-map"><span class="mock-road r1"></span><span class="mock-road r2"></span><span class="mock-road r3"></span><span class="mock-pin"><?= icon('map-pin') ?></span></div><div class="mock-card"><span class="mock-line w70"></span><span class="mock-line w40"></span></div></div></div>
  </div>
  <?php endif; ?>
  <div class="hero-glow" aria-hidden="true"></div>
</section>
<?php else:
  $heroImg = $page['hero_image_id'] ?: ($banners[0]['image_id'] ?? null);
  $parts = explode('/', $page['slug']);
  $parent = count($parts) > 1 ? App\Models\Page::findPublishedBySlug($parts[0]) : null;
?>
<section class="page-hero<?= $page['template'] === 'simple' ? ' page-hero-sm' : '' ?>">
  <?php if ($heroImg): ?><div class="hero-bg"><?= media_img($heroImg, '', false) ?></div><?php endif; ?>
  <div class="container hero-content">
    <?php if (!$isHome): ?>
    <nav class="breadcrumb" aria-label="Você está em">
      <a href="/">Início</a>
      <?php if ($parent): ?><span>/</span><a href="<?= e(page_url($parent['slug'])) ?>"><?= e($parent['title']) ?></a><?php endif; ?>
      <span>/</span><span aria-current="page"><?= e($page['title']) ?></span>
    </nav>
    <?php endif; ?>
    <h1><?= e($page['h1'] ?: $page['title']) ?></h1>
    <?php if ($page['intro']): ?><p class="hero-text"><?= e(fill($page['intro'])) ?></p><?php endif; ?>
    <?php if ($page['template'] !== 'simple'): ?>
    <div class="hero-actions">
      <a class="btn btn-whatsapp btn-lg" href="<?= e(wa_href('topo-pagina', null, $vehicle)) ?>" rel="nofollow" data-wa><?= icon('whatsapp') ?> <?= $vehicle === 'frota' ? 'Solicitar proposta' : 'Contratar pelo WhatsApp' ?></a>
      <?php if ($page['show_plans']): ?><a class="btn btn-ghost btn-lg" href="#planos">Ver planos</a><?php endif; ?>
    </div>
    <?php endif; ?>
  </div>
  <div class="hero-glow" aria-hidden="true"></div>
</section>
<?php endif; ?>
