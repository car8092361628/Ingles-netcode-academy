<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$values = ['full_name'=>'','email'=>'','country'=>'','job_title'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName  = trim($_POST['full_name']  ?? '');
    $email     = trim($_POST['email']      ?? '');
    $password  = $_POST['password']        ?? '';
    $password2 = $_POST['password2']       ?? '';
    $country   = trim($_POST['country']    ?? '');
    $jobTitle  = trim($_POST['job_title']  ?? '');

    $values = compact('fullName','email','country','jobTitle');

    // Validations
    if (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 120) {
        $errors['full_name'] = 'Nombre debe tener entre 2 y 120 caracteres.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email no válido.';
    }
    if (mb_strlen($password) < 8) {
        $errors['password'] = 'La contraseña debe tener al menos 8 caracteres.';
    }
    if ($password !== $password2) {
        $errors['password2'] = 'Las contraseñas no coinciden.';
    }

    if (empty($errors)) {
        $db = db();
        try {
            // Check email uniqueness
            $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $errors['email'] = 'Este email ya está registrado.';
            } else {
                $db->beginTransaction();

                // Create user
                $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
                $stmt = $db->prepare(
                    'INSERT INTO users (full_name, email, password_hash, role, country, job_title)
                     VALUES (?, ?, ?, \'student\', ?, ?) RETURNING id'
                );
                $stmt->execute([$fullName, $email, $hash, $country ?: null, $jobTitle ?: null]);
                $newUserId = (int) $stmt->fetchColumn();

                // Auto-enroll in A1 (level_id = 1)
                $db->prepare('INSERT INTO enrollments (user_id, level_id) VALUES (?, 1)')
                   ->execute([$newUserId]);

                $db->commit();

                // Log in immediately
                $_SESSION['user_id']   = $newUserId;
                $_SESSION['user_name'] = $fullName;
                $_SESSION['user_role'] = 'student';

                header('Location: dashboard.php?xp=0&msg=' . urlencode('¡Bienvenido a Netcode Academy!'));
                exit;
            }
        } catch (PDOException $e) {
            if ($db->inTransaction()) $db->rollBack();
            $errors['general'] = 'Error al crear la cuenta. Inténtalo de nuevo.';
            error_log($e->getMessage());
        }
    }
}

