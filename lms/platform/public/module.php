<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

$userId     = (int) $_SESSION['user_id'];
$moduleCode = trim($_GET['code'] ?? '');
$activeTab  = in_array($_GET['tab'] ?? '', ['lessons','quiz','results']) ? $_GET['tab'] : 'lessons';
$lessonId   = (int) ($_GET['lesson'] ?? 0);
$db         = db();

if (!$moduleCode) { header('Location: dashboard.php'); exit; }

// ---- Fetch module ----------------------------------------------------------
$stmt = $db->prepare(
    'SELECT m.*, l.code AS level_code, l.name AS level_name, l.color_hex
     FROM modules m JOIN levels l ON l.id = m.level_id
     WHERE m.code = ?'
);
$stmt->execute([$moduleCode]);
$module = $stmt->fetch();
if (!$module) { header('Location: dashboard.php'); exit; }

$moduleId = (int) $module['id'];

// ---- Fetch lessons ----------------------------------------------------------
$stmt = $db->prepare(
    'SELECT le.*, COALESCE(ulp.status, \'not_started\') AS user_status
     FROM lessons le
     LEFT JOIN user_lesson_progress ulp ON ulp.lesson_id = le.id AND ulp.user_id = ?
     WHERE le.module_id = ? AND le.is_published = TRUE
     ORDER BY le.order_position'
);
$stmt->execute([$userId, $moduleId]);
$lessons = $stmt->fetchAll();

// ---- Fetch module progress -------------------------------------------------
$stmt = $db->prepare(
    'SELECT * FROM user_module_progress WHERE user_id = ? AND module_id = ?'
);
$stmt->execute([$userId, $moduleId]);
$progress = $stmt->fetch();

// ---- Current lesson --------------------------------------------------------
$currentLesson = null;
if ($lessonId) {
    foreach ($lessons as $l) {
        if ((int)$l['id'] === $lessonId) { $currentLesson = $l; break; }
    }
}

// ---- Quiz questions (for quiz tab) -----------------------------------------
$quizQuestions = [];
if ($activeTab === 'quiz') {
    $stmt = $db->prepare(
        'SELECT q.id, q.question_text, q.question_type, q.points, q.audio_url,
                q.explanation, q.difficulty
         FROM questions q
         WHERE q.module_id = ? AND q.is_quiz_question = TRUE AND q.is_active = TRUE
         ORDER BY RANDOM()
         LIMIT ?'
    );
    $stmt->execute([$moduleId, (int)$module['quiz_questions']]);
    $quizQuestions = $stmt->fetchAll();

    // Fetch options for each question
    foreach ($quizQuestions as &$q) {
        $stmt = $db->prepare(
            'SELECT id, option_text, order_position FROM question_options
             WHERE question_id = ? ORDER BY order_position'
        );
        $stmt->execute([$q['id']]);
        $q['options'] = $stmt->fetchAll();
    }
    unset($q);
}

// ---- Past quiz attempts (for results tab) ----------------------------------
$attempts = [];
if ($activeTab === 'results') {
    $stmt = $db->prepare(
        'SELECT attempt_number, score_pct, passed, points_earned, points_possible,
                time_taken_sec, completed_at
         FROM quiz_attempts WHERE user_id = ? AND module_id = ?
         ORDER BY started_at DESC LIMIT 10'
    );
    $stmt->execute([$userId, $moduleId]);
    $attempts = $stmt->fetchAll();
}

// ---- Progress summary ------------------------------------------------------
$completedCount = 0;
foreach ($lessons as $l) {
    if ($l['user_status'] === 'completed') $completedCount++;
}
$totalLessons = count($lessons);
$progressPct  = $totalLessons > 0 ? round($completedCount / $totalLessons * 100) : 0;
$quizPassed   = (bool) ($progress['quiz_passed'] ?? false);
$quizBest     = (int)  ($progress['quiz_best_score'] ?? 0);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($module['code'] . ' — ' . $module['title']) ?> | Netcode Academy</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body class="module-page">

