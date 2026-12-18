<?php if (trim((string) $page['body']) !== ''): ?>
<section class="section">
  <div class="container narrow prose">
    <?= $page['body'] /* HTML já higienizado ao salvar no painel */ ?>
  </div>
</section>
<?php endif; ?>
