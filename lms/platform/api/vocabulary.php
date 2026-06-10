<?php
/**
 * API: vocabulary.php
 * GET  ?user_id=X&limit=5  → returns due SRS words
 * POST { user_id, word_id, quality (0-5) } → updates SRS schedule (SM-2)
 */
require_once __DIR__ . '/bootstrap.php';

header('Content-Type: application/json');

$db = db();

// ---- GET: fetch due words -------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $userId = (int) ($_GET['user_id'] ?? 0);
    $limit  = min((int) ($_GET['limit'] ?? 5), 20);

    if (!$userId) { echo json_encode(['success'=>false,'error'=>'user_id required']); exit; }

    $stmt = $db->prepare(
        'SELECT id, word, translation, level_code, repetitions
         FROM vocabulary_progress
         WHERE user_id = ? AND due_date <= CURRENT_DATE
         ORDER BY due_date ASC, repetitions ASC
         LIMIT ?'
    );
    $stmt->execute([$userId, $limit]);
    $words = $stmt->fetchAll();

    // Total due count
    $stmt = $db->prepare('SELECT COUNT(*) FROM vocabulary_progress WHERE user_id = ? AND due_date <= CURRENT_DATE');
    $stmt->execute([$userId]);
    $dueCount = (int) $stmt->fetchColumn();

    echo json_encode(['success' => true, 'due' => $dueCount, 'words' => $words]);
    exit;
}

// ---- POST: update SRS schedule (SM-2 algorithm) --------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body    = json_decode(file_get_contents('php://input'), true) ?? [];
    $userId  = (int)   ($body['user_id'] ?? 0);
    $wordId  = (int)   ($body['word_id'] ?? 0);
    $quality = (int)   ($body['quality'] ?? 0); // 0-5

    if (!$userId || !$wordId) {
        http_response_code(400);
        echo json_encode(['success'=>false,'error'=>'user_id and word_id required']);
        exit;
    }

    $quality = max(0, min(5, $quality));

    $stmt = $db->prepare('SELECT * FROM vocabulary_progress WHERE id = ? AND user_id = ?');
    $stmt->execute([$wordId, $userId]);
    $word = $stmt->fetch();

    if (!$word) {
        http_response_code(404);
        echo json_encode(['success'=>false,'error'=>'Word not found']);
        exit;
    }

    // SM-2 algorithm
    $reps       = (int)   $word['repetitions'];
    $ef         = (float) $word['ease_factor'];
    $interval   = (int)   $word['interval_days'];

    if ($quality < 3) {
        // Failed — reset
        $reps     = 0;
        $interval = 1;
    } else {
        if ($reps === 0)      { $interval = 1; }
        elseif ($reps === 1)  { $interval = 6; }
        else                  { $interval = (int) round($interval * $ef); }
        $reps++;
    }

    // Update ease factor (min 1.3)
    $ef = max(1.3, $ef + 0.1 - (5 - $quality) * (0.08 + (5 - $quality) * 0.02));
    $nextDate = date('Y-m-d', strtotime("+{$interval} days"));

    $db->prepare(
        'UPDATE vocabulary_progress
         SET repetitions = ?, ease_factor = ?, interval_days = ?, due_date = ?, last_reviewed = NOW()
         WHERE id = ? AND user_id = ?'
    )->execute([$reps, round($ef, 2), $interval, $nextDate, $wordId, $userId]);

    // Award small XP for vocab review
    $db->prepare('SELECT award_xp(?, 5, \'vocabulary\', ?, ?)')->execute([$userId, $wordId, 'Vocabulario revisado']);

    echo json_encode(['success' => true, 'next_review' => $nextDate, 'interval_days' => $interval]);
    exit;
}

http_response_code(405);
echo json_encode(['success' => false, 'error' => 'Method not allowed']);
