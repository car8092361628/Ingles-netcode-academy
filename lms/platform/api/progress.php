<?php
/**
 * API: progress.php
 * Handles lesson completion and module progress updates.
 * POST JSON { action, user_id, lesson_id | module_id }
 */
require_once __DIR__ . '/bootstrap.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$body   = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $body['action'] ?? '';
$userId = (int) ($body['user_id'] ?? 0);

if (!$userId) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'user_id required']);
    exit;
}

$db = db();

try {
    switch ($action) {

        // ---- Mark a lesson as completed --------------------------------
        case 'complete_lesson':
            $lessonId = (int) ($body['lesson_id'] ?? 0);
            if (!$lessonId) throw new InvalidArgumentException('lesson_id required');

            // Fetch lesson info
            $stmt = $db->prepare('SELECT id, module_id, xp_reward FROM lessons WHERE id = ?');
            $stmt->execute([$lessonId]);
            $lesson = $stmt->fetch();
            if (!$lesson) throw new RuntimeException('Lesson not found');

            // Check if already completed
            $stmt = $db->prepare(
                'SELECT id FROM user_lesson_progress WHERE user_id = ? AND lesson_id = ? AND status = \'completed\''
            );
            $stmt->execute([$userId, $lessonId]);
            if ($stmt->fetch()) {
                echo json_encode(['success' => true, 'xp_awarded' => 0, 'message' => 'Already completed']);
                exit;
            }

            $db->beginTransaction();

            // Upsert lesson progress
            $db->prepare(
                'INSERT INTO user_lesson_progress (user_id, lesson_id, status, completed_at)
                 VALUES (?, ?, \'completed\', NOW())
                 ON CONFLICT (user_id, lesson_id) DO UPDATE
                 SET status = \'completed\', completed_at = NOW()'
            )->execute([$userId, $lessonId]);

            // Count lessons completed in this module
            $stmt = $db->prepare(
                'SELECT COUNT(*) AS cnt FROM user_lesson_progress ulp
                 JOIN lessons l ON l.id = ulp.lesson_id
                 WHERE ulp.user_id = ? AND l.module_id = ? AND ulp.status = \'completed\''
            );
            $stmt->execute([$userId, $lesson['module_id']]);
            $completedCount = (int) $stmt->fetchColumn();

            // Get total lessons in module
            $stmt = $db->prepare('SELECT total_lessons FROM modules WHERE id = ?');
            $stmt->execute([$lesson['module_id']]);
            $totalLessons = (int) $stmt->fetchColumn();

            $newStatus = $completedCount >= $totalLessons ? 'in_progress' : 'in_progress';

            // Upsert module progress
            $db->prepare(
                'INSERT INTO user_module_progress (user_id, module_id, status, lessons_completed, started_at, updated_at)
                 VALUES (?, ?, ?, ?, NOW(), NOW())
                 ON CONFLICT (user_id, module_id) DO UPDATE
                 SET lessons_completed = ?,
                     status = CASE WHEN user_module_progress.status = \'completed\' THEN \'completed\' ELSE ? END,
                     updated_at = NOW()'
            )->execute([
                $userId, $lesson['module_id'], $newStatus, $completedCount,
                $completedCount, $newStatus
            ]);

            // Award XP
            $xp = (int) $lesson['xp_reward'];
            $stmt = $db->prepare(
                'SELECT award_xp(?, ?, \'lesson\', ?, ?)'
            );
            $stmt->execute([$userId, $xp, $lessonId, 'Lección completada']);

            // Update streak
            $db->prepare('SELECT update_streak(?)')->execute([$userId]);

            $db->commit();

            echo json_encode(['success' => true, 'xp_awarded' => $xp, 'lessons_completed' => $completedCount]);
            break;

        // ---- Get module progress summary --------------------------------
        case 'get_module_progress':
            $moduleId = (int) ($body['module_id'] ?? 0);
            if (!$moduleId) throw new InvalidArgumentException('module_id required');

            $stmt = $db->prepare(
                'SELECT ump.*, m.title, m.total_lessons, m.quiz_questions, m.quiz_pass_score
                 FROM user_module_progress ump
                 JOIN modules m ON m.id = ump.module_id
                 WHERE ump.user_id = ? AND ump.module_id = ?'
            );
            $stmt->execute([$userId, $moduleId]);
            $progress = $stmt->fetch();

            echo json_encode(['success' => true, 'progress' => $progress ?: null]);
            break;

        // ---- Get full dashboard data --------------------------------
        case 'get_dashboard':
            $stmt = $db->prepare('SELECT * FROM v_student_overview WHERE user_id = ?');
            $stmt->execute([$userId]);
            $overview = $stmt->fetch();

            $stmt = $db->prepare('SELECT * FROM v_level_progress WHERE user_id = ? ORDER BY order_position');
            $stmt->execute([$userId]);
            $levels = $stmt->fetchAll();

            echo json_encode(['success' => true, 'overview' => $overview, 'levels' => $levels]);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Unknown action']);
    }

} catch (InvalidArgumentException $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
} catch (Exception $e) {
    if ($db->inTransaction()) $db->rollBack();
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Server error']);
    error_log($e->getMessage());
}