<!-- Navbar -->
<nav class="navbar">
  <a class="navbar__brand" href="dashboard.php">
    <span class="navbar__logo">⚡</span>
    <span class="navbar__name">Netcode Academy</span>
  </a>
  <div class="navbar__breadcrumb">
    <a href="level.php?code=<?= urlencode($module['level_code']) ?>"><?= htmlspecialchars($module['level_name']) ?></a>
    <span class="breadcrumb__sep">›</span>
    <span><?= htmlspecialchars($module['code']) ?></span>
  </div>
  <div class="navbar__right">
    <a class="btn btn--ghost btn--sm" href="dashboard.php">← Dashboard</a>
  </div>
</nav>

<!-- Module Header -->
<header class="module-header" style="--level-color: <?= htmlspecialchars($module['color_hex']) ?>">
  <div class="container">
    <div class="module-header__inner">
      <div class="module-header__info">
        <div class="module-header__meta">
          <span class="level-badge" style="background: color-mix(in srgb, var(--level-color) 20%, transparent); color: var(--level-color)">
            <?= htmlspecialchars($module['level_code']) ?>
          </span>
          <span class="module-code"><?= htmlspecialchars($module['code']) ?></span>
          <?php if ($quizPassed): ?>
            <span class="tag tag--success">✓ Completado</span>
          <?php elseif ($completedCount > 0): ?>
            <span class="tag tag--warning">En progreso</span>
          <?php endif; ?>
        </div>
        <h1 class="module-header__title"><?= htmlspecialchars($module['title']) ?></h1>
        <?php if ($module['description']): ?>
          <p class="module-header__desc"><?= htmlspecialchars($module['description']) ?></p>
        <?php endif; ?>
      </div>
      <div class="module-header__stats">
        <div class="mstat">
          <span class="mstat__val"><?= $completedCount ?>/<?= $totalLessons ?></span>
          <span class="mstat__lbl">Lecciones</span>
        </div>
        <div class="mstat">
          <span class="mstat__val"><?= $quizBest > 0 ? $quizBest . '%' : '—' ?></span>
          <span class="mstat__lbl">Mejor nota</span>
        </div>
        <div class="mstat">
          <span class="mstat__val">✦ <?= ($module['xp_per_lesson'] * $totalLessons) + (int)$module['xp_quiz_pass'] ?></span>
          <span class="mstat__lbl">XP disponible</span>
        </div>
      </div>
    </div>

    <!-- Progress bar -->
    <div class="module-progress-bar">
      <div class="module-progress-bar__fill" style="width: <?= $progressPct ?>%"></div>
    </div>
  </div>
</header>

<!-- Tab Navigation -->
<div class="tab-nav">
  <div class="container">
    <nav class="tab-nav__inner" role="tablist">
      <a class="tab-nav__tab <?= $activeTab === 'lessons' ? 'tab-nav__tab--active' : '' ?>"
         href="?code=<?= urlencode($moduleCode) ?>&tab=lessons" role="tab">
        📖 Lecciones
        <span class="tab-nav__badge"><?= $completedCount ?>/<?= $totalLessons ?></span>
      </a>
      <a class="tab-nav__tab <?= $activeTab === 'quiz' ? 'tab-nav__tab--active' : '' ?>"
         href="?code=<?= urlencode($moduleCode) ?>&tab=quiz" role="tab">
        📝 Quiz
        <?php if ($quizPassed): ?>
          <span class="tab-nav__badge tab-nav__badge--pass">✓</span>
        <?php endif; ?>
      </a>
      <a class="tab-nav__tab <?= $activeTab === 'results' ? 'tab-nav__tab--active' : '' ?>"
         href="?code=<?= urlencode($moduleCode) ?>&tab=results" role="tab">
        📊 Mis resultados
      </a>
    </nav>
  </div>
</div>

