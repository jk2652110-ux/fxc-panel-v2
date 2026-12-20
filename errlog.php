<?php
// TEMPORARY diagnostic endpoint - remove before finishing.
header('Content-Type: text/plain; charset=utf-8');

echo "=== ENV ===\n";
foreach (['CI_ENVIRONMENT', 'APP_BASE_URL', 'DATABASE_URL'] as $k) {
    $g = getenv($k);
    printf("%-18s getenv=%s | _SERVER=%s | _ENV=%s\n", $k,
        var_export($g === false ? '(false)' : $g, true),
        var_export($_SERVER[$k] ?? '(unset)', true),
        var_export($_ENV[$k] ?? '(unset)', true));
}
echo 'ENVIRONMENT=' . (defined('ENVIRONMENT') ? ENVIRONMENT : '(not loaded)') . "\n";
echo 'PHP=' . PHP_VERSION . "\n";
echo 'display_errors=' . ini_get('display_errors') . "\n";

echo "\n=== LOGS ===\n";
$dir = __DIR__ . '/writable/logs';
$files = is_dir($dir) ? glob($dir . '/*.log') : [];
if (!$files) {
    echo "(no log files)\n";
}
foreach ($files as $f) {
    echo "--- " . basename($f) . " (" . filesize($f) . " bytes) ---\n";
    $lines = file($f, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach (array_slice($lines, -60) as $l) {
        echo $l . "\n";
    }
}
