<?php
$items = [
    ['key' => 'car', 'icon' => 'car', 'href' => '/rastreador-para-carro/', 'veh' => 'carro'],
    ['key' => 'moto', 'icon' => 'bike', 'href' => '/rastreador-para-moto/', 'veh' => 'moto'],
    ['key' => 'fleet', 'icon' => 'truck', 'href' => '/rastreamento-de-frotas/', 'veh' => 'frota'],
];
?>
<section class="section" id="veiculos">
  <div class="container">
    <div class="section-head">
      <h2><?= e(t('vehicles.title')) ?></h2>
      <?php if (t('vehicles.subtitle')): ?><p><?= e(t('vehicles.subtitle')) ?></p><?php endif; ?>
    </div>
    <div class="grid grid-3">
      <?php foreach ($items as $it): $img = t('vehicles.' . $it['key'] . '_image'); ?>
      <article class="vehicle-card">
        <?php if ($img): ?><div class="vehicle-img"><?= media_img($img) ?></div><?php else: ?><span class="vehicle-icon"><?= icon($it['icon']) ?></span><?php endif; ?>
        <h3><a href="<?= e($it['href']) ?>"><?= e(t('vehicles.' . $it['key'] . '_title')) ?></a></h3>
        <p><?= e(fill(t('vehicles.' . $it['key'] . '_text'))) ?></p>
        <div class="card-actions">
          <a class="link-arrow" href="<?= e($it['href']) ?>">Saiba mais</a>
          <a class="btn btn-whatsapp btn-sm" href="<?= e(wa_href('veiculos', null, $it['veh'])) ?>" rel="nofollow" data-wa><?= icon('whatsapp') ?> WhatsApp</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
