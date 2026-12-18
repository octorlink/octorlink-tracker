<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Entrar | Painel OctorLink Tracker</title>
<link rel="icon" href="/assets/img/icon-512.png">
<link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body class="auth-page">
<main class="auth-card">
  <img src="/assets/img/logo-tracker-cor.webp" alt="OctorLink Tracker" class="auth-logo" width="911" height="128">
  <h1>Painel administrativo</h1>
  <?php foreach (flash() as $f): ?><div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div><?php endforeach; ?>
  <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="/admin/login" class="form">
    <?= csrf_field() ?>
    <label>E-mail <input type="email" name="email" value="<?= e($email) ?>" autocomplete="username" required autofocus></label>
    <label>Senha <input type="password" name="password" autocomplete="current-password" required></label>
    <button class="btn btn-primary btn-block" type="submit">Entrar</button>
  </form>
  <p class="muted small"><a href="/">← Voltar ao site</a></p>
</main>
</body>
</html>
