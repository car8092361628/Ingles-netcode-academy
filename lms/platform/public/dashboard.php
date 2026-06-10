<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

$userId = (int) $_SESSION['user_id'];
$db     = db();

// --- Fetch student overview ---
$stmt = $db->prepare('SELECT * FROM v_student_overview WHERE user_id = ?');
$stmt->execute([$userId]);
$overview = $stmt->fetch();

// --- Fetch level progress ---
$stmt = $db->prepare('SELECT * FROM v_level_progress WHERE user_id = ? ORDER BY order_position');
$stmt->execute([$userId]);
$levelProgress = $stmt->fetchAll();

// --- Fetch recent XP transactions ---
$stmt = $db->prepare(
    'SELECT amount, source, description, created_at
     FROM xp_transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT 8'
);
$stmt->execute([$userId]);
$recentXp = $stmt->fetchAll();

// --- Fetch user badges ---
$stmt = $db->prepare(
    'SELECT b.name, b.icon, b.description, ub.earned_at
     FROM user_badges ub JOIN badges b ON b.id = ub.badge_id
     WHERE ub.user_id = ? ORDER BY ub.earned_at DESC'
);
$stmt->execute([$userId]);
$badges = $stmt->fetchAll();

// --- Next module to study ---
$stmt = $db->prepare(
    'SELECT m.code, m.title, m.order_position, l.code AS level_code, l.color_hex,
            ump.status, ump.lessons_completed, ump.quiz_passed
     FROM modules m
     JOIN levels l ON l.id = m.level_id
     LEFT JOIN user_module_progress ump ON ump.module_id = m.id AND ump.user_id = ?
     WHERE ump.status = \'in_progress\'
        OR (ump.status IS NULL AND m.order_position = (
              SELECT COALESCE(MAX(ump2.module_id), 0) + 1
              FROM user_module_progress ump2 WHERE ump2.user_id = ?
           ))
     ORDER BY m.order_position ASC LIMIT 1'
);
$stmt->execute([$userId, $userId]);
$nextModule = $stmt->fetch();

// --- XP / rank info ---
$xp       = (int) ($overview['total_xp'] ?? 0);
$rank     = get_rank($xp);
$xpToNext = xp_to_next_rank($xp);
$rankPct  = $rank['max'] === PHP_INT_MAX ? 100 : round(($xp - $rank['min']) / ($rank['max'] - $rank['min']) * 100);
$streak   = (int) ($overview['current_streak'] ?? 0);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mi Progreso — Netcode Academy</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body class="dashboard-page">

<!-- ============================================================
     TOP NAV
============================================================ -->
<nav class="navbar">
  <a class="navbar__brand" href="dashboard.php">
    <span class="navbar__logo">⚡</span>
    <span class="navbar__name">Netcode Academy</span>
  </a>
  <div class="navbar__center">
    <span class="xp-pill">
      <span class="xp-pill__icon">✦</span>
      <span class="xp-pill__value" id="nav-xp"><?= number_format($xp) ?></span>
      <span class="xp-pill__label">XP</span>
    </span>
  </div>
  <div class="navbar__right">
    <span class="streak-badge <?= $streak > 0 ? 'streak-badge--active' : '' ?>">
      🔥 <?= $streak ?> días
    </span>
    <a class="btn btn--ghost btn--sm" href="profile.php"><?= htmlspecialchars($overview['full_name'] ?? 'Student') ?></a>
    <a class="btn btn--ghost btn--sm" href="logout.php">Salir</a>
  </div>
</nav>

<!-- ============================================================
     HERO: RANK + XP BAR
