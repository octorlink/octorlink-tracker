<div class="page-head">
  <p class="muted">Situação do SEO de cada página, plano e artigo. Clique em "Editar SEO" para ajustar título, descrição, URL, canonical, H1, indexação e compartilhamento. O sitemap.xml é atualizado sozinho a cada alteração.</p>
  <div class="actions"><a class="btn btn-sm" href="/admin/seo">SEO geral e Google</a><a class="btn btn-sm" href="/admin/redirecionamentos">Redirecionamentos 301</a><a class="btn btn-sm" href="/sitemap.xml" target="_blank" rel="noopener">Ver sitemap.xml</a><a class="btn btn-sm" href="/robots.txt" target="_blank" rel="noopener">Ver robots.txt</a></div>
</div>
<div class="card table-card">
<table class="table">
  <thead><tr><th>Endereço</th><th>SEO Title</th><th>Meta Description</th><th>H1 / palavra-chave</th><th>Indexação</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $p):
    $title = $p['seo_title'] !== '' ? $p['seo_title'] : $p['auto_title'];
    $tl = mb_strlen($title); $dl = mb_strlen((string) $p['meta']);
    $tClass = $p['seo_title'] === '' ? 'pill-warn' : ($tl > 60 ? 'pill-warn' : 'pill-ok');
    $dClass = $dl === 0 ? 'pill-bad' : (($dl < 70 || $dl > 165) ? 'pill-warn' : 'pill-ok');
    $index = $p['index'] && $p['published'];
  ?>
  <tr>
    <td data-label="Endereço"><span class="pill"><?= e($p['type']) ?></span> <strong><?= e($p['name']) ?></strong><br><code><?= e($p['url']) ?></code><?= !$p['published'] ? ' <span class="pill pill-off">Não publicado</span>' : '' ?></td>
    <td data-label="SEO Title"><?= e(truncate($title, 70)) ?><br><span class="pill <?= $tClass ?>"><?= $p['seo_title'] === '' ? 'automático' : $tl . ' caracteres' ?></span></td>
    <td data-label="Meta Description"><?= $dl ? e(truncate($p['meta'], 90)) : '<span class="muted">vazia (usa o resumo)</span>' ?><br><span class="pill <?= $dClass ?>"><?= $dl ?> caracteres</span></td>
    <td data-label="H1"><?= $p['h1'] !== '' ? e($p['h1']) : '<span class="pill pill-bad">sem H1</span>' ?><?= $p['keyword'] !== '' ? '<br><span class="muted small">Palavra-chave: ' . e($p['keyword']) . '</span>' : '' ?></td>
    <td data-label="Indexação"><?= $index ? '<span class="pill pill-ok">index</span>' : '<span class="pill pill-off">noindex</span>' ?> <?= $p['follow'] ? '<span class="pill pill-ok">follow</span>' : '<span class="pill pill-off">nofollow</span>' ?></td>
    <td><a class="btn btn-sm" href="<?= e($p['edit']) ?>">Editar SEO</a></td>
  </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
