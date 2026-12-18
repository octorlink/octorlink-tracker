<?php if (trim((string) $page['body']) !== ''): ?>
<section class="section section-tight">
  <div class="container narrow">
    <div class="glass-card prose">
      <?= $page['body'] /* HTML já higienizado ao salvar no painel */ ?>
    </div>
  </div>
</section>
<?php endif; ?>
