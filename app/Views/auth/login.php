<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title) ?></title>
</head>
<body>
  <h1>Iniciar sesión</h1>

  <form method="POST" action="<?= BASE_URL ?>/login">
    <div>
      <label>Usuario</label><br>
      <input name="username" required>
    </div>
    <br>
    <div>
      <label>Contraseña</label><br>
      <input type="password" name="password" required>
    </div>
    <br>
    <button type="submit">Entrar</button>
  </form>
</body>
</html>
