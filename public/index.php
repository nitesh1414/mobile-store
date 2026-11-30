<?php
declare(strict_types=1);

/**
 * MobiStock front controller.
 *
 * Every request enters here (Apache: .htaccess / nginx: try_files, PHP's
 * built-in server: router script). The router maps a path to a controller
 * action; controllers render views or return JSON.
 */

use MobiStock\Core\App;

// Start buffering before anything else can emit a byte. A stray newline or
// warning here would send headers early, and PHP cannot start a session after
// that: the CSRF token would then be regenerated on every request and every
// form would be rejected. bootstrap.php buffers too; this closes the gap for
// the front controller itself.
if (PHP_SAPI !== 'cli' && ob_get_level() === 0) {
    ob_start();
}

// public/ is an implementation detail, never part of the address: the app
// lives at the install directory (or at / when public/ is the document root).
// A request that still carries the segment gets one permanent redirect to the
// clean URL, so links and cookies stay in scope instead of 404ing. Requests
// that arrive already clean never enter this block.
$scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
$scriptDir = rtrim(str_replace('/index.php', '', $scriptName), '/');
$installBase = str_ends_with($scriptDir, '/public')
    ? substr($scriptDir, 0, -strlen('/public'))
    : $scriptDir;
$publicPrefix = $installBase . '/public';

$requestPath = parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH) ?: '/';

if ($requestPath === $publicPrefix || str_starts_with($requestPath, $publicPrefix . '/')) {
    $target = substr($requestPath, strlen($publicPrefix)) ?: '/';
    $query = parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_QUERY);
    header('Location: ' . $installBase . $target . ($query !== null ? '?' . $query : ''), true, 301);
    exit;
}

define('MOBISTOCK_START', microtime(true));
define('MOBISTOCK_ROOT', dirname(__DIR__));

require MOBISTOCK_ROOT . '/app/bootstrap.php';

$app = new App(MOBISTOCK_ROOT);
$app->handle()->send();
