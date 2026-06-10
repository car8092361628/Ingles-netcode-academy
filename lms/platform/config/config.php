<?php
/**
 * Netcode Academy LMS — Application configuration
 */

define('APP_NAME',    'Netcode Academy');
define('APP_VERSION', '1.0.0');
define('BASE_URL',    getenv('BASE_URL') ?: 'http://localhost:8080');
define('SESSION_NAME', 'netcode_lms');

// XP rank thresholds (must match schema.sql award_xp() function)
define('XP_RANKS', [
    ['min' =>     0, 'max' =>   499, 'name' => 'Digital Learner',  'num' => 1],
    ['min' =>   500, 'max' =>  1499, 'name' => 'Code Apprentice',  'num' => 2],
    ['min' =>  1500, 'max' =>  2999, 'name' => 'Script Junior',    'num' => 3],
    ['min' =>  3000, 'max' =>  5499, 'name' => 'Debug Specialist', 'num' => 4],
    ['min' =>  5500, 'max' =>  8499, 'name' => 'Network Engineer', 'num' => 5],
    ['min' =>  8500, 'max' => 11999, 'name' => 'Security Analyst', 'num' => 6],
    ['min' => 12000, 'max' => 15499, 'name' => 'Cloud Architect',  'num' => 7],
    ['min' => 15500, 'max' => 18499, 'name' => 'DevOps Senior',    'num' => 8],
    ['min' => 18500, 'max' => 20799, 'name' => 'Tech Lead',        'num' => 9],
    ['min' => 20800, 'max' => PHP_INT_MAX, 'name' => 'English Master C2', 'num' => 10],
]);

// Level accent colors (matches DB seed)
define('LEVEL_COLORS', [
    'A1' => '#10B981', 'A2' => '#3B82F6',
    'B1' => '#8B5CF6', 'B2' => '#F59E0B',
    'C1' => '#EF4444', 'C2' => '#EC4899',
]);

session_name(SESSION_NAME);
session_start();

/**
 * Redirect if not authenticated.
 */
function require_auth(): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/index.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

/**
 * Return rank info for a given XP total.
 */
function get_rank(int $xp): array {
    foreach (array_reverse(XP_RANKS) as $rank) {
        if ($xp >= $rank['min']) return $rank;
    }
    return XP_RANKS[0];
}

/**
 * XP to next rank.
 */
function xp_to_next_rank(int $xp): int {
    foreach (XP_RANKS as $rank) {
        if ($xp < $rank['max']) return $rank['max'] - $xp + 1;
    }
    return 0;
}
