<?php
declare(strict_types=1);

require __DIR__ . '/includes/auth.php';

if (admin_logged_in()) {
    header('Location: reservas.php');
    exit;
}

$error = '';
if (isset($_GET['expirada'])) {
    $error = 'Tu sesión expiró por inactividad. Vuelve a iniciar sesión.';
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $token = (string) ($_POST['csrf_token'] ?? '');

    if (!admin_csrf_valid($token)) {
        $error = 'El formulario expiró. Inténtalo de nuevo.';
    } elseif (admin_login_rate_limited()) {
        $error = 'Demasiados intentos. Espera un minuto antes de volver a intentarlo.';
    } else {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if (admin_attempt_login($username, $password)) {
            header('Location: reservas.php');
            exit;
        }

        admin_register_failed_attempt();
        $error = 'Usuario o contraseña incorrectos.';
    }
}

$csrfToken = admin_csrf_token();
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Acceso administrador | Crystal Studio</title>
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-login-body">
  <main class="admin-login-card">
    <p class="eyebrow">Crystal Studio</p>
    <h1>Acceso administrador</h1>
    <?php if ($error): ?><p class="admin-alert admin-alert--error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post" class="admin-form">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
      <label>Usuario<input required name="username" autocomplete="username"></label>
      <label>Contraseña<input required name="password" type="password" autocomplete="current-password"></label>
      <button class="button" type="submit">Ingresar</button>
    </form>
  </main>
</body>
</html>
