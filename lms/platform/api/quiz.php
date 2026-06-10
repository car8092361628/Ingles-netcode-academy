<?php
/**
 * API: quiz.php
 * POST { user_id, module_id, answers: [{question_id, answer, option_id}] }
 * Returns: { success, score_pct, passed, xp_awarded, attempt_id, results[] }
 */
require_once __DIR__ . '/bootstrap.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$body     = json_decode(file_get_contents('php://input'), true) ?? [];
$userId   = (int)  ($body['user_id']   ?? 0);
$moduleId = (int)  ($body['module_id'] ?? 0);
$answers  = (array)($body['answers']   ?? []);

if (!$userId || !$moduleId || empty($answers)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'user_id, module_id, and answers required']);
    exit;
}

$db = db();

try {
    // Fetch module info
    $stmt = $db->prepare('SELECT * FROM modules WHERE id = ?');
    $stmt->execute([$moduleId]);
    $module = $stmt->fetch();
    if (!$module) throw new RuntimeException('Module not found');

    // Get previous attempt count
    $stmt = $db->prepare('SELECT COUNT(*) FROM quiz_attempts WHERE user_id = ? AND module_id = ?');
    $stmt->execute([$userId, $moduleId]);
    $attemptNum = (int) $stmt->fetchColumn() + 1;

    $db->beginTransaction();

    // Create attempt record
    $stmt = $db->prepare(
        'INSERT INTO quiz_attempts (user_id, module_id, attempt_number, started_at)
         VALUES (?, ?, ?, NOW()) RETURNING id'
    );
    $stmt->execute([$userId, $moduleId, $attemptNum]);
    $attemptId = (int) $stmt->fetchColumn();

    // Grade each answer
    $totalPoints  = 0;
    $earnedPoints = 0;
    $results      = [];

    foreach ($answers as $ans) {
        $questionId = (int) ($ans['question_id'] ?? 0);
        $optionId   = isset($ans['option_id']) ? (int) $ans['option_id'] : null;
        $userAnswer = $ans['answer'] ?? null;

        if (!$questionId) continue;

        // Fetch question
        $stmt = $db->prepare('SELECT id, question_type, points, explanation FROM questions WHERE id = ?');
        $stmt->execute([$questionId]);
        $q = $stmt->fetch();
        if (!$q) continue;

        $totalPoints += (int) $q['points'];
        $isCorrect    = false;
        $pointsEarned = 0;

        if ($q['question_type'] === 'multiple_choice' && $optionId) {
            // Check if selected option is correct
            $stmt = $db->prepare('SELECT is_correct FROM question_options WHERE id = ? AND question_id = ?');
            $stmt->execute([$optionId, $questionId]);
            $opt = $stmt->fetch();
            $isCorrect = $opt && (bool) $opt['is_correct'];
        } elseif ($userAnswer !== null) {
            // For fill-blank / transformation: fetch correct answer(s)
            $stmt = $db->prepare(
                'SELECT option_text FROM question_options WHERE question_id = ? AND is_correct = TRUE LIMIT 5'
            );
            $stmt->execute([$questionId]);
            $correctOptions = $stmt->fetchAll(PDO::FETCH_COLUMN);

            $normalized = strtolower(trim($userAnswer));
            foreach ($correctOptions as $correct) {
                if ($normalized === strtolower(trim($correct))) {
                    $isCorrect = true;
                    break;
                }
            }
        }

        if ($isCorrect) {
            $pointsEarned = (int) $q['points'];
            $earnedPoints += $pointsEarned;
        }

        // Save answer
        $db->prepare(
            'INSERT INTO quiz_answers (attempt_id, question_id, user_answer, selected_option, is_correct, points_earned)
             VALUES (?, ?, ?, ?, ?, ?)'
        )->execute([$attemptId, $questionId, $userAnswer, $optionId, $isCorrect, $pointsEarned]);

        $results[] = [
            'question_id'  => $questionId,
            'is_correct'   => $isCorrect,
            'points_earned'=> $pointsEarned,
            'explanation'  => $q['explanation'],
        ];
    }

    // Calculate score
    $scorePct = $totalPoints > 0 ? round($earnedPoints / $totalPoints * 100, 2) : 0;
    $passed   = $scorePct >= (int) $module['quiz_pass_score'];

    // Finalize attempt
    $db->prepare(
        'UPDATE quiz_attempts
         SET score_pct = ?, points_earned = ?, points_possible = ?, passed = ?, completed_at = NOW()
         WHERE id = ?'
    )->execute([$scorePct, $earnedPoints, $totalPoints, $passed, $attemptId]);

    // XP calculation
    $xpAwarded = 0;
    if ($passed) {
        $xpAwarded = $scorePct >= 100
            ? (int) $module['xp_quiz_perfect']
            : (int) $module['xp_quiz_pass'];

        // Award XP
        $db->prepare('SELECT award_xp(?, ?, \'quiz\', ?, ?)')->execute([
            $userId, $xpAwarded, $moduleId,
            sprintf('Quiz %s — %.0f%%', $module['code'], $scorePct)
        ]);

        // Update module progress
        $stmt = $db->prepare(
            'SELECT quiz_best_score FROM user_module_progress WHERE user_id = ? AND module_id = ?'
        );
        $stmt->execute([$userId, $moduleId]);
        $existing = $stmt->fetch();

        if ($existing) {
            $newBest = max((int) $existing['quiz_best_score'], (int) $scorePct);
            $db->prepare(
                'UPDATE user_module_progress
                 SET quiz_passed = TRUE, quiz_best_score = ?, quiz_attempts_count = quiz_attempts_count + 1,
                     xp_earned = xp_earned + ?,
                     status = \'completed\', completed_at = NOW(), updated_at = NOW()
                 WHERE user_id = ? AND module_id = ?'
            )->execute([$newBest, $xpAwarded, $userId, $moduleId]);
        } else {
            $db->prepare(
                'INSERT INTO user_module_progress
                 (user_id, module_id, status, quiz_passed, quiz_best_score, quiz_attempts_count, xp_earned, completed_at, updated_at)
                 VALUES (?, ?, \'completed\', TRUE, ?, 1, ?, NOW(), NOW())'
            )->execute([$userId, $moduleId, (int)$scorePct, $xpAwarded]);
        }
    } else {
        // Failed attempt: update count only
        $db->prepare(
            'INSERT INTO user_module_progress (user_id, module_id, status, quiz_attempts_count, updated_at)
             VALUES (?, ?, \'in_progress\', 1, NOW())
             ON CONFLICT (user_id, module_id) DO UPDATE
             SET quiz_attempts_count = user_module_progress.quiz_attempts_count + 1, updated_at = NOW()'
        )->execute([$userId, $moduleId]);
    }

    // Update streak
    $db->prepare('SELECT update_streak(?)')->execute([$userId]);

    $db->commit();

    echo json_encode([
        'success'    => true,
        'attempt_id' => $attemptId,
        'score_pct'  => $scorePct,
        'passed'     => $passed,
        'xp_awarded' => $xpAwarded,
        'results'    => $results,
        'pass_score' => (int) $module['quiz_pass_score'],
    ]);

} catch (Exception $e) {
    if ($db->inTransaction()) $db->rollBack();
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Server error']);
    error_log($e->getMessage());
}
