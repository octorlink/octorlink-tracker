<div class="page-head">
  <p class="muted">Pedidos de contato enviados pelo formulário "Quero ser contatado" do site. São dados pessoais: use só para retornar o contato e exclua o que não for mais necessário.</p>
  <div class="actions">
    <a class="btn btn-sm<?= $status === '' ? ' btn-primary' : '' ?>" href="/admin/contatos">Todos</a>
    <a class="btn btn-sm<?= $status === 'novo' ? ' btn-primary' : '' ?>" href="/admin/contatos?status=novo">Novos (<?= (int) $counts['novo'] ?>)</a>
    <a class="btn btn-sm<?= $status === 'atendido' ? ' btn-primary' : '' ?>" href="/admin/contatos?status=atendido">Atendidos (<?= (int) $counts['atendido'] ?>)</a>
    <a class="btn btn-sm" href="/admin/contatos?<?= $status !== '' ? 'status=' . e($status) . '&amp;' : '' ?>exportar=csv">Exportar CSV</a>
    <a class="btn btn-sm" href="/admin/contato">Configurar formulário</a>
  </div>
</div>
<div class="card table-card">
<?php if (!$rows): ?>
  <p class="muted empty-note">Nenhum contato recebido<?= $status !== '' ? ' com este status' : '' ?>.</p>
<?php else: ?>
<table class="table">
  <thead><tr><th>Data</th><th>Nome</th><th>Telefone</th><th>Interesse</th><th>Mensagem</th><th>Página</th><th>Status</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $l): $digits = preg_replace('/\D+/', '', $l['phone']); $wa = strlen($digits) <= 11 ? '55' . $digits : $digits; ?>
    <tr>
      <td data-label="Data"><?= e(date_br($l['created_at'], true)) ?></td>
      <td data-label="Nome"><strong><?= e($l['name']) ?></strong><?php if ($l['email'] !== ''): ?><br><a href="mailto:<?= e($l['email']) ?>"><?= e($l['email']) ?></a><?php endif; ?></td>
      <td data-label="Telefone"><a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener"><?= e($l['phone']) ?></a></td>
      <td data-label="Interesse"><?= e($interests[$l['interest']] ?? ($l['interest'] ?: '-')) ?></td>
      <td data-label="Mensagem"><?= $l['message'] !== '' && $l['message'] !== null ? nl2br(e(truncate($l['message'], 160))) : '<span class="muted">-</span>' ?></td>
      <td data-label="Página"><code><?= e($l['page_path']) ?></code><?= $l['utm_source'] !== '' ? '<br><span class="muted small">' . e($l['utm_source']) . ($l['utm_campaign'] !== '' ? ' / ' . e($l['utm_campaign']) : '') . '</span>' : '' ?></td>
      <td data-label="Status"><span class="pill <?= $l['status'] === 'novo' ? 'pill-accent' : 'pill-ok' ?>"><?= $l['status'] === 'novo' ? 'Novo' : 'Atendido' ?></span></td>
      <td class="col-actions">
        <div class="actions">
          <form method="post" action="/admin/contatos/<?= (int) $l['id'] ?>/status" class="inline">
            <?= csrf_field() ?><input type="hidden" name="filtro" value="<?= e($status) ?>">
            <button class="btn btn-sm" type="submit"><?= $l['status'] === 'novo' ? 'Marcar atendido' : 'Marcar como novo' ?></button>
          </form>
          <form method="post" action="/admin/contatos/<?= (int) $l['id'] ?>/excluir" class="inline" data-confirm="Excluir este contato? Esta ação não pode ser desfeita.">
            <?= csrf_field() ?>
            <button class="icon-btn danger" type="submit" title="Excluir"><?= icon('trash') ?><span class="sr-only">Excluir</span></button>
          </form>
        </div>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
</div>
