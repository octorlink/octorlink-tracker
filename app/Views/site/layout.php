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
<meta property="og:type" content="<?= e($seo['og_type'] ?? 'website') ?>">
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
<meta name="theme-color" content="#140a26">
<link rel="icon" href="<?= e($favicon) ?>">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
<link rel="preload" as="image" href="<?= e(logo_url(false, 'light')) ?>">
<link rel="preload" as="font" type="font/woff2" href="/assets/fonts/sora.woff2" crossorigin>
<link rel="preload" as="font" type="font/woff2" href="/assets/fonts/inter.woff2" crossorigin>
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
<?php if (!empty($preview)): ?>
<div class="preview-bar" role="status"><strong>Pré-visualização</strong> · <?= e($preview) ?> · esta página não é indexada e só aparece para quem está logado no painel.</div>
<?php endif; ?>
<a class="skip-link" href="#conteudo">Pular para o conteúdo</a>
<?php $announceText = fill(t('announce.text')); ?>
<?php if ($announceText !== ''): ?>
<div class="announce">
  <div class="container announce-inner">
    <?php if (t('announce.badge') !== ''): ?><span class="announce-badge"><?= e(t('announce.badge')) ?></span><?php endif; ?>
    <span class="announce-text"><?= e($announceText) ?></span>
    <?php if (t('announce.link') !== ''): ?><a href="/#planos"><?= e(t('announce.link')) ?> <?= icon('arrow-right') ?></a><?php endif; ?>
  </div>
