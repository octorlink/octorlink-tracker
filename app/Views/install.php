<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Instalação | OctorLink Tracker</title>
<link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body class="auth-page">
<main class="auth-card">
  <img src="/assets/img/logo-tracker-cor.png" alt="OctorLink Tracker" class="auth-logo" width="911" height="128">
  <h1>Instalação</h1>
  <?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>

  <?php if ($step === 'config'): ?>
    <p>O arquivo <code>config/config.php</code> ainda não existe.</p>
    <ol>
      <li>Crie um banco MySQL no painel da hospedagem.</li>
      <li>Copie <code>config/config.sample.php</code> para <code>config/config.php</code>.</li>
      <li>Preencha os dados do banco e troque o <code>app_key</code> por uma sequência aleatória.</li>
      <li>Recarregue esta página.</li>
    </ol>
  <?php elseif ($step === 'db'): ?>
    <p>Confira os dados do banco em <code>config/config.php</code> e recarregue a página.</p>
  <?php elseif ($step === 'done'): ?>
    <div class="alert alert-success">Instalação concluída! O banco foi criado com o conteúdo inicial.</div>
    <p><a class="btn btn-primary" href="/admin/login">Entrar no painel</a> <a class="btn" href="/">Ver o site</a></p>
  <?php else: ?>
    <p>Crie o primeiro administrador do painel.</p>
    <form method="post" class="form" autocomplete="off">
      <label>Chave de instalação (valor de <code>app_key</code> no config.php)
        <input type="password" name="install_key" required></label>
      <label>Seu nome <input type="text" name="name" value="<?= e($data['name'] ?? '') ?>" required></label>
      <label>E-mail <input type="email" name="email" value="<?= e($data['email'] ?? '') ?>" required></label>
      <label>Senha (mínimo 10 caracteres, com letras e números) <input type="password" name="password" required minlength="10"></label>
      <label>Confirme a senha <input type="password" name="password_confirm" required minlength="10"></label>
      <button class="btn btn-primary btn-block" type="submit">Instalar</button>
    </form>
  <?php endif; ?>
</main>
</body>
</html>