============================================================ -->
<section class="hero-rank">
  <div class="container">
    <div class="hero-rank__grid">

      <!-- Rank card -->
      <div class="rank-card">
        <div class="rank-card__icon">🎖️</div>
        <div class="rank-card__info">
          <span class="rank-card__label">Tu rango actual</span>
          <h2 class="rank-card__name"><?= htmlspecialchars($rank['name']) ?></h2>
          <span class="rank-card__num">Nivel <?= $rank['num'] ?> / 10</span>
        </div>
        <div class="rank-card__xp-area">
          <div class="xp-bar">
            <div class="xp-bar__fill" style="width: <?= $rankPct ?>%"></div>
          </div>
          <p class="xp-bar__label">
            <strong><?= number_format($xp) ?></strong> XP
            <?php if ($rank['num'] < 10): ?>
              — faltan <strong><?= number_format($xpToNext) ?></strong> para
              <em><?= htmlspecialchars(XP_RANKS[$rank['num']]['name']) ?></em>
            <?php else: ?>
              — <strong>¡Rango máximo alcanzado!</strong>
            <?php endif; ?>
          </p>
        </div>
      </div>

      <!-- Stats row -->
      <div class="stats-row">
        <div class="stat-card">
          <span class="stat-card__value"><?= $overview['modules_completed'] ?? 0 ?></span>
          <span class="stat-card__label">Módulos completados</span>
        </div>
        <div class="stat-card">
          <span class="stat-card__value"><?= round($overview['pct_program_complete'] ?? 0) ?>%</span>
          <span class="stat-card__label">Programa completado</span>
        </div>
        <div class="stat-card">
          <span class="stat-card__value"><?= $streak ?></span>
          <span class="stat-card__label">Racha actual (días)</span>
        </div>
        <div class="stat-card">
          <span class="stat-card__value"><?= count($badges) ?></span>
          <span class="stat-card__label">Insignias ganadas</span>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============================================================
     CONTINUE LEARNING BANNER
============================================================ -->
<?php if ($nextModule): ?>
<section class="continue-banner" style="--level-color: <?= htmlspecialchars($nextModule['color_hex']) ?>">
  <div class="container">
    <div class="continue-banner__inner">
      <div class="continue-banner__info">
        <span class="continue-banner__tag"><?= htmlspecialchars($nextModule['level_code']) ?></span>
        <span class="continue-banner__module"><?= htmlspecialchars($nextModule['code']) ?></span>
        <h3 class="continue-banner__title"><?= htmlspecialchars($nextModule['title']) ?></h3>
        <div class="continue-banner__meta">
          <?php if ($nextModule['status'] === 'in_progress'): ?>
            <span class="tag tag--warning">En progreso</span>
            <span class="continue-banner__lessons">
              <?= $nextModule['lessons_completed'] ?>/4 lecciones completadas
            </span>
          <?php else: ?>
            <span class="tag tag--info">Siguiente módulo</span>
          <?php endif; ?>
        </div>
      </div>
      <a href="module.php?code=<?= urlencode($nextModule['code']) ?>" class="btn btn--primary btn--lg">
        <?= $nextModule['status'] === 'in_progress' ? 'Continuar' : 'Comenzar' ?> →
      </a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============================================================
     MAIN CONTENT
