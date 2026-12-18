<?php /** @var array $post @var array $related */ ?>
<section class="hero hero-sm" aria-label="Apresentação">
  <div class="hero-stars" aria-hidden="true"></div>
  <div class="container narrow">
    <p class="eyebrow"><span class="dot"></span><?= e($post['category'] !== '' ? $post['category'] : 'Blog') ?></p>
    <h1 class="hero-title"><?= e($post['title']) ?></h1>
    <p class="post-meta">
      <time datetime="<?= e(date('Y-m-d', strtotime($post['published_at'] ?: $post['created_at']))) ?>">Publicado em <?= e(date_br($post['published_at'] ?: $post['created_at'])) ?></time>
      <?php if ($post['author_name'] !== ''): ?> · por <?= e($post['author_name']) ?><?php endif; ?>
    </p>
  </div>
</section>
<section class="section section-tight">
  <div class="container narrow">
    <article class="glass-card prose post-body">
      <?php if ($post['cover_id']): ?><figure class="post-figure"><?= media_img($post['cover_id'], '', false) ?></figure><?php endif; ?>
      <?php if (trim((string) $post['excerpt']) !== ''): ?><p class="post-lead"><?= e(fill($post['excerpt'], false)) ?></p><?php endif; ?>
      <?= fill($post['body'], false, true) /* HTML já higienizado ao salvar no painel; valores de Preços e Condições */ ?>
    </article>
    <div class="post-cta glass-card">
      <div>
        <h2><?= e(t('blog.cta_title', 'Quer proteger o seu veículo?')) ?></h2>
        <p><?= e(fill(t('blog.cta_text', 'Fale com a equipe do OctorLink Tracker e conheça os planos de rastreamento.'))) ?></p>
      </div>
      <a class="btn btn-primary" href="<?= e(wa_href('blog-artigo')) ?>" rel="nofollow" data-wa><?= icon('whatsapp') ?> Falar no WhatsApp</a>
    </div>
    <?php if ($related): ?>
    <h2 class="related-title">Leia também</h2>
    <div class="post-grid post-grid-sm">
      <?php foreach ($related as $p): $href = page_url('blog/' . $p['slug']); ?>
      <article class="post-card">
        <div class="post-card-body">
          <h3 class="post-title"><a href="<?= e($href) ?>"><?= e($p['title']) ?></a></h3>
          <p><?= e(truncate(strip_tags(fill((string) $p['excerpt'], false)), 120)) ?></p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <p class="back-link"><a href="<?= e(page_url('blog')) ?>">← Voltar para o blog</a> · <a href="/#planos">Ver planos do rastreador</a></p>
  </div>
</section>
