<?php
/** @var array $seo @var string $schema @var array $menu @var string $content */
$siteName = setting('site_name', 'OctorLink Tracker');
$gtm = preg_replace('/[^A-Z0-9\-]/', '', strtoupper(setting('gtm_id')));
$ga = preg_replace('/[^A-Z0-9\-]/', '', strtoupper(setting('ga_measurement_id')));
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$favicon = media_url(setting('favicon_id')) ?: '/assets/img/icon-512.png';
?><!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($seo['title']) ?></title>
<?php if ($seo['description'] !== ''): ?><meta name="description" content="<?= e($seo['description']) ?>"><?php endif; ?>
<meta name="robots" content="<?= e($seo['robots']) ?>">
<?php if ($seo['canonical'] !== ''): ?><link rel="canonical" href="<?= e($seo['canonical']) ?>"><?php endif; ?>
<?php if ($seo['og_title'] !== ''): ?>
<meta property="og:type" content="website">
<meta property="og:locale" content="pt_BR">
<meta property="og:site_name" content="<?= e($siteName) ?>">
<meta property="og:title" content="<?= e($seo['og_title']) ?>">
<meta property="og:description" content="<?= e($seo['og_description']) ?>">
<meta property="og:url" content="<?= e($seo['canonical'] ?: $seo['url']) ?>">
<meta property="og:image" content="<?= e($seo['og_image']) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($seo['og_title']) ?>">
<meta name="twitter:description" content="<?= e($seo['og_description']) ?>">
<meta name="twitter:image" content="<?= e($seo['og_image']) ?>">
<?php endif; ?>
<?php if (setting('google_site_verification')): ?><meta name="google-site-verification" content="<?= e(setting('google_site_verification')) ?>"><?php endif; ?>
<meta name="theme-color" content="#5E2A85">
<link rel="icon" href="<?= e($favicon) ?>">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
<link rel="preload" as="image" href="<?= e(logo_url()) ?>">
<link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
<?php if ($schema): ?><script type="application/ld+json"><?= $schema ?></script><?php endif; ?>
<?php if ($gtm): ?>
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?= e($gtm) ?>');</script>
<?php elseif ($ga): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($ga) ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= e($ga) ?>');</script>
<?php endif; ?>
</head>
<body>
<a class="skip-link" href="#conteudo">Pular para o conteúdo</a>
<header class="site-header" id="topo">
  <div class="container header-inner">
    <a href="/" class="brand" aria-label="<?= e($siteName) ?> - página inicial">
      <img src="<?= e(logo_url()) ?>" alt="<?= e($siteName) ?>" width="228" height="32">
    </a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-principal" aria-label="Abrir menu"><?= icon('menu') ?></button>
    <nav class="main-nav" id="menu-principal" aria-label="Menu principal">
      <ul>
        <?php foreach ($menu as $m): $href = page_url($m['slug']); ?>
          <li><a href="<?= e($href) ?>"<?= $currentPath === $href ? ' aria-current="page"' : '' ?>><?= e($m['menu_label'] ?: $m['title']) ?></a></li>
        <?php endforeach; ?>
        <li><a href="/#planos">Planos</a></li>
      </ul>
      <a class="btn btn-whatsapp btn-sm" href="<?= e(wa_href('cabecalho')) ?>" rel="nofollow" data-wa><?= icon('whatsapp') ?> <?= e(t('header.cta', 'Contratar')) ?></a>
    </nav>
  </div>
</header>

<main id="conteudo">
<?= $content ?>
</main>

<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-brand">
      <img src="<?= e(logo_url(false, 'light')) ?>" alt="<?= e($siteName) ?>" width="228" height="32" loading="lazy">
      <p><?= e(t('footer.about')) ?></p>
      <?php if (setting('instagram_url') || setting('facebook_url')): ?>
      <p class="social">
        <?php if (setting('instagram_url')): ?><a href="<?= e(setting('instagram_url')) ?>" target="_blank" rel="noopener">Instagram</a><?php endif; ?>
        <?php if (setting('facebook_url')): ?><a href="<?= e(setting('facebook_url')) ?>" target="_blank" rel="noopener">Facebook</a><?php endif; ?>
      </p>
      <?php endif; ?>
    </div>
    <div>
      <h2 class="footer-title">Rastreamento</h2>
      <ul class="footer-links">
        <?php foreach ($menu as $m): ?><li><a href="<?= e(page_url($m['slug'])) ?>"><?= e($m['menu_label'] ?: $m['title']) ?></a></li><?php endforeach; ?>
        <li><a href="/rastreador-veicular/eunapolis/">Rastreador em Eunápolis</a></li>
      </ul>
    </div>
    <div>
      <h2 class="footer-title">Contato</h2>
      <ul class="footer-links">
        <li><a href="<?= e(wa_href('rodape')) ?>" rel="nofollow" data-wa>WhatsApp<?= setting('contact_phone') ? ': ' . e(setting('contact_phone')) : '' ?></a></li>
        <?php if (setting('contact_email')): ?><li><a href="mailto:<?= e(setting('contact_email')) ?>"><?= e(setting('contact_email')) ?></a></li><?php endif; ?>
        <?php if (setting('contact_address')): ?><li><?= e(setting('contact_address')) ?></li><?php endif; ?>
        <?php if (setting('contact_city')): ?><li><?= e(setting('contact_city')) ?><?= setting('contact_state') ? ' - ' . e(setting('contact_state')) : '' ?></li><?php endif; ?>
        <?php if (setting('business_hours')): ?><li><?= e(setting('business_hours')) ?></li><?php endif; ?>
        <?php if (setting('octorlink_site_url')): ?><li><a href="<?= e(setting('octorlink_site_url')) ?>" target="_blank" rel="noopener">Internet fibra OctorLink</a></li><?php endif; ?>
      </ul>
    </div>
  </div>
  <div class="container footer-bottom">
    <p>© <?= date('Y') ?> <?= e(setting('company_name', 'OctorLink')) ?><?= setting('company_cnpj') ? ' · CNPJ ' . e(setting('company_cnpj')) : '' ?>. <?= e(t('footer.copyright')) ?></p>
    <p><a href="/politica-de-privacidade/">Política de privacidade</a></p>
  </div>
</footer>

<a class="wa-float" href="<?= e(wa_href('flutuante')) ?>" rel="nofollow" data-wa aria-label="<?= e(setting('whatsapp_float_label', 'Fale no WhatsApp')) ?>">
  <?= icon('whatsapp') ?><span><?= e(setting('whatsapp_float_label', 'Fale no WhatsApp')) ?></span>
</a>
<script src="<?= e(asset('js/site.js')) ?>" defer></script>
</body>
</html>
