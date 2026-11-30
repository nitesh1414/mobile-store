<?php
declare(strict_types=1);

/**
 * Bootstrapping: autoloader, configuration, helpers, error handling.
 * No external dependencies -- this application runs on a stock PHP 8.1+ build.
 */

// Buffer everything from the first line. Any stray byte before session_start()
// — a warning, a byte-order mark in some included file, a blank line after a
// closing tag — would otherwise force PHP to send headers early, and a session
// cannot start after that. The buffer makes such output harmless instead of
// turning it into "every form submission is rejected".
if (PHP_SAPI !== 'cli' && ob_get_level() === 0) {
    ob_start();
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'MobiStock\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = __DIR__ . '/' . $relative . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require_once __DIR__ . '/Core/helpers.php';

if (PHP_SAPI !== 'cli') {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
} else {
    ini_set('display_errors', '1');
}

$storageDir = MOBISTOCK_ROOT . '/storage';
foreach (['/logs', '/cache', '/sessions'] as $sub) {
    $dir = $storageDir . $sub;
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
}

$logDir = $storageDir . '/logs';
if (is_dir($logDir) && is_writable($logDir)) {
    ini_set('error_log', $logDir . '/php-error.log');
}

// Keep sessions out of PHP's shared default directory when ours is usable.
// Done here, before anything starts a session: changing the save path once a
// session exists does nothing, and some SAPI builds abort on the attempt.
$sessionDir = $storageDir . '/sessions';
if (is_dir($sessionDir) && is_writable($sessionDir)) {
    ini_set('session.save_path', $sessionDir);
}

MobiStock\Core\Config::boot(MOBISTOCK_ROOT);

// Keep PHP's clock aligned with the store's timezone.
date_default_timezone_set((string) MobiStock\Core\Config::get('APP_TIMEZONE', 'Asia/Kolkata'));
mb_internal_encoding('UTF-8');
