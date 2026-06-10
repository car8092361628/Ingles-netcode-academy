<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

// Only admins and instructors
if (!in_array($_SESSION['user_role'] ?? '', ['admin', 'instructor'])) {
    header('Location: dashboard.php');
    exit;
}

$db = db();

// ---- Program-wide stats ----------------------------------------------------
$stmt = $db->query(
    'SELECT COUNT(*)                                              AS total_students,
            COUNT(*) FILTER (WHERE last_login_at >= NOW() - INTERVAL \'7 days\') AS active_7d,
            COUNT(*) FILTER (WHERE last_login_at >= NOW() - INTERVAL \'30 days\') AS active_30d
     FROM users WHERE role = \'student\' AND is_active = TRUE'
);
$stats = $stmt->fetch();

$stmt = $db->query(
    'SELECT COUNT(*) AS total_completions
     FROM user_module_progress WHERE status = \'completed\''
);
$totalCompletions = (int) $stmt->fetchColumn();

$stmt = $db->query('SELECT COUNT(*) FROM quiz_attempts');
$totalQuizAttempts = (int) $stmt->fetchColumn();

$stmt = $db->query('SELECT COALESCE(AVG(score_pct),0) FROM quiz_attempts WHERE passed = TRUE');
$avgPassScore = round((float) $stmt->fetchColumn(), 1);

// ---- Students list with progress -------------------------------------------
$stmt = $db->query(
    'SELECT u.id, u.full_name, u.email, u.country, u.job_title, u.last_login_at, u.created_at,
            COALESCE(ux.total_xp, 0)       AS total_xp,
            COALESCE(ux.rank_name, \'—\')   AS rank_name,
            COALESCE(ux.current_streak, 0)  AS streak,
            COALESCE(so.modules_completed, 0)  AS modules_completed,
            COALESCE(so.pct_program_complete, 0) AS pct_complete
     FROM users u
     LEFT JOIN user_xp ux ON ux.user_id = u.id
     LEFT JOIN v_student_overview so ON so.user_id = u.id
     WHERE u.role = \'student\' AND u.is_active = TRUE
     ORDER BY so.pct_program_complete DESC NULLS LAST, ux.total_xp DESC NULLS LAST'
);
$students = $stmt->fetchAll();

// ---- Completion rate per module (top/bottom 5) -----------------------------
$stmt = $db->query(
    'SELECT m.code, m.title, l.code AS level_code, l.color_hex,
            COUNT(ump.user_id) FILTER (WHERE ump.status = \'completed\')  AS completions,
            COUNT(ump.user_id) AS attempts,
            ROUND(AVG(ump.quiz_best_score) FILTER (WHERE ump.quiz_passed = TRUE), 1) AS avg_score
     FROM modules m
     JOIN levels l ON l.id = m.level_id
     LEFT JOIN user_module_progress ump ON ump.module_id = m.id
     GROUP BY m.id, m.code, m.title, m.order_position, l.code, l.color_hex
     HAVING COUNT(ump.user_id) > 0
     ORDER BY completions DESC
     LIMIT 6'
);
$topModules = $stmt->fetchAll();

// ---- Recent activity -------------------------------------------------------
$stmt = $db->query(
    'SELECT u.full_name, xt.amount, xt.source, xt.description, xt.created_at
     FROM xp_transactions xt
     JOIN users u ON u.id = xt.user_id
     ORDER BY xt.created_at DESC LIMIT 12'
);
$recentActivity = $stmt->fetchAll();

// ---- Level completion heatmap data -----------------------------------------
$stmt = $db->query(
    'SELECT l.code AS level_code, l.color_hex,
            COUNT(DISTINCT u.id)    AS enrolled,
            COUNT(DISTINCT ump.user_id) FILTER (WHERE ump.status = \'completed\' AND completions.cnt = 10) AS level_complete
     FROM levels l
     CROSS JOIN users u
     LEFT JOIN user_module_progress ump ON ump.user_id = u.id
     LEFT JOIN (
         SELECT user_id, level_id, COUNT(*) AS cnt
         FROM user_module_progress ump2
         JOIN modules m2 ON m2.id = ump2.module_id
         WHERE ump2.status = \'completed\'
         GROUP BY user_id, level_id
     ) completions ON completions.user_id = u.id AND completions.level_id = l.id
     WHERE u.role = \'student\' AND u.is_active = TRUE
     GROUP BY l.id, l.code, l.color_hex, l.order_position
     ORDER BY l.order_position'
);
$levelStats = $stmt->fetchAll();

// ---- Pagination for students -----------------------------------------------
$page      = max(1, (int)($_GET['page'] ?? 1));
$perPage   = 15;
$total     = count($students);
$pages     = (int) ceil($total / $perPage);
$paginated = array_slice($students, ($page - 1) * $perPage, $perPage);

// ---- Search filter (client-side via JS, data already loaded) ---------------
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel de Administración — Netcode Academy</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body class="admin-page">

<!-- Navbar -->
<nav class="navbar">
  <a class="navbar__brand" href="admin.php">
    <span class="navbar__logo">⚡</span>
    <span class="navbar__name">Netcode Academy</span>
    <span class="admin-badge">Admin</span>
  </a>
  <div class="navbar__right">
    <a class="btn btn--ghost btn--sm" href="dashboard.php">Vista estudiante</a>
    <a class="btn btn--ghost btn--sm" href="logout.php">Salir</a>
  </div>
</nav>

<!-- Admin sub-nav -->
<div class="admin-subnav">
  <div class="container">
    <a href="admin.php" class="admin-subnav__link admin-subnav__link--active">📊 Resumen</a>
    <a href="admin.php?view=students" class="admin-subnav__link">👥 Estudiantes</a>
    <a href="admin.php?view=modules" class="admin-subnav__link">📚 Módulos</a>
    <a href="admin.php?view=activity" class="admin-subnav__link">⚡ Actividad</a>
  </div>
</div>

<main class="admin-main">
  <div class="container">

    <!-- ============================================================
         SECTION: GLOBAL STATS
    ============================================================ -->
    <section class="admin-section">
      <h2 class="admin-section__title">Resumen del Programa</h2>
      <div class="admin-stats-grid">
        <div class="admin-stat-card">
          <span class="admin-stat-card__icon">👥</span>
          <span class="admin-stat-card__val"><?= number_format((int)$stats['total_students']) ?></span>
          <span class="admin-stat-card__lbl">Estudiantes</span>
          <span class="admin-stat-card__sub"><?= $stats['active_7d'] ?> activos esta semana</span>
        </div>
        <div class="admin-stat-card">
          <span class="admin-stat-card__icon">✅</span>
          <span class="admin-stat-card__val"><?= number_format($totalCompletions) ?></span>
          <span class="admin-stat-card__lbl">Módulos completados</span>
          <span class="admin-stat-card__sub">Total acumulado</span>
        </div>
        <div class="admin-stat-card">
          <span class="admin-stat-card__icon">📝</span>
          <span class="admin-stat-card__val"><?= number_format($totalQuizAttempts) ?></span>
          <span class="admin-stat-card__lbl">Intentos de quiz</span>
          <span class="admin-stat-card__sub">Nota media (aprobados): <?= $avgPassScore ?>%</span>
        </div>
        <div class="admin-stat-card">
          <span class="admin-stat-card__icon">📅</span>
          <span class="admin-stat-card__val"><?= $stats['active_30d'] ?></span>
          <span class="admin-stat-card__lbl">Activos últimos 30 días</span>
          <span class="admin-stat-card__sub">
            <?= $stats['total_students'] > 0
              ? round($stats['active_30d'] / $stats['total_students'] * 100) . '%'
              : '0%' ?> del total
          </span>
        </div>
      </div>
    </section>

    <!-- ============================================================
         SECTION: LEVEL COMPLETION HEATMAP
    ============================================================ -->
    <section class="admin-section">
      <h2 class="admin-section__title">Progreso por Nivel</h2>
      <div class="level-heatmap">
        <?php foreach ($levelStats as $ls):
          $pct = $stats['total_students'] > 0
              ? round((int)$ls['level_complete'] / max(1,(int)$stats['total_students']) * 100)
              : 0;
        ?>
        <div class="level-heatmap-item" style="--level-color: <?= htmlspecialchars($ls['color_hex']) ?>">
          <div class="level-heatmap-item__code"><?= htmlspecialchars($ls['level_code']) ?></div>
          <div class="progress-bar" style="height: 8px">
            <div class="progress-bar__fill" style="width: <?= $pct ?>%"></div>
          </div>
          <div class="level-heatmap-item__meta">
            <span><?= (int)$ls['level_complete'] ?> completaron</span>
            <span><?= $pct ?>%</span>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </section>

    <div class="admin-two-col">

      <!-- ============================================================
           SECTION: TOP MODULES
      ============================================================ -->
      <section class="admin-section">
        <h2 class="admin-section__title">Módulos más completados</h2>
        <?php if (empty($topModules)): ?>
          <p class="admin-empty">Sin datos todavía.</p>
        <?php else: ?>
        <table class="admin-table">
          <thead>
            <tr>
              <th>Módulo</th>
              <th>Nivel</th>
              <th>Completados</th>
              <th>Nota media</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($topModules as $tm): ?>
            <tr>
              <td>
                <span style="font-weight:600; color: var(--text-100)"><?= htmlspecialchars($tm['code']) ?></span><br>
                <small><?= htmlspecialchars(mb_substr($tm['title'], 0, 40)) ?></small>
              </td>
              <td>
                <span class="level-dot" style="background: <?= htmlspecialchars($tm['color_hex']) ?>">
                  <?= htmlspecialchars($tm['level_code']) ?>
                </span>
              </td>
              <td><?= (int)$tm['completions'] ?></td>
              <td><?= $tm['avg_score'] ? $tm['avg_score'] . '%' : '—' ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php endif; ?>
      </section>

      <!-- ============================================================
           SECTION: RECENT ACTIVITY
      ============================================================ -->
      <section class="admin-section">
        <h2 class="admin-section__title">Actividad reciente</h2>
        <ul class="admin-activity">
          <?php foreach ($recentActivity as $act): ?>
          <li class="admin-activity__item">
            <span class="admin-activity__icon">
              <?= match($act['source']) {
                'lesson'     => '📖',
                'quiz'       => '📝',
                'level_exam' => '🏆',
                'streak'     => '🔥',
                'badge'      => '🏅',
                'vocabulary' => '📚',
                default      => '✦'
              } ?>
            </span>
            <span class="admin-activity__name"><?= htmlspecialchars($act['full_name']) ?></span>
            <span class="admin-activity__desc"><?= htmlspecialchars($act['description'] ?? $act['source']) ?></span>
            <span class="admin-activity__xp">+<?= (int)$act['amount'] ?> XP</span>
            <span class="admin-activity__time">
              <?= $act['created_at'] ? date('d/m H:i', strtotime($act['created_at'])) : '' ?>
            </span>
          </li>
          <?php endforeach; ?>
          <?php if (empty($recentActivity)): ?>
            <li class="admin-activity__empty">Sin actividad registrada.</li>
          <?php endif; ?>
        </ul>
      </section>

    </div><!-- /admin-two-col -->

    <!-- ============================================================
         SECTION: STUDENT TABLE
    ============================================================ -->
    <section class="admin-section" id="students">
      <div class="admin-section-header">
        <h2 class="admin-section__title">Estudiantes (<?= count($students) ?>)</h2>
        <div class="admin-search">
          <input class="form-input" type="search" id="student-search"
                 placeholder="🔍 Buscar por nombre o email..." oninput="filterStudents(this.value)">
        </div>
      </div>

      <div class="admin-table-wrap">
        <table class="admin-table admin-table--students" id="students-table">
          <thead>
            <tr>
              <th>Estudiante</th>
              <th>País</th>
              <th>Progreso</th>
              <th>Módulos</th>
              <th>XP</th>
              <th>Rango</th>
              <th>Racha</th>
              <th>Último acceso</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($paginated as $s): ?>
            <tr data-search="<?= htmlspecialchars(strtolower($s['full_name'] . ' ' . $s['email'])) ?>">
              <td class="student-cell">
                <span class="student-avatar"><?= mb_strtoupper(mb_substr($s['full_name'], 0, 1)) ?></span>
                <div>
                  <span class="student-name"><?= htmlspecialchars($s['full_name']) ?></span>
                  <small class="student-email"><?= htmlspecialchars($s['email']) ?></small>
                </div>
              </td>
              <td><?= htmlspecialchars($s['country'] ?? '—') ?></td>
              <td style="min-width: 140px">
                <div class="progress-bar" style="height: 5px; margin-bottom: .3rem">
                  <div class="progress-bar__fill" style="width: <?= min(100, round((float)$s['pct_complete'])) ?>%"></div>
                </div>
                <small><?= round((float)$s['pct_complete']) ?>%</small>
              </td>
              <td><?= (int)$s['modules_completed'] ?> / 60</td>
              <td style="color: var(--xp-gold); font-weight: 700">
                <?= number_format((int)$s['total_xp']) ?>
              </td>
              <td><small><?= htmlspecialchars($s['rank_name']) ?></small></td>
              <td>
                <?php if ((int)$s['streak'] > 0): ?>
                  <span class="streak-badge streak-badge--active">🔥 <?= (int)$s['streak'] ?></span>
                <?php else: ?>
                  <span class="streak-badge">—</span>
                <?php endif; ?>
              </td>
              <td>
                <small>
                  <?= $s['last_login_at'] ? date('d/m/Y', strtotime($s['last_login_at'])) : 'Nunca' ?>
                </small>
              </td>
              <td>
                <a href="admin-student.php?id=<?= (int)$s['id'] ?>" class="btn btn--ghost btn--sm">
                  Ver →
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <?php if ($pages > 1): ?>
      <div class="pagination">
        <?php for ($p = 1; $p <= $pages; $p++): ?>
        <a href="?page=<?= $p ?>#students"
           class="pagination__btn <?= $p === $page ? 'pagination__btn--active' : '' ?>">
          <?= $p ?>
        </a>
        <?php endfor; ?>
      </div>
      <?php endif; ?>
    </section>

  </div>
</main>

<script src="js/app.js"></script>
<script>
  const APP = { userId: <?= (int)$_SESSION['user_id'] ?>, totalXp: 0 };

  function filterStudents(query) {
    const rows = document.querySelectorAll('#students-table tbody tr');
    const q    = query.toLowerCase();
    rows.forEach(row => {
      const text = row.dataset.search || '';
      row.style.display = text.includes(q) ? '' : 'none';
    });
  }
</script>
</body>
</html>
