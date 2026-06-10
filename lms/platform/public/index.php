<?php
require_once __DIR__ . '/includes/bootstrap.php';

// Already logged in — go to dashboard
if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email && $password) {
        try {
            $stmt = db()->prepare('SELECT id, full_name, password_hash, role FROM users WHERE email = ? AND is_active = TRUE');
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_role'] = $user['role'];

                // Update last login
                db()->prepare('UPDATE users SET last_login_at = NOW() WHERE id = ?')
                     ->execute([$user['id']]);

                $redirect = $_GET['redirect'] ?? 'dashboard.php';
                header('Location: ' . $redirect);
                exit;
            } else {
                $error = 'Email o contraseña incorrectos.';
            }
        } catch (PDOException $e) {
            $error = 'Error de conexión. Por favor intenta más tarde.';
        }
    } else {
        $error = 'Por favor completa todos los campos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Netcode Academy — Acceso</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">

<div class="login-container">

  <!-- Brand -->
  <div class="login-brand">
    <span class="login-brand__logo">⚡</span>
    <h1 class="login-brand__name">Netcode Academy</h1>
    <p class="login-brand__tagline">Inglés profesional para profesionales de TI</p>
  </div>

  <!-- Form -->
  <div class="login-card">
    <h2 class="login-card__title">Iniciar sesión</h2>

    <?php if ($error): ?>
    <div class="alert alert--error" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="" class="login-form" novalidate>
      <div class="form-group">
        <label class="form-label" for="email">Email</label>
        <input
          class="form-input"
          type="email"
          id="email"
          name="email"
          value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
          placeholder="tu@email.com"
          required
          autocomplete="username"
        >
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Contraseña</label>
        <div class="input-group">
          <input
            class="form-input"
            type="password"
            id="password"
            name="password"
            placeholder="••••••••"
            required
            autocomplete="current-password"
          >
          <button type="button" class="input-group__toggle" aria-label="Mostrar contraseña"
                  onclick="togglePassword()">👁</button>
        </div>
      </div>

      <button type="submit" class="btn btn--primary btn--full btn--lg">
        Entrar al programa
      </button>
    </form>

    <div class="login-links">
      <a href="forgot-password.php">¿Olvidaste tu contraseña?</a>
      <span>·</span>
      <a href="register.php">Crear cuenta</a>
    </div>
  </div>

  <!-- Level indicators (decorative) -->
  <div class="login-levels">
    <?php foreach (['A1','A2','B1','B2','C1','C2'] as $code): ?>
    <span class="level-pip" style="background: <?= LEVEL_COLORS[$code] ?>"><?= $code ?></span>
    <?php endforeach; ?>
  </div>

</div>

<script>
function togglePassword() {
  const input = document.getElementById('password');
  input.type = input.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>
