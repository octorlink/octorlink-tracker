<?php
$cards = [];
$tel = preg_replace('/\D+/', '', (string) setting('contact_phone'));
$cards[] = ['whatsapp', 'WhatsApp', setting('contact_phone') ?: 'Falar no WhatsApp', wa_href('contato'), true];
if (strlen($tel) >= 10) $cards[] = ['phone', 'Telefone', setting('contact_phone'), 'tel:+' . (strlen($tel) <= 11 ? '55' : '') . $tel, false];
if (setting('contact_email')) $cards[] = ['mail', 'E-mail', setting('contact_email'), 'mailto:' . setting('contact_email'), false];
if (setting('business_hours')) {
    $cards[] = ['clock', 'Horários', setting('business_hours'), '', false];
} elseif (setting('instagram_url')) {
    $handle = '@' . trim((string) parse_url(setting('instagram_url'), PHP_URL_PATH), '/');
    $cards[] = ['instagram', 'Instagram', $handle !== '@' ? $handle : 'Instagram', setting('instagram_url'), false];
}
if (setting('contact_address')) $cards[] = ['map-pin', 'Endereço', setting('contact_address'), '', false];
$cards = array_slice($cards, 0, 4);
$showForm = setting('lead_form_enabled', '1') === '1';
$status = (string) ($_GET['contato'] ?? '');
$here = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$interestByFilter = ['carro' => 'carro', 'moto' => 'moto', 'frota' => 'frota'];
$defaultInterest = $interestByFilter[$planFilter ?? ''] ?? '';
?>
<section class="section" id="contato">
  <div class="container">
    <div class="section-head">
      <?php if (t('contact.kicker') !== ''): ?><p class="kicker"><?= e(t('contact.kicker')) ?></p><?php endif; ?>
      <h2><?= hl(t('contact.title')) ?></h2>
      <?php if (t('contact.subtitle') !== ''): ?><p><?= e(fill(t('contact.subtitle'))) ?></p><?php endif; ?>
    </div>
    <div class="contact-box">
      <div class="contact-grid contact-count-<?= min(count($cards), 4) ?>">
        <?php foreach ($cards as $c): ?>
        <div class="contact-card">
          <span class="mini-icon"><?= icon($c[0]) ?></span>
          <p class="contact-label"><?= e($c[1]) ?></p>
          <?php if ($c[3] !== ''): ?>
            <a href="<?= e($c[3]) ?>"<?= $c[4] ? ' rel="nofollow" data-wa' : ($c[0] === 'instagram' ? ' target="_blank" rel="noopener"' : ($c[0] === 'phone' ? ' data-phone' : '')) ?>><?= nl2br(e($c[2])) ?></a>
          <?php else: ?>
            <p><?= nl2br(e($c[2])) ?></p>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php if ($showForm): ?>
    <div class="lead-box glass-card">
      <div class="lead-intro">
        <h3><?= e(t('form.title', 'Prefere que a gente entre em contato?')) ?></h3>
        <p><?= e(t('form.text', 'Deixe seu nome e telefone. A equipe do OctorLink Tracker retorna pelo WhatsApp ou por ligação.')) ?></p>
      </div>
      <?php if ($status === 'enviado'): ?>
        <p class="form-alert is-ok" role="status" data-lead-ok><?= icon('check') ?> Recebemos o seu contato. Em breve a equipe retorna.</p>
      <?php else: ?>
        <?php if ($status === 'invalido'): ?><p class="form-alert" role="alert">Confira o nome, o telefone com DDD e a autorização de contato.</p><?php endif; ?>
        <?php if ($status === 'limite'): ?><p class="form-alert" role="alert">Recebemos vários envios seguidos. Tente de novo mais tarde ou fale pelo WhatsApp.</p><?php endif; ?>
        <?php if ($status === 'erro'): ?><p class="form-alert" role="alert">Não foi possível enviar agora. Tente de novo ou fale pelo WhatsApp.</p><?php endif; ?>
      <form class="lead-form" method="post" action="/contato/enviar" data-lead-form>
        <input type="hidden" name="pagina" value="<?= e($here) ?>">
        <input type="hidden" name="t" value="<?= time() ?>">
        <input type="hidden" name="utm_source" value=""><input type="hidden" name="utm_medium" value=""><input type="hidden" name="utm_campaign" value="">
        <div class="hp" aria-hidden="true"><label>Site <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <label class="f">Nome<input type="text" name="nome" required minlength="2" maxlength="120" autocomplete="name"></label>
        <label class="f">Telefone / WhatsApp<input type="tel" name="telefone" required inputmode="tel" maxlength="20" placeholder="(73) 9 0000-0000" autocomplete="tel"></label>
        <label class="f">E-mail (opcional)<input type="email" name="email" maxlength="190" autocomplete="email"></label>
        <label class="f">Interesse
          <select name="interesse">
            <option value="">Selecione</option>
            <?php foreach (App\Controllers\Site\SiteController::leadInterests() as $k => $v): ?><option value="<?= e($k) ?>"<?= $k === $defaultInterest ? ' selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
          </select>
        </label>
        <label class="f f-wide">Mensagem (opcional)<textarea name="mensagem" rows="3" maxlength="2000"></textarea></label>
        <label class="check f-wide"><input type="checkbox" name="consentimento" value="1" required> <span>Autorizo o contato da OctorLink pelos dados informados, conforme a <a href="/politica-de-privacidade/">política de privacidade</a>.</span></label>
        <button class="btn btn-primary f-wide" type="submit"><?= e(t('form.button', 'Quero ser contatado')) ?></button>
      </form>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
