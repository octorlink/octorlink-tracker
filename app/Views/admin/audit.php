<div class="card table-card">
<table class="table">
  <thead><tr><th>Data</th><th>Usuário</th><th>Ação</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $a): ?>
    <tr><td data-label="Data"><?= e(date_br($a['created_at'], true)) ?></td><td data-label="Usuário"><?= e($a['user_name'] ?? 'Sistema') ?></td><td data-label="Ação"><?= e(audit_label($a)) ?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
