<?php
/**
 * Router for PHP's built-in web server (`php -S`).
 *
 * Emulates the project's .htaccess: real files (static assets, standalone
 * scripts such as key.php / conn.php / lib.php) are served as-is, everything
 * else is handed to CodeIgniter's front controller (index.php).
 *
 * Local development / smoke-testing only — production uses Apache + .htaccess.
 */

$root = dirname(__DIR__);
$uri  = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$path = $root . $uri;

// Serve any existing file directly (built-in server executes .php itself).
// For those files PHP applies auto_prepend_file, so the mysqli->PostgreSQL
// shim loads exactly like it does under Apache.
if ($uri !== '/' && is_file($path)) {
    return false;
}

// Directory with an index.php? let the built-in server handle it.
if ($uri !== '/' && is_dir($path) && is_file(rtrim($path, '/') . '/index.php')) {
    return false;
}

// Fall through to the CodeIgniter front controller. PHP's built-in server does
// NOT apply auto_prepend_file to the router script (nor to files it requires),
// so load the shim explicitly here (it is idempotent). Under Apache the shim is
// loaded via auto_prepend_file for every request.
require_once $root . '/app/Compat/mysqli_pg.php';
$_SERVER['SCRIPT_FILENAME'] = $root . '/index.php';
$_SERVER['SCRIPT_NAME']     = '/index.php';
$_SERVER['PHP_SELF']        = '/index.php';
require $root . '/index.php';
