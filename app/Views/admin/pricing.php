<?php
/**
 * Preços e Condições Comerciais (editor).
 * Variáveis: $state, $errors, $meta, $plans, $pending, $previewTargets
 */
use App\Core\Auth;
use App\Models\Pricing;

$isAdmin = Auth::isAdmin();
$fieldDef = function ($def) {
    $map = ['bool' => 'checkbox', 'money' => 'money', 'date' => 'date', 'text' => 'text', 'textarea' => 'textarea', 'mode' => 'select'];
    $f = ['type' => $map[$def[0]], 'label' => $def[1], 'help' => $def[2] ?? ''];
    if ($def[0] === 'mode') {
        $f['options'] = ['' => 'Usar a regra geral'] + Pricing::MODES;
    }
    if (!empty($def[3])) {
        $f['max'] = $def[3];
    }
    if ($def[0] === 'textarea') {
        $f['rows'] = 2;
    }
    return $f;
};
$errorFor = function ($key) use ($errors) { return $errors[$key] ?? null; };
$planStatus = ['published' => 'publicado', 'draft' => 'rascunho', 'inactive' => 'inativo'];
?>
<div class="page-head">
  <p class="muted">Única fonte dos valores e condições do site. Os cards dos planos, a página inicial, os banners, as páginas internas, as mensagens do WhatsApp e os dados estruturados usam o que for publicado aqui. Nada de preço fica no código.</p>
  <span class="page-head-actions"><a class="btn btn-ghost btn-sm" href="/admin/precos/historico"><?= icon('clock') ?> Histórico e restauração</a></span>
</div>

<?php if ($errors): ?>
  <div class="alert alert-error" role="alert">
    <strong>Nada foi salvo. Corrija os campos abaixo:</strong>
    <ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
  </div>
<?php elseif ($meta && empty($meta['unsaved'])): ?>
  <div class="alert alert-warning" role="status" data-pricing-draft>
    <strong>Rascunho não publicado</strong>, salvo por <?= e($meta['user_name'] ?: 'administrador') ?> em <?= e(date_br($meta['updated_at'], true)) ?>.
    O site continua com os valores anteriores até alguém publicar.
    <?php if ($pending): ?>
    <details class="pending-list"><summary><?= count($pending) ?> alteração(ões) em relação ao site</summary>
      <ul><?php foreach ($pending as $line): ?><li><?= e($line) ?></li><?php endforeach; ?></ul>
    </details>
    <?php else: ?> (Sem diferenças em relação ao site.)<?php endif; ?>
  </div>
<?php else: ?>
  <div class="alert alert-info" role="status">Você está vendo os valores publicados no site. Alterações ficam em rascunho até você publicar.</div>
<?php endif; ?>