<!-- Main content -->
<main class="module-content">
  <div class="container">

    <!-- ============================================================
         TAB: LESSONS
    ============================================================ -->
    <?php if ($activeTab === 'lessons'): ?>

    <?php if ($currentLesson): ?>
    <!-- Individual lesson view -->
    <div class="lesson-view">
      <div class="lesson-view__header">
        <a href="?code=<?= urlencode($moduleCode) ?>&tab=lessons" class="btn btn--ghost btn--sm">← Volver</a>
        <span class="lesson-view__type"><?= ucfirst($currentLesson['content_type']) ?></span>
        <span class="lesson-view__title"><?= htmlspecialchars($currentLesson['title']) ?></span>
        <span class="lesson-view__xp">✦ <?= $currentLesson['xp_reward'] ?> XP</span>
      </div>

      <?php if ($currentLesson['audio_url']): ?>
      <div class="lesson-audio">
        <audio controls src="<?= htmlspecialchars($currentLesson['audio_url']) ?>">
          Tu navegador no soporta audio HTML5.
        </audio>
      </div>
      <?php endif; ?>

      <div class="lesson-body prose">
        <?= $currentLesson['content_body']
              ? $currentLesson['content_body']
              : '<p class="placeholder-content">El contenido de esta lección está disponible en el archivo de módulo correspondiente.</p>' ?>
      </div>

      <!-- Complete button -->
      <?php if ($currentLesson['user_status'] !== 'completed'): ?>
      <div class="lesson-complete-bar">
        <button
          class="btn btn--primary btn--lg"
          id="btn-complete-lesson"
          onclick="markLessonComplete(<?= $currentLesson['id'] ?>, <?= $moduleId ?>)"
        >
          ✓ Marcar como completada — obtener <?= $currentLesson['xp_reward'] ?> XP
        </button>
      </div>
      <?php else: ?>
      <div class="lesson-complete-bar lesson-complete-bar--done">
        <span>✓ Lección completada</span>
        <?php
          // Find next lesson
          $nextLesson = null;
          $found = false;
          foreach ($lessons as $l) {
              if ($found) { $nextLesson = $l; break; }
              if ((int)$l['id'] === (int)$currentLesson['id']) $found = true;
          }
        ?>
        <?php if ($nextLesson): ?>
          <a href="?code=<?= urlencode($moduleCode) ?>&lesson=<?= $nextLesson['id'] ?>"
             class="btn btn--primary">
            Siguiente lección →
          </a>
        <?php else: ?>
          <a href="?code=<?= urlencode($moduleCode) ?>&tab=quiz" class="btn btn--primary">
            Ir al Quiz →
          </a>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    </div>

    <?php else: ?>
    <!-- Lessons list -->
    <div class="lessons-list">
      <?php foreach ($lessons as $i => $lesson): ?>
      <?php
        $isCompleted  = $lesson['user_status'] === 'completed';
        $isLocked     = !$isCompleted && $i > 0 && $lessons[$i-1]['user_status'] !== 'completed';
        $iconMap      = ['reading'=>'📖','video'=>'🎬','dialogue'=>'💬','exercise'=>'✏️','pronunciation'=>'🎤','quiz'=>'📝'];
        $icon         = $iconMap[$lesson['content_type']] ?? '📖';
      ?>
      <div class="lesson-card <?= $isCompleted ? 'lesson-card--done' : ($isLocked ? 'lesson-card--locked' : '') ?>">
        <div class="lesson-card__num"><?= $i + 1 ?></div>
        <div class="lesson-card__icon"><?= $icon ?></div>
        <div class="lesson-card__info">
          <span class="lesson-card__title"><?= htmlspecialchars($lesson['title']) ?></span>
          <div class="lesson-card__meta">
            <span><?= ucfirst($lesson['content_type']) ?></span>
            <span>~<?= $lesson['duration_min'] ?? 15 ?> min</span>
            <span class="lesson-card__xp">✦ <?= $lesson['xp_reward'] ?> XP</span>
          </div>
        </div>
        <div class="lesson-card__action">
          <?php if ($isCompleted): ?>
            <span class="lesson-status lesson-status--done">✓</span>
            <a href="?code=<?= urlencode($moduleCode) ?>&lesson=<?= $lesson['id'] ?>"
               class="btn btn--ghost btn--sm">Repasar</a>
          <?php elseif ($isLocked): ?>
            <span class="lesson-status lesson-status--locked">🔒</span>
          <?php else: ?>
            <a href="?code=<?= urlencode($moduleCode) ?>&lesson=<?= $lesson['id'] ?>"
               class="btn btn--primary btn--sm">Comenzar →</a>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>

      <!-- Go to quiz banner (after all lessons done) -->
      <?php if ($completedCount === $totalLessons && !$quizPassed): ?>
      <div class="quiz-unlock-banner">
        <span class="quiz-unlock-banner__icon">🎯</span>
        <div>
          <strong>¡Todas las lecciones completadas!</strong>
          <p>Estás listo para el quiz del módulo. Necesitas 70% para aprobar.</p>
        </div>
        <a href="?code=<?= urlencode($moduleCode) ?>&tab=quiz" class="btn btn--primary">
          Hacer el Quiz →
        </a>
      </div>
      <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- ============================================================
         TAB: QUIZ
    ============================================================ -->
    <?php elseif ($activeTab === 'quiz'): ?>

    <?php if (empty($quizQuestions)): ?>
    <div class="empty-state">
      <span class="empty-state__icon">📝</span>
      <h3>No hay preguntas disponibles todavía.</h3>
      <p>El banco de preguntas para este módulo se está preparando.</p>
      <a href="?code=<?= urlencode($moduleCode) ?>&tab=lessons" class="btn btn--primary">Volver a lecciones</a>
    </div>
    <?php else: ?>

    <div class="quiz-container" id="quiz-container">

      <!-- Quiz intro screen -->
      <div class="quiz-screen" id="quiz-screen-intro">
        <div class="quiz-intro">
          <span class="quiz-intro__icon">📝</span>
          <h2>Quiz — <?= htmlspecialchars($module['code']) ?></h2>
          <p><?= htmlspecialchars($module['title']) ?></p>
          <ul class="quiz-rules">
            <li>📌 <strong><?= count($quizQuestions) ?></strong> preguntas</li>
            <li>🎯 Nota mínima para aprobar: <strong><?= $module['quiz_pass_score'] ?>%</strong></li>
            <li>✦ XP al aprobar: <strong><?= $module['xp_quiz_pass'] ?></strong> (perfect: <?= $module['xp_quiz_perfect'] ?>)</li>
            <li>🔄 Puedes repetir si no apruebas</li>
          </ul>
          <button class="btn btn--primary btn--lg" onclick="startQuiz()">Comenzar Quiz →</button>
        </div>
      </div>

      <!-- Quiz questions (rendered by JS) -->
      <div class="quiz-screen quiz-screen--hidden" id="quiz-screen-questions">
        <div class="quiz-progress-bar">
          <div class="quiz-progress-bar__fill" id="quiz-progress-fill"></div>
        </div>
        <div class="quiz-counter">
          Pregunta <span id="q-current">1</span> de <span id="q-total"><?= count($quizQuestions) ?></span>
        </div>

        <div id="quiz-question-area"></div>

        <div class="quiz-nav">
          <button class="btn btn--ghost" id="btn-prev" onclick="quizPrev()" disabled>← Anterior</button>
          <button class="btn btn--primary" id="btn-next" onclick="quizNext()">Siguiente →</button>
          <button class="btn btn--primary btn--hidden" id="btn-submit" onclick="submitQuizForm()">
            Enviar Quiz ✓
          </button>
        </div>
      </div>

      <!-- Quiz results screen -->
      <div class="quiz-screen quiz-screen--hidden" id="quiz-screen-results">
        <div class="quiz-results" id="quiz-results-content"></div>
      </div>

    </div><!-- /quiz-container -->

    <!-- Pass quiz data to JS -->
    <script>
    const QUIZ = {
      moduleId:  <?= $moduleId ?>,
      moduleCode: <?= json_encode($module['code']) ?>,
      passScore: <?= (int)$module['quiz_pass_score'] ?>,
      xpPass:    <?= (int)$module['xp_quiz_pass'] ?>,
      xpPerfect: <?= (int)$module['xp_quiz_perfect'] ?>,
      questions: <?= json_encode(array_map(function($q) {
          return [
              'id'      => (int)$q['id'],
              'text'    => $q['question_text'],
              'type'    => $q['question_type'],
              'points'  => (int)$q['points'],
              'options' => array_map(fn($o) => ['id'=>(int)$o['id'],'text'=>$o['option_text']], $q['options'] ?? []),
              'audio'   => $q['audio_url'] ?? null,
          ];
      }, $quizQuestions), JSON_UNESCAPED_UNICODE) ?>
    };
    </script>
    <?php endif; ?>

    <!-- ============================================================
         TAB: RESULTS
    ============================================================ -->
    <?php elseif ($activeTab === 'results'): ?>

    <?php if (empty($attempts)): ?>
    <div class="empty-state">
      <span class="empty-state__icon">📊</span>
      <h3>Sin intentos registrados.</h3>
      <p>Completa las lecciones y haz el quiz para ver tus resultados aquí.</p>
      <a href="?code=<?= urlencode($moduleCode) ?>&tab=lessons" class="btn btn--primary">Ver lecciones</a>
    </div>
    <?php else: ?>
    <div class="results-table-wrap">
      <h2 class="section-title">Historial de Quiz — <?= htmlspecialchars($module['code']) ?></h2>
      <table class="results-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Nota</th>
            <th>Estado</th>
            <th>Puntos</th>
            <th>Tiempo</th>
            <th>Fecha</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($attempts as $att): ?>
          <tr>
            <td><?= (int)$att['attempt_number'] ?></td>
            <td class="<?= $att['passed'] ? 'text-success' : 'text-danger' ?>">
              <strong><?= number_format((float)$att['score_pct'], 1) ?>%</strong>
            </td>
            <td>
              <?php if ($att['passed']): ?>
                <span class="tag tag--success">✓ Aprobado</span>
              <?php else: ?>
                <span class="tag tag--danger">✗ No aprobado</span>
              <?php endif; ?>
            </td>
            <td><?= (int)$att['points_earned'] ?> / <?= (int)$att['points_possible'] ?></td>
            <td>
              <?php
                $sec = (int)$att['time_taken_sec'];
                echo $sec > 0 ? floor($sec/60).'m '.($sec%60).'s' : '—';
              ?>
            </td>
            <td><?= $att['completed_at'] ? date('d/m/Y H:i', strtotime($att['completed_at'])) : '—' ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>

    <?php endif; ?>

  </div>
</main>

<!-- XP Toast -->
<div id="xp-toast" class="xp-toast" aria-live="polite" hidden>
  <span class="xp-toast__icon">✦</span>
  <span class="xp-toast__msg"></span>
</div>

<script src="js/app.js"></script>
<script src="js/quiz.js"></script>
<script>
  const APP = { userId: <?= $userId ?>, totalXp: 0, rankNum: 1 };

  async function markLessonComplete(lessonId, moduleId) {
    const btn = document.getElementById('btn-complete-lesson');
    if (btn) { btn.disabled = true; btn.textContent = 'Guardando...'; }

    const result = await completeLesson(lessonId);
    if (result && result.success) {
      setTimeout(() => window.location.reload(), 1200);
    } else {
      if (btn) { btn.disabled = false; btn.textContent = 'Intentar de nuevo'; }
    }
  }
</script>
</body>
</html>
