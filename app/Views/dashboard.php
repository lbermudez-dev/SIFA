<?php $user = \App\Core\Session::get('user'); ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title) ?></title>
</head>
<body>
  <h1>Dashboard</h1>
  <p>Bienvenido, <?= htmlspecialchars($user['full_name'] ?? ''); ?> ✅</p>

 <p>Test de GIt , ✅</p>
 
  <a href="<?= BASE_URL ?>/logout">Cerrar sesión</a>
</body>
</html>
