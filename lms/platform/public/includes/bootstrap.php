<?php
/**
 * Bootstrap: resolves correct paths whether running in Docker (/var/www)
 * or via PHP built-in server (project root).
 * Include this instead of requiring config files directly.
 */

// Docker maps config/ to /var/www/config
// Local dev maps it to   <project>/lms/platform/config
$candidates = [
    '/var/www/config',                       // Docker
    __DIR__ . '/../../config',               // Local: public/includes/ → platform/config
];

$configDir = null;
foreach ($candidates as $c) {
    if (is_dir($c)) { $configDir = $c; break; }
}

if (!$configDir) {
    http_response_code(500);
    die('Configuration directory not found.');
}

require_once $configDir . '/config.php';
require_once $configDir . '/database.php';
