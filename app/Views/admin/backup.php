<?php if ($pending): ?>
<div class="alert alert-warning">Há <?= count($pending) ?> atualização(ões) do banco de dados pendente(s): <?= e(implode(', ', $pending)) ?>. Aplique abaixo (um backup de segurança é feito antes).</div>
<?php endif; ?>
<div class="grid-2">
  <section class="card">
    <h2 class="card-title">Baixar backup completo</h2>
    <p class="muted small">Gera um arquivo <?= $hasZip ? '.zip com o banco de dados (database.sql) e todas as imagens enviadas' : '.sql com o banco de dados (o servidor não tem suporte a .zip; copie a pasta public/uploads pelo FTP)' ?>. Guarde em local seguro: o arquivo contém os dados do site, inclusive os contatos recebidos.</p>
    <form method="post" action="/admin/backup/baixar" class="inline"><?= csrf_field() ?><button class="btn btn-primary" type="submit"><?= icon('download') ?> Baixar backup agora</button></form>
    <form method="post" action="/admin/backup/salvar" class="inline"><?= csrf_field() ?><button class="btn" type="submit">Salvar cópia no servidor</button></form>
  </section>
  <section class="card">
    <h2 class="card-title">Atualização do banco de dados</h2>
    <?php if ($pending): ?>
      <p class="muted small">Necessária depois de enviar uma nova versão do site para a hospedagem.</p>
      <form method="post" action="/admin/backup/migrar" data-confirm="Aplicar as atualizações do banco agora? Um backup de segurança será salvo antes."><?= csrf_field() ?><button class="btn btn-primary" type="submit">Aplicar <?= count($pending) ?> atualização(ões)</button></form>
    <?php else: ?>
      <p><span class="pill pill-ok">Banco atualizado</span></p>
      <p class="muted small">Nenhuma atualização pendente. Ao enviar uma nova versão do site, volte aqui para aplicar as atualizações do banco.</p>
    <?php endif; ?>
  </section>
</div>
<section class="card">
  <h2 class="card-title">Restaurar backup</h2>
  <p class="muted small">Substitui <strong>todo</strong> o conteúdo atual do site (planos, páginas, textos, usuários, configurações) pelo conteúdo do arquivo. Antes de restaurar, o sistema salva automaticamente um backup de segurança do estado atual no servidor.</p>
  <form method="post" action="/admin/backup/restaurar" enctype="multipart/form-data" class="form" data-confirm="Restaurar este backup? O conteúdo atual será substituído.">
    <?= csrf_field() ?>
    <div class="fields fields-2">
      <div class="field"><label class="label" for="bk_file">Arquivo de backup (.zip ou .sql)</label><input id="bk_file" type="file" name="arquivo" accept=".zip,.sql" required></div>
      <div class="field"><label class="label" for="bk_pass">Sua senha (confirmação)</label><input id="bk_pass" type="password" name="password" required autocomplete="current-password"></div>
    </div>
    <label class="switch"><input type="checkbox" name="confirmar" value="1" required><span class="switch-ui" aria-hidden="true"></span><span class="switch-label">Entendo que o conteúdo atual será substituído</span></label>
    <p><button class="btn btn-danger" type="submit">Restaurar backup</button></p>
  </form>
</section>
<section class="card table-card">
  <h2 class="card-title">Cópias salvas no servidor</h2>
  <?php if (!$stored): ?><p class="muted small">Nenhuma cópia salva ainda. As 10 mais recentes ficam guardadas na pasta storage/backups (fora da área pública).</p><?php else: ?>
  <table class="table">
    <thead><tr><th>Arquivo</th><th>Data</th><th>Tamanho</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($stored as $f): ?>
      <tr><td data-label="Arquivo"><code><?= e($f['name']) ?></code></td><td data-label="Data"><?= e(date('d/m/Y H:i', $f['time'])) ?></td><td data-label="Tamanho"><?= e(number_format($f['size'] / 1024, 0, ',', '.')) ?> KB</td>
      <td><a class="btn btn-sm" href="/admin/backup/arquivo?nome=<?= e(rawurlencode($f['name'])) ?>">Baixar</a></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</section>
