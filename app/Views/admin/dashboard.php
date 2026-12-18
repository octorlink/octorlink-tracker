<?php foreach ($warnings as $w): ?>
  <div class="alert alert-warning"><?= e($w[0]) ?><?php if ($w[1]): ?> <a href="<?= e($w[1]) ?>">Resolver</a><?php endif; ?></div>
<?php endforeach; ?>

<div class="stats">
  <a class="stat" href="/admin/planos"><span class="stat-label">Planos</span><span class="stat-value"><?= $stats['plans_total'] ?></span><span class="stat-foot"><?= $stats['plans_active'] ?> publicado(s) · <?= $stats['plans_off'] ?> desativado(s)</span></a>
  <a class="stat" href="/admin/paginas"><span class="stat-label">Páginas publicadas</span><span class="stat-value"><?= $stats['pages'] ?></span><span class="stat-foot"><?= $stats['pages_draft'] ?> em rascunho · <?= $stats['banners'] ?> banner(s) ativo(s)</span></a>
  <a class="stat" href="/admin/cliques"><span class="stat-label">Cliques no WhatsApp (30 dias)</span><span class="stat-value"><?= $stats['clicks30'] ?></span><span class="stat-foot"><?= $stats['clicks7'] ?> nos últimos 7 dias</span></a>
  <a class="stat" href="/admin/contatos"><span class="stat-label">Contatos pelo formulário (30 dias)</span><span class="stat-value"><?= $stats['leads30'] ?></span><span class="stat-foot"><?= $stats['leads_new'] ?> aguardando retorno</span></a>
  <a class="stat" href="/admin/blog"><span class="stat-label">Artigos no blog</span><span class="stat-value"><?= $stats['posts'] ?></span><span class="stat-foot">publicados</span></a>
</div>

<section class="card">
  <h2 class="card-title">Cliques no WhatsApp por dia (últimos 30 dias)</h2>
  <?php $max = max(1, max($days)); $n = count($days); $w = 100 / $n; ?>
  <svg class="chart" viewBox="0 0 100 40" preserveAspectRatio="none" role="img" aria-label="Gráfico de cliques por dia">
    <?php $i = 0; foreach ($days as $d => $v): $h = $v / $max * 36; ?>
      <rect class="chart-bar" x="<?= round($i * $w + $w * .15, 3) ?>" y="<?= round(38 - $h, 3) ?>" width="<?= round($w * .7, 3) ?>" height="<?= round(max($h, .4), 3) ?>"><title><?= e(date_br($d)) ?>: <?= (int) $v ?> clique(s)</title></rect>
    <?php $i++; endforeach; ?>
  </svg>
  <div class="chart-axis"><span><?= e(date_br(array_key_first($days))) ?></span><span>Hoje</span></div>
</section>

<div class="grid-2">
  <section class="card"><h2 class="card-title">Cliques por plano (30 dias)</h2><?php $items = $byPlan; include __DIR__ . '/_bars.php'; ?></section>
  <section class="card"><h2 class="card-title">Cliques por página (30 dias)</h2><?php $items = $byPage; include __DIR__ . '/_bars.php'; ?></section>
</div>

<div class="grid-2">
  <section class="card">
    <h2 class="card-title">Atalhos</h2>
    <div class="shortcuts">
      <a href="/admin/planos/novo"><?= icon('plus') ?> Novo plano</a>
      <a href="/admin/planos"><?= icon('tag') ?> Alterar preços</a>
      <a href="/admin/banners"><?= icon('layers') ?> Banners</a>
      <a href="/admin/whatsapp"><?= icon('whatsapp') ?> WhatsApp e links</a>
      <a href="/admin/paginas/novo"><?= icon('file') ?> Nova página</a>
      <a href="/admin/seo-paginas"><?= icon('search') ?> SEO</a>
      <a href="/admin/blog/novo"><?= icon('book') ?> Novo artigo</a>
      <a href="/admin/contatos"><?= icon('mail') ?> Contatos recebidos</a>
      <a href="/admin/perguntas"><?= icon('help') ?> Perguntas frequentes</a>
    </div>
  </section>
  <section class="card">
    <h2 class="card-title">Últimas alterações</h2>
    <?php if (!$recent): ?><p class="muted small">Nenhuma alteração registrada.</p><?php else: ?>
    <ul class="activity">
      <?php foreach ($recent as $a): ?><li><span><?= e($a['user_name'] ?? 'Sistema') ?></span> <?= e(audit_label($a)) ?> <time><?= e(date_br($a['created_at'], true)) ?></time></li><?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </section>
</div>
