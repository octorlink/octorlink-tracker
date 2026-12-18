<form method="get" action="/admin/cliques" class="card filter-bar">
  <label>De <input type="date" name="de" value="<?= e($from) ?>"></label>
  <label>Até <input type="date" name="ate" value="<?= e($to) ?>"></label>
  <button class="btn btn-primary btn-sm" type="submit">Filtrar</button>
  <a class="btn btn-sm" href="/admin/cliques?de=<?= e($from) ?>&amp;ate=<?= e($to) ?>&amp;exportar=csv">Exportar CSV</a>
  <span class="filter-total"><strong><?= (int) $total ?></strong> clique(s) no período</span>
</form>
<div class="grid-2">
  <section class="card"><h2 class="card-title">Por página</h2><?php $items = $byPage; include __DIR__ . '/_bars.php'; ?></section>
  <section class="card"><h2 class="card-title">Por botão</h2><?php $items = $byLocation; include __DIR__ . '/_bars.php'; ?></section>
  <section class="card"><h2 class="card-title">Por plano</h2><?php $items = $byPlan; include __DIR__ . '/_bars.php'; ?></section>
  <section class="card"><h2 class="card-title">Por tipo de veículo</h2><?php $items = $byVehicle; include __DIR__ . '/_bars.php'; ?></section>
  <section class="card"><h2 class="card-title">Por dispositivo</h2><?php $items = $byDevice; include __DIR__ . '/_bars.php'; ?></section>
  <section class="card"><h2 class="card-title">Por origem (campanha ou site)</h2><?php $items = $bySource; include __DIR__ . '/_bars.php'; ?></section>
</div>
<section class="card table-card">
  <h2 class="card-title">Últimos cliques</h2>
  <?php if (!$recent): ?><p class="muted small">Nenhum clique no período.</p><?php else: ?>
  <table class="table">
    <thead><tr><th>Data</th><th>Página</th><th>Botão</th><th>Plano</th><th>Veículo</th><th>Dispositivo</th><th>Origem</th></tr></thead>
    <tbody>
    <?php foreach ($recent as $c): ?>
      <tr>
        <td data-label="Data"><?= e(date_br($c['clicked_at'], true)) ?></td>
        <td data-label="Página"><code><?= e($c['page_path']) ?></code></td>
        <td data-label="Botão"><?= e($c['location']) ?></td>
        <td data-label="Plano"><?= e($c['plan_name'] ?? '—') ?></td>
        <td data-label="Veículo"><?= e($c['vehicle_type'] ?: '—') ?></td>
        <td data-label="Dispositivo"><?= e($c['device']) ?></td>
        <td data-label="Origem"><?= e($c['utm_source'] ?: ($c['referrer'] ?: 'direto')) ?><?= $c['utm_campaign'] ? ' / ' . e($c['utm_campaign']) : '' ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</section>
