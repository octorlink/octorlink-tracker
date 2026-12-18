<?php
/** Histórico de preços e condições. Variáveis: $rows */
use App\Core\Auth;

$labels = ['publish' => 'Publicação', 'restore' => 'Restauração publicada', 'baseline' => 'Versão inicial', 'system' => 'Atualização do sistema'];
?>
<div class="page-head">
  <a class="back-link" href="/admin/precos">← Preços e Condições Comerciais</a>
</div>
<p class="muted">Cada publicação guarda uma cópia completa dos preços e condições. "Restaurar" carrega a versão como rascunho: você confere, vê a prévia e publica.</p>
<div class="card table-card">
  <table class="table" data-pricing-history>
    <thead><tr><th>Data</th><th>Quem</th><th>Tipo</th><th>Alterações</th><th></th></tr></thead>
    <tbody>
    <?php if (!$rows): ?>
      <tr><td colspan="5" class="muted">Nenhuma publicação ainda.</td></tr>
    <?php endif; ?>
    <?php foreach ($rows as $i => $r): ?>
      <tr>
        <td><?= e(date_br($r['created_at'], true)) ?></td>
        <td><?= e($r['user_name'] !== '' ? $r['user_name'] : ($r['action'] === 'baseline' ? 'Sistema' : '—')) ?></td>
        <td><?= e($labels[$r['action']] ?? $r['action']) ?><?= $i === 0 ? ' <span class="pill pill-ok">no site</span>' : '' ?></td>
        <td><div class="history-summary"><?= e((string) $r['summary']) ?></div></td>
        <td class="col-actions">
          <?php if (Auth::isAdmin() && $i > 0): ?>
          <form method="post" action="/admin/precos/historico/<?= (int) $r['id'] ?>/restaurar" class="inline" data-confirm="Carregar os valores desta versão como rascunho?">
            <?= csrf_field() ?>
            <button class="btn btn-sm" type="submit">Restaurar</button>
          </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
