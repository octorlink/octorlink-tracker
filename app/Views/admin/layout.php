<?php
use App\Core\Auth;
$user = Auth::user();
$current = '/' . trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$nav = [
    ['Início', '/admin', 'home'],
    ['Planos', '/admin/planos', 'tag'],
    ['Banners', '/admin/banners', 'layers'],
    ['Textos', '/admin/textos', 'type'],
    ['Benefícios', '/admin/beneficios', 'check'],
    ['Imagens', '/admin/imagens', 'image'],
    ['Perguntas frequentes', '/admin/perguntas', 'help'],
    ['Depoimentos', '/admin/depoimentos', 'star'],
    ['Páginas', '/admin/paginas', 'file'],
    '—SEO',
    ['SEO das páginas', '/admin/seo-paginas', 'search'],
    ['SEO geral', '/admin/seo', 'settings'],
    ['Redirecionamentos 301', '/admin/redirecionamentos', 'redirect'],
    '—Contato e conversão',
    ['WhatsApp', '/admin/whatsapp', 'whatsapp'],
    ['Cliques no WhatsApp', '/admin/cliques', 'chart'],
    ['Contato', '/admin/contato', 'mail'],
];
if (Auth::isAdmin()) {
    $nav[] = '—Administração';
    $nav[] = ['Configurações', '/admin/configuracoes', 'settings'];
    $nav[] = ['Usuários', '/admin/usuarios', 'users'];
    $nav[] = ['Histórico', '/admin/historico', 'clock'];
}
$isActive = function ($href) use ($current) {
    return $href === '/admin' ? $current === '/admin' : ($current === $href || strpos($current, $href . '/') === 0);
};
?><!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="csrf-token" content="<?= e(App\Core\Csrf::token()) ?>">
<title><?= e($title ?? 'Painel') ?> | Painel OctorLink Tracker</title>
<link rel="icon" href="/assets/img/icon-512.png">
<link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body class="admin">
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <a href="/admin"><img src="/assets/img/logo-tracker-branco.webp" alt="OctorLink Tracker" width="228" height="32"></a>
    <span class="sidebar-tag">Painel</span>
  </div>
  <nav class="sidebar-nav">
    <?php foreach ($nav as $item): ?>
      <?php if (is_string($item)): ?>
        <p class="nav-heading"><?= e(substr($item, strlen('—'))) ?></p>
      <?php else: ?>
        <a href="<?= e($item[1]) ?>" class="<?= $isActive($item[1]) ? 'active' : '' ?>"><?= icon($item[2]) ?><span><?= e($item[0]) ?></span></a>
      <?php endif; ?>
    <?php endforeach; ?>
  </nav>
</aside>
<div class="main">
  <header class="topbar">
    <button class="menu-btn" type="button" data-toggle-sidebar aria-label="Abrir menu"><?= icon('menu') ?></button>
    <h1 class="topbar-title"><?= e($title ?? '') ?></h1>
    <div class="topbar-actions">
      <a class="btn btn-ghost btn-sm" href="/" target="_blank" rel="noopener"><?= icon('external') ?> Ver site</a>
      <a class="user-chip" href="/admin/conta" title="Minha conta"><?= icon('user') ?><span><?= e($user['name'] ?? '') ?></span></a>
      <form method="post" action="/admin/logout" class="inline">
        <?= csrf_field() ?>
        <button class="btn btn-ghost btn-sm" type="submit" title="Sair"><?= icon('logout') ?> Sair</button>
      </form>
    </div>
  </header>
  <div class="content">
    <?php foreach (flash() as $f): ?>
      <div class="alert alert-<?= e($f['type']) ?>" role="status"><?= e($f['message']) ?></div>
    <?php endforeach; ?>
    <?= $content ?>
  </div>
</div>
<div class="overlay" data-toggle-sidebar></div>
<script src="<?= e(asset('js/admin.js')) ?>" defer></script>
</body>
</html>
