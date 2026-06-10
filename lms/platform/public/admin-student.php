<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

if (!in_array($_SESSION['user_role'] ?? '', ['admin', 'instructor'])) {
    header('Location: dashboard.php'); exit;
}

$targetId = (int) ($_GET['id'] ?? 0);
if (!$targetId) { header('Location: admin.php'); exit; }

$db = db();

// ---- Student profile -------------------------------------------------------
$stmt = $db->prepare(
    'SELECT u.*, ux.total_xp, ux.rank_name, ux.rank_number,
            ux.current_streak, ux.longest_streak, ux.last_activity
     FROM users u
     LEFT JOIN user_xp ux ON ux.user_id = u.id
     WHERE u.id = ? AND u.role = \'student\''
);
$stmt->execute([$targetId]);
$student = $stmt->fetch();
if (!$student) { header('Location: admin.php'); exit; }

// ---- Progress per level ----------------------------------------------------
$stmt = $db->prepare(
    'SELECT * FROM v_level_progress WHERE user_id = ? ORDER BY order_position'
);
$stmt->execute([$targetId]);
$levelProgress = $stmt->fetchAll();

// ---- All module progress ---------------------------------------------------
$stmt = $db->prepare(
    'SELECT m.code, m.title, m.order_position, l.code AS level_code, l.color_hex,
            COALESCE(ump.status, \'not_started\')   AS status,
            COALESCE(ump.lessons_completed, 0)      AS lessons_completed,
            m.total_lessons,
            COALESCE(ump.quiz_passed, FALSE)         AS quiz_passed,
            COALESCE(ump.quiz_best_score, 0)         AS quiz_best_score,
            COALESCE(ump.quiz_attempts_count, 0)     AS quiz_attempts,
            COALESCE(ump.xp_earned, 0)               AS xp_earned,
            ump.completed_at
     FROM modules m
     JOIN levels l ON l.id = m.level_id
     LEFT JOIN user_module_progress ump ON ump.module_id = m.id AND ump.user_id = ?
     ORDER BY m.order_position'
);
$stmt->execute([$targetId]);
$allModules = $stmt->fetchAll();

// ---- Quiz attempt history --------------------------------------------------
$stmt = $db->prepare(
    'SELECT qa.attempt_number, qa.score_pct, qa.passed, qa.completed_at,
            m.code AS module_code, m.title AS module_title, l.code AS level_code, l.color_hex
     FROM quiz_attempts qa
     JOIN modules m ON m.id = qa.module_id
     JOIN levels l ON l.id = m.level_id
     WHERE qa.user_id = ? AND qa.completed_at IS NOT NULL
     ORDER BY qa.completed_at DESC LIMIT 20'
);
$stmt->execute([$targetId]);
$quizHistory = $stmt->fetchAll();

// ---- XP history ------------------------------------------------------------
$stmt = $db->prepare(
    'SELECT amount, source, description, created_at
     FROM xp_transactions WHERE user_id = ?
     ORDER BY created_at DESC LIMIT 15'
);
$stmt->execute([$targetId]);
$xpHistory = $stmt->fetchAll();

// ---- Badges ----------------------------------------------------------------
$stmt = $db->prepare(
    'SELECT b.name, b.icon, b.description, ub.earned_at
     FROM user_badges ub JOIN badges b ON b.id = ub.badge_id
     WHERE ub.user_id = ? ORDER BY ub.earned_at DESC'
);
$stmt->execute([$targetId]);
$studentBadges = $stmt->fetchAll();

// ---- Summary counts --------------------------------------------------------
$completedModules = 0;
foreach ($allModules as $m) {
    if ($m['status'] === 'completed') $completedModules++;
}
$xp   = (int)($student['total_xp'] ?? 0);
$rank = get_rank($xp);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($student['full_name']) ?> — Admin | Netcode Academy</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body class="admin-page">

<nav class="navbar">
  <a class="navbar__brand" href="admin.php">
    <span class="navbar__logo">⚡</span>
    <span class="navbar__name">Netcode Academy</span>
    <span class="admin-badge">Admin</span>
  </a>
  <div class="navbar__breadcrumb">
    <a href="admin.php">Admin</a>
    <span class="breadcrumb__sep">›</span>
    <span><?= htmlspecialchars($student['full_name']) ?></span>
  </div>
  <div class="navbar__right">
    <a class="btn btn--ghost btn--sm" href="admin.php">← Volver</a>
  </div>
</nav>

<main class="admin-main">
  <div class="container">

    <!-- ============================================================
         STUDENT PROFILE CARD
    ============================================================ -->
    <section class="admin-section">
      <div class="student-profile-card">

        <!-- Avatar + basic info -->
        <div class="student-profile-card__avatar">
          <?= mb_strtoupper(mb_substr($student['full_name'], 0, 2)) ?>
        </div>
        <div class="student-profile-card__info">
          <h1 class="student-profile-card__name"><?= htmlspecialchars($student['full_name']) ?></h1>
          <div class="student-profile-card__meta">
            <span>📧 <?= htmlspecialchars($student['email']) ?></span>
            <?php if ($student['country']): ?>
              <span>🌍 <?= htmlspecialchars($student['country']) ?></span>
            <?php endif; ?>
            <?php if ($student['job_title']): ?>
              <span>💼 <?= htmlspecialchars($student['job_title']) ?></span>
            <?php endif; ?>
            <span>📅 Registrado: <?= date('d/m/Y', strtotime($student['created_at'])) ?></span>
            <span>🕐 Último acceso: <?= $student['last_login_at'] ? date('d/m/Y H:i', strtotime($student['last_login_at'])) : 'Nunca' ?></span>
          </div>
        </div>

        <!-- XP / rank -->
        <div class="student-profile-card__xp">
          <div class="rank-card" style="padding: 1rem; min-width: 280px">
            <div class="rank-card__icon">🎖️</div>
            <div class="rank-card__info">
              <span class="rank-card__label">Rango</span>
              <span class="rank-card__name" style="font-size: 1.1rem"><?= htmlspecialchars($rank['name']) ?></span>
              <span class="rank-card__num"><?= number_format($xp) ?> XP total</span>
            </div>
          </div>
        </div>

      </div>

      <!-- Stats row -->
      <div class="stats-row" style="margin-top: 1.25rem">
        <div class="stat-card">
          <span class="stat-card__value"><?= $completedModules ?> / 60</span>
          <span class="stat-card__label">Módulos completados</span>
        </div>
        <div class="stat-card">
          <span class="stat-card__value"><?= round($completedModules / 60 * 100) ?>%</span>
          <span class="stat-card__label">Programa completado</span>
        </div>
        <div class="stat-card">
          <span class="stat-card__value"><?= (int)($student['current_streak'] ?? 0) ?></span>
          <span class="stat-card__label">Racha actual (días)</span>
        </div>
        <div class="stat-card">
          <span class="stat-card__value"><?= (int)($student['longest_streak'] ?? 0) ?></span>
          <span class="stat-card__label">Racha más larga</span>
        </div>
      </div>
    </section>

    <!-- ============================================================
         LEVEL PROGRESS OVERVIEW
    ============================================================ -->
    <section class="admin-section">
      <h2 class="admin-section__title">Progreso por Nivel</h2>
      <div class="level-progress-overview">
        <?php foreach ($levelProgress as $lp): ?>
        <div class="lpo-row" style="--level-color: <?= htmlspecialchars($lp['color_hex']) ?>">
          <span class="lpo-code"><?= htmlspecialchars($lp['level_code']) ?></span>
          <div class="progress-bar lpo-bar">
            <div class="progress-bar__fill" style="width: <?= min(100,(float)($lp['pct_complete'] ?? 0)) ?>%"></div>
          </div>
          <span class="lpo-modules">
            <?= (int)$lp['completed_modules'] ?>/<?= (int)$lp['total_modules'] ?> módulos
          </span>
          <span class="lpo-xp" style="color: var(--xp-gold)">
            ✦ <?= number_format((int)$lp['xp_earned']) ?> XP
          </span>
          <span class="lpo-pct"><?= round((float)($lp['pct_complete'] ?? 0)) ?>%</span>
        </div>
        <?php endforeach; ?>
      </div>
    </section>

    <div class="admin-two-col">

      <!-- ============================================================
           MODULE PROGRESS TABLE
      ============================================================ -->
      <section class="admin-section">
        <h2 class="admin-section__title">Detalle por Módulo</h2>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr><th>Módulo</th><th>Nivel</th><th>Estado</th><th>Lecciones</th><th>Quiz</th><th>XP</th></tr>
            </thead>
            <tbody>
              <?php foreach ($allModules as $mod):
                if ($mod['status'] === 'not_started') continue;
              ?>
              <tr>
                <td>
                  <span style="font-weight:600; color: var(--text-100)"><?= htmlspecialchars($mod['code']) ?></span><br>
                  <small><?= htmlspecialchars(mb_substr($mod['title'], 0, 35)) ?>…</small>
                </td>
                <td>
                  <span class="level-dot" style="background: <?= htmlspecialchars($mod['color_hex']) ?>">
                    <?= htmlspecialchars($mod['level_code']) ?>
                  </span>
                </td>
                <td>
                  <?php if ($mod['status'] === 'completed'): ?>
                    <span class="tag tag--success">✓</span>
                  <?php else: ?>
                    <span class="tag tag--warning">…</span>
                  <?php endif; ?>
                </td>
                <td><?= $mod['lessons_completed'] ?>/<?= $mod['total_lessons'] ?></td>
                <td>
                  <?php if ($mod['quiz_passed']): ?>
                    <span style="color: var(--success)"><?= $mod['quiz_best_score'] ?>%</span>
                  <?php elseif ($mod['quiz_attempts'] > 0): ?>
                    <span style="color: var(--warning)"><?= $mod['quiz_best_score'] ?>%</span>
                  <?php else: ?>
                    <span style="color: var(--text-500)">—</span>
                  <?php endif; ?>
                </td>
                <td style="color: var(--xp-gold)"><?= number_format((int)$mod['xp_earned']) ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </section>

      <!-- ============================================================
           RIGHT COLUMN: XP HISTORY + BADGES
      ============================================================ -->
      <div>

        <!-- Quiz history -->
        <section class="admin-section">
          <h2 class="admin-section__title">Historial de Quizzes</h2>
          <?php if (empty($quizHistory)): ?>
            <p class="admin-empty">Sin intentos registrados.</p>
          <?php else: ?>
          <ul class="quiz-history-list">
            <?php foreach ($quizHistory as $qa): ?>
            <li class="quiz-history-item <?= $qa['passed'] ? 'quiz-history-item--pass' : 'quiz-history-item--fail' ?>">
              <span class="level-dot" style="background: <?= htmlspecialchars($qa['color_hex']) ?>">
                <?= htmlspecialchars($qa['level_code']) ?>
              </span>
              <span class="quiz-history-item__module"><?= htmlspecialchars($qa['module_code']) ?></span>
              <span class="quiz-history-item__score">
                <?= number_format((float)$qa['score_pct'], 1) ?>%
              </span>
              <span class="quiz-history-item__status">
                <?= $qa['passed'] ? '✓' : '✗' ?>
              </span>
              <span class="quiz-history-item__date">
                <?= $qa['completed_at'] ? date('d/m/Y', strtotime($qa['completed_at'])) : '—' ?>
              </span>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>
        </section>

        <!-- XP history -->
        <section class="admin-section">
          <h2 class="admin-section__title">Últimas transacciones XP</h2>
          <ul class="activity-list">
            <?php foreach ($xpHistory as $tx): ?>
            <li class="activity-item">
              <span class="activity-item__icon">
                <?= match($tx['source']) {
                  'lesson'=>'📖','quiz'=>'📝','level_exam'=>'🏆',
                  'streak'=>'🔥','badge'=>'🏅','vocabulary'=>'📚',default=>'✦'
                } ?>
              </span>
              <span class="activity-item__desc"><?= htmlspecialchars($tx['description'] ?? $tx['source']) ?></span>
              <span class="activity-item__xp">+<?= (int)$tx['amount'] ?> XP</span>
            </li>
            <?php endforeach; ?>
          </ul>
        </section>

        <!-- Badges -->
        <section class="admin-section">
          <h2 class="admin-section__title">Insignias (<?= count($studentBadges) ?>)</h2>
          <?php if (empty($studentBadges)): ?>
            <p class="admin-empty">Sin insignias todavía.</p>
          <?php else: ?>
          <div class="badges-grid">
            <?php foreach ($studentBadges as $b): ?>
            <div class="badge-item" title="<?= htmlspecialchars($b['description']) ?>">
              <span class="badge-item__icon"><?= $b['icon'] ?></span>
              <span class="badge-item__name"><?= htmlspecialchars($b['name']) ?></span>
            </div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </section>

      </div>
    </div><!-- /admin-two-col -->

  </div>
</main>

<script src="js/app.js"></script>
<script>const APP = { userId: <?= (int)$_SESSION['user_id'] ?>, totalXp: 0 };</script>
</body>
</html>
