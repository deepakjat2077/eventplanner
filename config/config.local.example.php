<?php
/**
 * Optional per-machine overrides.
 *
 * Copy to config/config.local.php (git-ignored) only if this machine needs
 * something other than the defaults — a database password, say. Anything you
 * leave out falls back to the environment variables, then to the defaults in
 * config.php.
 */

declare(strict_types=1);

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'eventplanner');
define('DB_USER', 'root');
define('DB_PASS', '');

define('APP_DEBUG', true);
