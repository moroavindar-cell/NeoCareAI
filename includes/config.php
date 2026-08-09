<?php
/**
 * includes/config.php
 * App-wide constants and bootstrap. Wire up your DB connection here.
 */
declare(strict_types=1);

define('APP_NAME', 'NeoCare AI');
define('BASE_PATH', dirname(__DIR__));

// Example DB config — replace with real credentials via environment variables.
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'neocare_ai');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