</div>
<?php endif; ?>
<header class="site-header" id="topo">
  <div class="container header-inner">
    <a href="/" class="brand" aria-label="<?= e($siteName) ?> - página inicial">
      <img src="<?= e(logo_url(false, 'light')) ?>" alt="<?= e($siteName) ?>" width="228" height="32">
      <?php if (t('header.tagline') !== ''): ?><span class="brand-tagline"><?= e(t('header.tagline')) ?></span><?php endif; ?>
    </a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-principal" aria-label="Abrir menu"><?= icon('menu') ?></button>
    <nav class="main-nav" id="menu-principal" aria-label="Menu principal">
      <ul>
        <?php foreach ($menu as $m): $href = page_url($m['slug']); ?>
          <li><a href="<?= e($href) ?>"<?= $currentPath === $href ? ' aria-current="page"' : '' ?>><?= e($m['menu_label'] ?: $m['title']) ?></a></li>
        <?php endforeach; ?>
        <li><a href="/#planos">Planos</a></li>
        <?php if (App\Core\DB::value("SELECT 1 FROM posts WHERE status = 'published' AND (published_at IS NULL OR published_at <= NOW()) LIMIT 1")): ?>
          <li><a href="/blog/"<?= strpos($currentPath, '/blog/') === 0 ? ' aria-current="page"' : '' ?>>Blog</a></li>
        <?php endif; ?>
        <?php foreach (nav_extra_links() as $xl): ?>
          <li><a href="<?= e($xl[1]) ?>"<?= $xl[2] ? ' target="_blank" rel="noopener"' : '' ?>><?= e($xl[0]) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <?php $quote = trim((string) setting('quote_link')); ?>
      <?php if ($quote !== ''): ?>
      <a class="btn btn-primary btn-sm" href="<?= e($quote) ?>"<?= preg_match('~^https?://~i', $quote) ? ' target="_blank" rel="noopener"' : '' ?>><?= e(t('header.cta', 'Orçamento')) ?></a>
      <?php else: ?>
      <a class="btn btn-primary btn-sm" href="<?= e(wa_href('cabecalho')) ?>" rel="nofollow" data-wa><?= e(t('header.cta', 'Orçamento')) ?></a>
      <?php endif; ?>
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
      <?php $appAndroid = setting('app_android_url'); $appIos = setting('app_ios_url'); ?>
      <?php if ($appAndroid || $appIos): ?>
      <p class="footer-app-title">Baixe o aplicativo</p>
      <div class="store-badges">
        <?php if ($appAndroid): ?><a class="store-badge" href="<?= e($appAndroid) ?>" target="_blank" rel="noopener" data-app="android"><?= icon('play') ?><span><small>Disponível no</small>Google Play</span></a><?php endif; ?>
        <?php if ($appIos): ?><a class="store-badge" href="<?= e($appIos) ?>" target="_blank" rel="noopener" data-app="ios"><?= icon('apple') ?><span><small>Baixar na</small>App Store</span></a><?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
    <?php
      // Links internos para SEO: páginas de serviço e páginas por cidade publicadas
      $footerPages = App\Core\DB::all("SELECT slug, title FROM pages WHERE status = 'published' AND template = 'landing' AND slug <> '' ORDER BY menu_order, title");
      $isCity = function ($fp) { return strpos($fp['slug'], 'rastreador-veicular-em-') === 0 || strpos($fp['slug'], 'rastreador-veicular/') === 0; };
      $cityPages = array_filter($footerPages, $isCity);
      $servicePages = array_filter($footerPages, function ($fp) use ($isCity) { return !$isCity($fp) && strpos($fp['slug'], '/') === false; });
    ?>
    <div>
      <h2 class="footer-title">Serviços em Eunápolis</h2>
      <ul class="footer-links">
        <?php foreach ($servicePages as $fp): ?><li><a href="<?= e(page_url($fp['slug'])) ?>"><?= e($fp['title']) ?></a></li><?php endforeach; ?>
        <li><a href="/#planos">Planos do rastreador</a></li>
        <?php if (App\Core\DB::value("SELECT 1 FROM posts WHERE status = 'published' AND (published_at IS NULL OR published_at <= NOW()) LIMIT 1")): ?><li><a href="/blog/">Blog</a></li><?php endif; ?>
      </ul>
    </div>
    <?php if ($cityPages): ?>
    <div>
      <h2 class="footer-title">Rastreador veicular por cidade</h2>
      <ul class="footer-links">
        <?php foreach ($cityPages as $fp): ?><li><a href="<?= e(page_url($fp['slug'])) ?>"><?= e($fp['title']) ?></a></li><?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>
    <div>
      <h2 class="footer-title">Contato</h2>
      <ul class="footer-links">
        <li><a href="<?= e(wa_href('rodape')) ?>" rel="nofollow" data-wa>WhatsApp<?= setting('contact_phone') ? ': ' . e(setting('contact_phone')) : '' ?></a></li>
        <?php if (setting('whatsapp_number_secondary')): ?><li><a href="<?= e(wa_href('rodape-secundario') . '&numero=2') ?>" rel="nofollow" data-wa>WhatsApp (<?= e(setting('whatsapp_secondary_label', 'atendimento')) ?>)</a></li><?php endif; ?>
        <?php $ftel = preg_replace('/\D+/', '', (string) setting('contact_phone')); if (strlen($ftel) >= 10): ?><li><a href="tel:+<?= (strlen($ftel) <= 11 ? '55' : '') . e($ftel) ?>">Ligar: <?= e(setting('contact_phone')) ?></a></li><?php endif; ?>
        <?php if (setting('contact_email')): ?><li><a href="mailto:<?= e(setting('contact_email')) ?>"><?= e(setting('contact_email')) ?></a></li><?php endif; ?>
        <?php if (setting('contact_address')): ?><li><?= e(setting('contact_address')) ?></li><?php endif; ?>
        <?php if (setting('contact_city')): ?><li><?= e(setting('contact_city')) ?><?= setting('contact_state') ? ' - ' . e(setting('contact_state')) : '' ?></li><?php endif; ?>
        <?php if (setting('instagram_url')): ?><li><a href="<?= e(setting('instagram_url')) ?>" target="_blank" rel="noopener">Instagram</a></li><?php endif; ?>
        <?php if (setting('facebook_url')): ?><li><a href="<?= e(setting('facebook_url')) ?>" target="_blank" rel="noopener">Facebook</a></li><?php endif; ?>
        <?php if (setting('octorlink_site_url')): ?><li><a href="<?= e(setting('octorlink_site_url')) ?>" target="_blank" rel="noopener">Internet fibra OctorLink</a></li><?php endif; ?>
        <li><a href="/politica-de-privacidade/">Política de privacidade</a></li>
      </ul>
    </div>
  </div>
  <?php if (!empty($breadcrumb)): ?>
  <div class="container">
    <nav class="breadcrumb" aria-label="Você está em">
      <?php foreach ($breadcrumb as $i => $bc): ?>
        <?php if ($i > 0): ?><span>/</span><?php endif; ?>
        <?php if ($i < count($breadcrumb) - 1): ?><a href="<?= e($bc[1]) ?>"><?= e($bc[0]) ?></a><?php else: ?><span aria-current="page"><?= e($bc[0]) ?></span><?php endif; ?>
      <?php endforeach; ?>
    </nav>
  </div>
  <?php endif; ?>
  <div class="footer-bottom">
    <div class="container footer-bottom-inner">
      <p>© <?= date('Y') ?> <?= e(setting('company_name', 'OctorLink')) ?><?= setting('company_cnpj') ? ' · CNPJ ' . e(setting('company_cnpj')) : '' ?> · <?= e(t('footer.copyright')) ?></p>
      <a class="footer-wa" href="<?= e(wa_href('rodape-final')) ?>" rel="nofollow" data-wa><?= icon('whatsapp') ?> Fale no WhatsApp</a>
    </div>
  </div>
</footer>

<a class="wa-float" href="<?= e(wa_href('flutuante')) ?>" rel="nofollow" data-wa aria-label="<?= e(setting('whatsapp_float_label', 'Fale no WhatsApp')) ?>">
  <?= icon('whatsapp') ?>
</a>
<script src="<?= e(asset('js/site.js')) ?>" defer></script>
</body>
</html>
