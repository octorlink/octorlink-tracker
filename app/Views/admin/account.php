<?php $u = App\Core\Auth::user(); ?>
<div class="grid-2">
<section class="card">
  <h2 class="card-title">Seus dados</h2>
  <p><strong><?= e($u['name']) ?></strong><br><?= e($u['email']) ?><br><span class="pill"><?= $u['role'] === 'admin' ? 'Administrador' : 'Editor' ?></span></p>
</section>
<section class="card">
  <h2 class="card-title">Alterar senha</h2>
  <?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post" action="/admin/conta" class="form">
    <?= csrf_field() ?>
    <label class="label">Senha atual <input type="password" name="current_password" autocomplete="current-password" required></label>
    <label class="label">Nova senha (mínimo 10 caracteres, letras e números) <input type="password" name="new_password" autocomplete="new-password" minlength="10" required></label>
    <label class="label">Confirme a nova senha <input type="password" name="confirm_password" autocomplete="new-password" minlength="10" required></label>
    <button class="btn btn-primary" type="submit">Alterar senha</button>
  </form>
</section>
</div>