$countries = ['AR'=>'Argentina','BO'=>'Bolivia','BR'=>'Brasil','CL'=>'Chile','CO'=>'Colombia',
              'CR'=>'Costa Rica','CU'=>'Cuba','DO'=>'Rep. Dominicana','EC'=>'Ecuador',
              'GT'=>'Guatemala','HN'=>'Honduras','MX'=>'México','NI'=>'Nicaragua',
              'PA'=>'Panamá','PE'=>'Perú','PY'=>'Paraguay','SV'=>'El Salvador',
              'UY'=>'Uruguay','VE'=>'Venezuela','ES'=>'España','US'=>'EE.UU.'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Crear cuenta — Netcode Academy</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">

<div class="login-container" style="max-width: 480px">

  <div class="login-brand">
    <span class="login-brand__logo">⚡</span>
    <h1 class="login-brand__name">Netcode Academy</h1>
    <p class="login-brand__tagline">Crea tu cuenta gratuita</p>
  </div>

  <div class="login-card">
    <h2 class="login-card__title">Registro</h2>

    <?php if (!empty($errors['general'])): ?>
    <div class="alert alert--error"><?= htmlspecialchars($errors['general']) ?></div>
    <?php endif; ?>

    <form method="POST" action="" class="login-form" novalidate>

      <!-- Full name -->
      <div class="form-group">
        <label class="form-label" for="full_name">Nombre completo *</label>
        <input class="form-input <?= isset($errors['full_name']) ? 'form-input--error' : '' ?>"
               type="text" id="full_name" name="full_name"
               value="<?= htmlspecialchars($values['fullName'] ?? '') ?>"
               placeholder="Carlos García" required autocomplete="name">
        <?php if (isset($errors['full_name'])): ?>
          <span class="form-error"><?= htmlspecialchars($errors['full_name']) ?></span>
        <?php endif; ?>
      </div>

      <!-- Email -->
      <div class="form-group">
        <label class="form-label" for="email">Email *</label>
        <input class="form-input <?= isset($errors['email']) ? 'form-input--error' : '' ?>"
               type="email" id="email" name="email"
               value="<?= htmlspecialchars($values['email'] ?? '') ?>"
               placeholder="tu@email.com" required autocomplete="username">
        <?php if (isset($errors['email'])): ?>
          <span class="form-error"><?= htmlspecialchars($errors['email']) ?></span>
        <?php endif; ?>
      </div>

      <!-- Password -->
      <div class="form-group">
        <label class="form-label" for="password">Contraseña * <small>(mínimo 8 caracteres)</small></label>
        <div class="input-group">
          <input class="form-input <?= isset($errors['password']) ? 'form-input--error' : '' ?>"
                 type="password" id="password" name="password"
                 placeholder="••••••••" required autocomplete="new-password">
          <button type="button" class="input-group__toggle" onclick="togglePass('password')">👁</button>
        </div>
        <?php if (isset($errors['password'])): ?>
          <span class="form-error"><?= htmlspecialchars($errors['password']) ?></span>
        <?php endif; ?>
        <!-- Strength indicator -->
        <div class="password-strength" id="pwd-strength">
          <div class="password-strength__bar" id="pwd-bar"></div>
          <span class="password-strength__label" id="pwd-label"></span>
        </div>
      </div>

      <!-- Confirm password -->
      <div class="form-group">
        <label class="form-label" for="password2">Confirmar contraseña *</label>
        <div class="input-group">
          <input class="form-input <?= isset($errors['password2']) ? 'form-input--error' : '' ?>"
                 type="password" id="password2" name="password2"
                 placeholder="••••••••" required autocomplete="new-password">
          <button type="button" class="input-group__toggle" onclick="togglePass('password2')">👁</button>
        </div>
        <?php if (isset($errors['password2'])): ?>
          <span class="form-error"><?= htmlspecialchars($errors['password2']) ?></span>
        <?php endif; ?>
      </div>

      <!-- Country -->
      <div class="form-group">
        <label class="form-label" for="country">País</label>
        <select class="form-input" id="country" name="country">
          <option value="">— Seleccionar —</option>
          <?php foreach ($countries as $code => $name): ?>
          <option value="<?= $code ?>" <?= ($values['country'] ?? '') === $code ? 'selected' : '' ?>>
            <?= htmlspecialchars($name) ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Job title -->
      <div class="form-group">
        <label class="form-label" for="job_title">Cargo / Título profesional</label>
        <input class="form-input" type="text" id="job_title" name="job_title"
               value="<?= htmlspecialchars($values['jobTitle'] ?? '') ?>"
               placeholder="Network Engineer, CISO, DevOps...">
      </div>

      <!-- Terms note -->
      <p class="register-note">
        Al registrarte, aceptas aprender inglés profesional de TI con dedicación. 🚀
      </p>

      <button type="submit" class="btn btn--primary btn--full btn--lg">
        Crear cuenta y comenzar →
      </button>
    </form>

    <div class="login-links">
      <span>¿Ya tienes cuenta?</span>
      <a href="index.php">Iniciar sesión</a>
    </div>
  </div>

  <div class="login-levels">
    <?php foreach (['A1','A2','B1','B2','C1','C2'] as $code): ?>
    <span class="level-pip" style="background: <?= LEVEL_COLORS[$code] ?>"><?= $code ?></span>
    <?php endforeach; ?>
  </div>
</div>

<script>
function togglePass(id) {
  const el = document.getElementById(id);
  el.type = el.type === 'password' ? 'text' : 'password';
}

// Password strength indicator
document.getElementById('password').addEventListener('input', function() {
  const val   = this.value;
  const bar   = document.getElementById('pwd-bar');
  const label = document.getElementById('pwd-label');
  let score   = 0;

  if (val.length >= 8)  score++;
  if (/[A-Z]/.test(val)) score++;
  if (/[0-9]/.test(val)) score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;

  const levels  = ['', 'Débil', 'Regular', 'Buena', 'Fuerte'];
  const colors  = ['', '#ef4444', '#f59e0b', '#3b82f6', '#10b981'];
  const widths  = ['0%', '25%', '50%', '75%', '100%'];

  bar.style.width      = widths[score];
  bar.style.background = colors[score];
  label.textContent    = levels[score] || '';
});
</script>
</body>
</html>
