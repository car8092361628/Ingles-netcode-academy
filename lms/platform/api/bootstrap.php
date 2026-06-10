<?php
// API bootstrap — resolves config path for both Docker and local dev
$candidates = [
    '/var/www/config',
    __DIR__ . '/../config',
];
$configDir = null;
foreach ($candidates as $c) {
    if (is_dir($c)) { $configDir = $c; break; }
}
if (!$configDir) { http_response_code(500); die('Config not found'); }

require_once $configDir . '/config.php';
require_once $configDir . '/database.php';