============================================================ -->
<main class="main-content">
  <div class="container">
    <div class="content-grid">

      <!-- LEFT: Level progress cards -->
      <section class="levels-section">
        <h2 class="section-title">Progreso por Nivel</h2>
        <div class="levels-grid">
          <?php foreach ($levelProgress as $lp): ?>
          <?php
            $pct      = (float) ($lp['pct_complete'] ?? 0);
            $isLocked = $pct === 0.0 && ($lp['order_position'] ?? 0) > 1;
            // Unlock logic: unlocked if previous level ≥ 80% complete
            // Simple check: if order_position=1 always open, else check previous
          ?>
          <div class="level-card <?= $pct >= 100 ? 'level-card--complete' : ($pct > 0 ? 'level-card--active' : 'level-card--locked') ?>"
               style="--level-color: <?= htmlspecialchars($lp['color_hex']) ?>">

            <div class="level-card__header">
              <span class="level-card__badge"><?= htmlspecialchars($lp['level_code']) ?></span>
              <span class="level-card__name"><?= htmlspecialchars($lp['level_name']) ?></span>
              <?php if ($pct >= 100): ?>
                <span class="level-card__check">✓</span>
              <?php endif; ?>
            </div>

            <div class="level-card__progress">
              <div class="progress-bar">
                <div class="progress-bar__fill" style="width: <?= min(100, $pct) ?>%"></div>
              </div>
              <span class="progress-bar__text">
                <?= $lp['completed_modules'] ?> / <?= $lp['total_modules'] ?> módulos
              </span>
            </div>

            <div class="level-card__stats">
              <span>✦ <?= number_format((int)$lp['xp_earned']) ?> XP</span>
              <span><?= round($pct) ?>%</span>
            </div>

            <a href="level.php?code=<?= urlencode($lp['level_code']) ?>"
               class="level-card__link">
              <?= $pct >= 100 ? 'Ver resultados' : ($pct > 0 ? 'Continuar' : 'Comenzar') ?> →
            </a>
          </div>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- RIGHT: Sidebar -->
      <aside class="sidebar">

        <!-- XP History -->
        <div class="widget">
          <h3 class="widget__title">Actividad Reciente</h3>
          <ul class="activity-list">
            <?php foreach ($recentXp as $tx): ?>
            <li class="activity-item">
              <span class="activity-item__icon">
                <?= match($tx['source']) {
                  'lesson'     => '📖',
                  'quiz'       => '📝',
                  'level_exam' => '🏆',
                  'streak'     => '🔥',
                  'badge'      => '🏅',
                  default      => '✦'
                } ?>
              </span>
              <span class="activity-item__desc"><?= htmlspecialchars($tx['description'] ?? $tx['source']) ?></span>
              <span class="activity-item__xp">+<?= $tx['amount'] ?> XP</span>
            </li>
            <?php endforeach; ?>
            <?php if (empty($recentXp)): ?>
              <li class="activity-item activity-item--empty">No hay actividad aún. ¡Empieza tu primera lección!</li>
            <?php endif; ?>
          </ul>
        </div>

        <!-- Badges -->
        <div class="widget">
          <h3 class="widget__title">Insignias <span class="badge-count"><?= count($badges) ?></span></h3>
          <?php if (!empty($badges)): ?>
          <div class="badges-grid">
            <?php foreach ($badges as $badge): ?>
            <div class="badge-item" title="<?= htmlspecialchars($badge['description']) ?>">
              <span class="badge-item__icon"><?= $badge['icon'] ?></span>
              <span class="badge-item__name"><?= htmlspecialchars($badge['name']) ?></span>
            </div>
            <?php endforeach; ?>
          </div>
          <?php else: ?>
          <p class="widget__empty">Completa módulos para ganar insignias.</p>
          <?php endif; ?>
        </div>

        <!-- Vocabulary SRS widget -->
        <div class="widget widget--vocab">
          <h3 class="widget__title">Vocabulario</h3>
          <div id="vocab-widget">
            <p class="widget__loading">Cargando...</p>
          </div>
          <a href="vocabulary.php" class="btn btn--outline btn--sm btn--full">Ver banco completo</a>
        </div>

      </aside>
    </div>
  </div>
</main>

<!-- XP award toast (shown via JS after quiz completion redirect) -->
<div id="xp-toast" class="xp-toast" aria-live="polite" hidden>
  <span class="xp-toast__icon">✦</span>
  <span class="xp-toast__msg"></span>
</div>

<script src="js/app.js"></script>
<script>
  // Pass PHP data to JS
  const APP = {
    userId:   <?= $userId ?>,
    totalXp:  <?= $xp ?>,
    rankName: <?= json_encode($rank['name']) ?>,
    rankNum:  <?= $rank['num'] ?>,
    rankPct:  <?= $rankPct ?>,
    streak:   <?= $streak ?>
  };
</script>
</body>
</html>
