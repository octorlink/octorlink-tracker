<?php /** @var array $posts @var int $pageNum @var int $pages @var string $blogTitle */ ?>
<section class="hero hero-sm" aria-label="Apresentação">
  <div class="hero-stars" aria-hidden="true"></div>
  <div class="container">
    <p class="eyebrow"><span class="dot"></span><?= e(t('blog.kicker', 'Conteúdo')) ?></p>
    <h1 class="hero-title"><?= hl($blogTitle, true) ?></h1>
    <?php if (t('blog.description') !== ''): ?><p class="hero-text"><?= e(t('blog.description')) ?></p><?php endif; ?>
  </div>
</section>
<section class="section section-tight">
  <div class="container">
    <?php if (!$posts): ?>
      <div class="glass-card center empty-plans">
        <p>Em breve, artigos sobre rastreamento veicular, segurança e gestão de frotas.</p>
        <a class="btn btn-primary" href="<?= e(wa_href('blog-vazio')) ?>" rel="nofollow" data-wa><?= icon('whatsapp') ?> Falar no WhatsApp</a>
      </div>
    <?php else: ?>
    <div class="post-grid">
      <?php foreach ($posts as $p): $href = page_url('blog/' . $p['slug']); ?>
      <article class="post-card">
        <?php if ($p['cover_id']): ?><a class="post-cover" href="<?= e($href) ?>" tabindex="-1" aria-hidden="true"><?= media_img($p['cover_id']) ?></a><?php endif; ?>
        <div class="post-card-body">
          <p class="post-meta"><?php if ($p['category'] !== ''): ?><span class="post-cat"><?= e($p['category']) ?></span><?php endif; ?><time datetime="<?= e(date('Y-m-d', strtotime($p['published_at'] ?: $p['created_at']))) ?>"><?= e(date_br($p['published_at'] ?: $p['created_at'])) ?></time></p>
          <h2 class="post-title"><a href="<?= e($href) ?>"><?= e($p['title']) ?></a></h2>
          <p><?= e(truncate(strip_tags(fill((string) ($p['excerpt'] ?: $p['body']), false)), 170)) ?></p>
          <a class="post-more" href="<?= e($href) ?>">Ler artigo <?= icon('arrow-right') ?></a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php if ($pages > 1): ?>
    <nav class="pager" aria-label="Páginas do blog">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <?php if ($i === $pageNum): ?><span aria-current="page"><?= $i ?></span><?php else: ?><a href="<?= e(page_url('blog') . ($i > 1 ? '?pagina=' . $i : '')) ?>"><?= $i ?></a><?php endif; ?>
      <?php endfor; ?>
    </nav>
    <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
<?= App\Core\View::fetch('site/sections/cta', ['planFilter' => 'todos']) ?>
