<?php
/**
 * Netcode Academy LMS — PostgreSQL connection (PDO)
 * Copy this file to config/database.local.php and set real credentials.
 * Never commit real credentials to version control.
 */

define('DB_HOST',   getenv('DB_HOST')   ?: 'localhost');
define('DB_PORT',   getenv('DB_PORT')   ?: '5432');
define('DB_NAME',   getenv('DB_NAME')   ?: 'netcode_academy');
define('DB_USER',   getenv('DB_USER')   ?: 'lms_user');
define('DB_PASS',   getenv('DB_PASS')   ?: 'change_this_password');
define('DB_SCHEMA', 'public');

/**
 * Returns a singleton PDO connection.
 */
function db(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $dsn = sprintf(
        'pgsql:host=%s;port=%s;dbname=%s;options=--search_path=%s',
        DB_HOST, DB_PORT, DB_NAME, DB_SCHEMA
    );

    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    return $pdo;
}