<form method="post" action="/admin/precos" class="form form-cols" data-dirty-check>
  <?= csrf_field() ?>
  <div class="form-main">

    <section class="card form-section">
      <h2 class="card-title">Regras gerais</h2>
      <p class="muted small">Quando um plano não tiver preço cadastrado, estiver despublicado ou sob consulta, o site nunca inventa um valor: mostra o texto abaixo ou oculta o plano, conforme a regra.</p>
      <div class="fields fields-2">
        <?php foreach (['cc_missing_mode', 'cc_missing_text'] as $name):
          $def = Pricing::GENERAL[$name];
          $f = $fieldDef($def);
          $value = $state['settings'][$name] ?? '';
          $error = $errorFor('cc.' . $name);
          $inputName = 'cc[' . $name . ']';
          if ($name === 'cc_missing_mode') { $f['options'] = Pricing::MODES; } ?>
          <div class="field-wrap"><?php include __DIR__ . '/_field.php'; ?></div>
        <?php endforeach; ?>
      </div>
    </section>

    <h2 class="section-label">Mensalidades e instalação por plano</h2>
    <?php foreach ($plans as $pl): $pid = (int) $pl['id']; $vals = $state['plans'][$pid] ?? [];
      $hasErr = false; foreach (array_keys(Pricing::PLAN_FIELDS) as $fk) { if ($errorFor("plan.$pid.$fk")) { $hasErr = true; } }
      $summary = ($vals['pricing_published'] ?? '1') !== '1' ? 'preços despublicados'
        : (($vals['price_on_request'] ?? '0') === '1' ? 'sob consulta'
        : (($vals['price_monthly'] ?? null) !== null ? money($vals['price_monthly']) . '/mês' . (($vals['price_fiber_client'] ?? null) !== null ? ' · fibra ' . money($vals['price_fiber_client']) : '') : 'sem preço cadastrado')); ?>
    <details class="card plan-pricing" id="plano-<?= $pid ?>"<?= $hasErr ? ' open' : '' ?> data-plan-pricing="<?= e($pl['slug']) ?>">
      <summary>
        <span class="row-title"><?= e($pl['name']) ?></span>
        <span class="muted small"><?= e($summary) ?></span>
        <?php if ($pl['status'] !== 'published'): ?><span class="pill pill-off">Plano <?= e($planStatus[$pl['status']] ?? $pl['status']) ?></span><?php endif; ?>
      </summary>
      <?php foreach (Pricing::PLAN_GROUPS as $gTitle => $names): ?>
      <h3 class="group-title"><?= e($gTitle) ?></h3>
      <div class="fields fields-2">
        <?php foreach ($names as $name):
          $f = $fieldDef(Pricing::PLAN_FIELDS[$name]);
          $value = $vals[$name] ?? '';
          $error = $errorFor("plan.$pid.$name");
          $inputName = 'plan[' . $pid . '][' . $name . ']';
          $wide = $f['type'] === 'textarea' ? ' wide' : ''; ?>
          <div class="field-wrap<?= $wide ?>"><?php include __DIR__ . '/_field.php'; ?></div>
        <?php endforeach; ?>
      </div>
      <?php endforeach; ?>
      <h3 class="group-title">Outros valores</h3>
      <p class="muted small">Cadastre qualquer outro valor comercial deste plano (ex.: taxa de reativação, segundo equipamento). Para remover, apague o nome. Linhas desativadas não aparecem no site.</p>
      <?php $items = Pricing::itemsOf($state, $pid); $items[] = ['label' => '', 'price' => null, 'price_fiber' => null, 'active' => '1']; $items[] = ['label' => '', 'price' => null, 'price_fiber' => null, 'active' => '1']; ?>
      <div class="price-items">
        <?php foreach ($items as $n => $it): $base = 'plan[' . $pid . '][items][' . $n . ']'; ?>
        <div class="price-item<?= $errorFor("plan.$pid.items.$n") ? ' has-error' : '' ?>">
          <input type="text" name="<?= e($base) ?>[label]" value="<?= e($it['label']) ?>" maxlength="120" placeholder="Nome do valor (ex.: Taxa de reativação)" aria-label="Nome do valor">
          <div class="input-prefix"><span>R$</span><input type="text" inputmode="decimal" name="<?= e($base) ?>[price]" value="<?= $it['price'] === null ? '' : e(money_number($it['price'])) ?>" placeholder="sem fibra" aria-label="Valor sem fibra"></div>
          <div class="input-prefix"><span>R$</span><input type="text" inputmode="decimal" name="<?= e($base) ?>[price_fiber]" value="<?= $it['price_fiber'] === null ? '' : e(money_number($it['price_fiber'])) ?>" placeholder="com fibra" aria-label="Valor com fibra"></div>
          <label class="switch"><input type="checkbox" name="<?= e($base) ?>[active]" value="1"<?= $it['active'] === '1' ? ' checked' : '' ?>><span class="switch-ui" aria-hidden="true"></span><span class="switch-label">Ativo</span></label>
        </div>
        <?php endforeach; ?>
      </div>
      <p class="muted small">Nome, descrição, benefícios e botão deste plano ficam em <a href="/admin/planos/<?= $pid ?>">Planos</a>.</p>
    </details>
    <?php endforeach; ?>

    <section class="card form-section">
      <h2 class="card-title">Condições comerciais gerais</h2>
      <p class="muted small">Preencha só condições reais, aprovadas pela administração. Cada condição aparece no site (quadro abaixo dos planos e páginas dos planos) apenas quando estiver marcada como publicada. Você pode usar {preco_fibra}, {menor_preco}, {instalacao}, {instalacao_fibra} e {desconto_fibra} nos textos; se o valor usado não estiver cadastrado, a condição não aparece.</p>
      <div class="fields fields-2">
        <?php foreach (['cc_section_title', 'cc_comodato_curto'] as $name):
          $f = $fieldDef(Pricing::GENERAL[$name]);
          $value = $state['settings'][$name] ?? '';
          $error = $errorFor('cc.' . $name);
          $inputName = 'cc[' . $name . ']'; ?>
          <div class="field-wrap"><?php include __DIR__ . '/_field.php'; ?></div>
        <?php endforeach; ?>
      </div>
      <?php foreach (Pricing::CONDITIONS as $ck => $clabel): ?>
      <div class="condition-row">
        <?php
          $name = 'cc_' . $ck; $f = ['type' => 'textarea', 'label' => $clabel, 'rows' => 2, 'max' => 2000, 'help' => ''];
          $value = $state['settings'][$name] ?? ''; $error = $errorFor('cc.' . $name); $inputName = 'cc[' . $name . ']';
          include __DIR__ . '/_field.php';
          $name = 'cc_' . $ck . '_on'; $f = ['type' => 'checkbox', 'label' => 'Publicar no site'];
          $value = $state['settings'][$name] ?? '0'; $error = null; $inputName = 'cc[' . $name . ']';
          include __DIR__ . '/_field.php';
        ?>
      </div>
      <?php endforeach; ?>
    </section>
  </div>

  <aside class="form-side">
    <div class="card sticky">
      <h2 class="card-title">Publicação</h2>
      <button class="btn btn-block" type="submit" name="acao" value="salvar">Salvar rascunho</button>
      <div class="field">
        <label class="label" for="f_preview_target">Página da prévia</label>
        <select id="f_preview_target" name="preview_target">
          <?php foreach ($previewTargets as $k => $lbl): ?><option value="<?= e($k) ?>"><?= e($lbl) ?></option><?php endforeach; ?>
        </select>
      </div>
      <button class="btn btn-ghost btn-block" type="submit" name="acao" value="previa" formtarget="_blank"><?= icon('eye') ?> Salvar e ver prévia</button>
      <?php if ($isAdmin): ?>
      <button class="btn btn-primary btn-block" type="submit" name="acao" value="publicar" data-confirm="Publicar estes preços e condições no site agora?">Publicar no site</button>
      <?php else: ?>
      <p class="help">Só administradores publicam. Salve o rascunho e avise um administrador.</p>
      <?php endif; ?>
      <?php if ($meta && empty($meta['unsaved'])): ?>
      <button class="btn btn-danger-ghost btn-block" type="submit" name="acao" value="descartar" formnovalidate data-confirm="Descartar o rascunho e voltar aos valores publicados?">Descartar rascunho</button>
      <?php endif; ?>
      <p class="help">A prévia abre em outra aba e só aparece para quem está logado. Cada publicação fica no histórico com o nome de quem publicou, e qualquer versão pode ser restaurada.</p>
    </div>
  </aside>
</form>
