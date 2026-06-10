<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

$userId    = (int) $_SESSION['user_id'];
$levelCode = strtoupper(trim($_GET['code'] ?? ''));
$db        = db();

if (!$levelCode) { header('Location: dashboard.php'); exit; }

// ---- Fetch level -----------------------------------------------------------
$stmt = $db->prepare('SELECT * FROM levels WHERE code = ?');
$stmt->execute([$levelCode]);
$level = $stmt->fetch();
if (!$level) { header('Location: dashboard.php'); exit; }

// ---- Fetch all modules with user progress ----------------------------------
$stmt = $db->prepare(
    'SELECT m.id, m.code, m.title, m.order_position, m.module_number,
            m.total_lessons, m.quiz_questions, m.quiz_pass_score,
            m.xp_per_lesson, m.xp_quiz_pass, m.xp_quiz_perfect,
            COALESCE(ump.status, \'not_started\')  AS status,
            COALESCE(ump.lessons_completed, 0)     AS lessons_completed,
            COALESCE(ump.quiz_passed, FALSE)        AS quiz_passed,
            COALESCE(ump.quiz_best_score, 0)        AS quiz_best_score,
            COALESCE(ump.quiz_attempts_count, 0)    AS quiz_attempts,
            COALESCE(ump.xp_earned, 0)              AS xp_earned,
            ump.completed_at
     FROM modules m
     LEFT JOIN user_module_progress ump ON ump.module_id = m.id AND ump.user_id = ?
     WHERE m.level_id = ?
     ORDER BY m.order_position'
);
$stmt->execute([$userId, (int)$level['id']]);
$modules = $stmt->fetchAll();

// ---- Enrollment check ------------------------------------------------------
$stmt = $db->prepare('SELECT status FROM enrollments WHERE user_id = ? AND level_id = ?');
$stmt->execute([$userId, (int)$level['id']]);
$enrollment = $stmt->fetch();

// Auto-enroll if accessing the level (but not yet enrolled)
if (!$enrollment) {
    $db->prepare('INSERT INTO enrollments (user_id, level_id) VALUES (?, ?)')
       ->execute([$userId, (int)$level['id']]);
}

// ---- Level statistics ------------------------------------------------------
$completedModules   = 0;
$inProgressModules  = 0;
$totalXpEarned      = 0;
$totalXpAvailable   = 0;

foreach ($modules as $m) {
    if ($m['status'] === 'completed')   $completedModules++;
    if ($m['status'] === 'in_progress') $inProgressModules++;
    $totalXpEarned    += (int)$m['xp_earned'];
    $totalXpAvailable += ((int)$m['xp_per_lesson'] * (int)$m['total_lessons']) + (int)$m['xp_quiz_pass'];
}

$totalModules    = count($modules);
$levelPct        = $totalModules > 0 ? round($completedModules / $totalModules * 100) : 0;
$levelComplete   = $completedModules === $totalModules && $totalModules > 0;

// ---- Unlock logic ----------------------------------------------------------
// A module is unlocked if: it's the first, OR the previous module is completed
function isModuleLocked(array $modules, int $index): bool {
    if ($index === 0) return false;
    return $modules[$index - 1]['status'] !== 'completed';
}

// ---- Next level info -------------------------------------------------------
$levelOrder    = (int)$level['order_position'];
$levelCodes    = ['A1','A2','B1','B2','C1','C2'];
$nextLevelCode = $levelCodes[$levelOrder] ?? null; // order_position is 1-based
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($level['name']) ?> — Netcode Academy</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body class="level-page">

<!-- Navbar -->
<nav class="navbar">
  <a class="navbar__brand" href="dashboard.php">
    <span class="navbar__logo">⚡</span>
    <span class="navbar__name">Netcode Academy</span>
  </a>
  <div class="navbar__breadcrumb">
    <a href="dashboard.php">Dashboard</a>
    <span class="breadcrumb__sep">›</span>
    <span><?= htmlspecialchars($level['name']) ?></span>
  </div>
  <div class="navbar__right">
    <a class="btn btn--ghost btn--sm" href="dashboard.php">← Dashboard</a>
  </div>
</nav>

<!-- Level Hero -->
<header class="level-hero" style="--level-color: <?= htmlspecialchars($level['color_hex']) ?>">
  <div class="container">
    <div class="level-hero__inner">

      <!-- Left: info -->
      <div class="level-hero__info">
        <div class="level-hero__badge"><?= htmlspecialchars($level['code']) ?></div>
        <h1 class="level-hero__title"><?= htmlspecialchars($level['name']) ?></h1>
        <?php if ($level['description']): ?>
          <p class="level-hero__desc"><?= htmlspecialchars($level['description']) ?></p>
        <?php endif; ?>

        <!-- Level progress bar -->
        <div class="level-hero__progress">
          <div class="level-hero__progress-bar">
            <div class="level-hero__progress-fill" style="width: <?= $levelPct ?>%"></div>
          </div>
          <span class="level-hero__progress-text">
            <?= $completedModules ?> / <?= $totalModules ?> módulos completados
            (<?= $levelPct ?>%)
          </span>
        </div>
      </div>

      <!-- Right: stats -->
      <div class="level-hero__stats">
        <div class="level-stat">
          <span class="level-stat__val"><?= $completedModules ?></span>
          <span class="level-stat__lbl">Completados</span>
        </div>
        <div class="level-stat">
          <span class="level-stat__val"><?= $inProgressModules ?></span>
          <span class="level-stat__lbl">En progreso</span>
        </div>
        <div class="level-stat">
          <span class="level-stat__val" style="color: var(--xp-gold)">
            <?= number_format($totalXpEarned) ?>
          </span>
          <span class="level-stat__lbl">XP ganados</span>
        </div>
        <div class="level-stat">
          <span class="level-stat__val"><?= number_format($totalXpAvailable) ?></span>
          <span class="level-stat__lbl">XP disponibles</span>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- Main content -->
<main class="level-content">
  <div class="container">

    <!-- Level complete banner -->
    <?php if ($levelComplete): ?>
    <div class="level-complete-banner">
      <span class="level-complete-banner__icon">🏆</span>
      <div class="level-complete-banner__text">
        <strong>¡Nivel <?= htmlspecialchars($level['code']) ?> completado!</strong>
        <p>Has completado todos los módulos de <?= htmlspecialchars($level['name']) ?>.</p>
      </div>
      <?php if ($nextLevelCode): ?>
        <a href="level.php?code=<?= urlencode($nextLevelCode) ?>" class="btn btn--primary">
          Continuar a <?= $nextLevelCode ?> →
        </a>
      <?php else: ?>
        <span class="tag tag--success" style="font-size: .9rem; padding: .4rem .8rem;">
          ¡Programa completo! 🎓
        </span>
      <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Modules grid -->
    <div class="modules-section">
      <h2 class="section-title">
        Módulos de <?= htmlspecialchars($level['name']) ?>
      </h2>

      <div class="modules-grid">
        <?php foreach ($modules as $i => $mod):
          $locked    = isModuleLocked($modules, $i);
          $completed = $mod['status'] === 'completed';
          $active    = $mod['status'] === 'in_progress';
          $xpMax     = ((int)$mod['xp_per_lesson'] * (int)$mod['total_lessons']) + (int)$mod['xp_quiz_pass'];
          $lessonPct = (int)$mod['total_lessons'] > 0
              ? round((int)$mod['lessons_completed'] / (int)$mod['total_lessons'] * 100)
              : 0;
          $cardClass = $completed ? 'module-card--complete'
              : ($active   ? 'module-card--active'
              : ($locked   ? 'module-card--locked' : ''));
        ?>
        <div class="module-card <?= $cardClass ?>"
             style="--level-color: <?= htmlspecialchars($level['color_hex']) ?>">

          <!-- Top row: number + status -->
          <div class="module-card__top">
            <span class="module-card__num"><?= $mod['module_number'] ?></span>
            <?php if ($completed): ?>
              <span class="module-card__status module-card__status--done">✓ Completado</span>
            <?php elseif ($active): ?>
              <span class="module-card__status module-card__status--active">● En progreso</span>
            <?php elseif ($locked): ?>
              <span class="module-card__status module-card__status--locked">🔒 Bloqueado</span>
            <?php else: ?>
              <span class="module-card__status module-card__status--open">○ Disponible</span>
            <?php endif; ?>
          </div>

          <!-- Code + Title -->
          <div class="module-card__code"><?= htmlspecialchars($mod['code']) ?></div>
          <h3 class="module-card__title"><?= htmlspecialchars($mod['title']) ?></h3>

          <!-- Lesson progress bar -->
          <div class="module-card__progress">
            <div class="progress-bar" style="height: 4px">
              <div class="progress-bar__fill" style="width: <?= $lessonPct ?>%"></div>
            </div>
            <div class="module-card__progress-text">
              <span><?= $mod['lessons_completed'] ?>/<?= $mod['total_lessons'] ?> lecciones</span>
              <?php if ($mod['quiz_passed']): ?>
                <span style="color: var(--success)">Quiz ✓ <?= $mod['quiz_best_score'] ?>%</span>
              <?php elseif ($mod['quiz_attempts'] > 0): ?>
                <span style="color: var(--warning)">Quiz <?= $mod['quiz_best_score'] ?>% (<?= $mod['quiz_attempts'] ?> intentos)</span>
              <?php else: ?>
                <span>Quiz pendiente</span>
              <?php endif; ?>
            </div>
          </div>

          <!-- XP info -->
          <div class="module-card__xp">
            <span style="color: var(--xp-gold)">✦ <?= number_format((int)$mod['xp_earned']) ?></span>
            <span>/ <?= number_format($xpMax) ?> XP</span>
          </div>

          <!-- Action -->
          <div class="module-card__footer">
            <?php if ($locked): ?>
              <span class="module-card__locked-msg">Completa el módulo anterior primero</span>
            <?php else: ?>
              <a href="module.php?code=<?= urlencode($mod['code']) ?>"
                 class="btn btn--primary btn--sm btn--full">
                <?php
                  echo $completed ? 'Repasar módulo'
                    : ($active    ? 'Continuar →'
                                  : 'Comenzar →');
                ?>
              </a>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</main>

<script src="js/app.js"></script>
<script>const APP = { userId: <?= $userId ?>, totalXp: 0 };</script>
</body>
</html>
