<?php if (trim((string) $page['body']) !== ''): ?>
<section class="section section-tight">
  <div class="container narrow">
    <div class="glass-card prose">
      <?= fill($page['body'], false, true) /* HTML já higienizado ao salvar no painel; valores de Preços e Condições */ ?>
    </div>
  </div>
</section>
<?php endif; ?>
