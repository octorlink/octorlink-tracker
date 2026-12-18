<div class="page-head">
  <p class="muted">Situação do SEO de cada página. Clique em "Editar SEO" para ajustar título, descrição, URL, canonical, H1, indexação e compartilhamento.</p>
  <div class="actions"><a class="btn btn-sm" href="/admin/seo">SEO geral</a><a class="btn btn-sm" href="/admin/redirecionamentos">Redirecionamentos 301</a><a class="btn btn-sm" href="/sitemap.xml" target="_blank" rel="noopener">Ver sitemap.xml</a><a class="btn btn-sm" href="/robots.txt" target="_blank" rel="noopener">Ver robots.txt</a></div>
</div>
<div class="card table-card">
<table class="table">
  <thead><tr><th>Página</th><th>SEO Title</th><th>Meta Description</th><th>H1</th><th>Indexação</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $p):
    $title = $p['seo_title'] !== '' ? $p['seo_title'] : $p['title'] . setting('title_suffix');
    $tl = mb_strlen($title); $dl = mb_strlen($p['meta_description']);
    $tClass = $p['seo_title'] === '' ? 'pill-warn' : ($tl > 60 ? 'pill-warn' : 'pill-ok');
    $dClass = $dl === 0 ? 'pill-bad' : (($dl < 70 || $dl > 165) ? 'pill-warn' : 'pill-ok');
    $index = (int) $p['robots_index'] === 1 && $p['status'] === 'published' && setting('robots_allow_indexing', '1') === '1';
  ?>
  <tr>
    <td data-label="Página"><strong><?= e($p['title']) ?></strong><br><code><?= e(page_url($p['slug'])) ?></code><?= $p['status'] !== 'published' ? ' <span class="pill pill-off">Rascunho</span>' : '' ?></td>
    <td data-label="SEO Title"><?= e(truncate($title, 70)) ?><br><span class="pill <?= $tClass ?>"><?= $tl ?> caracteres<?= $p['seo_title'] === '' ? ' · automático' : '' ?></span></td>
    <td data-label="Meta Description"><?= $dl ? e(truncate($p['meta_description'], 90)) : '<span class="muted">vazia</span>' ?><br><span class="pill <?= $dClass ?>"><?= $dl ?> caracteres</span></td>
    <td data-label="H1"><?= $p['h1'] !== '' ? e($p['h1']) : '<span class="pill pill-bad">sem H1</span>' ?></td>
    <td data-label="Indexação"><?= $index ? '<span class="pill pill-ok">Indexável</span>' : '<span class="pill pill-off">Não indexa</span>' ?></td>
    <td><a class="btn btn-sm" href="/admin/paginas/<?= (int) $p['id'] ?>#seo">Editar SEO</a></td>
  </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
