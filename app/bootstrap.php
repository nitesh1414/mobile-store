<?php
declare(strict_types=1);

/**
 * Bootstrapping: autoloader, configuration, helpers, error handling.
 * No external dependencies -- this application runs on a stock PHP 8.1+ build.
 */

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

$logDir = MOBISTOCK_ROOT . '/storage/logs';
if (is_dir($logDir) && is_writable($logDir)) {
    ini_set('error_log', $logDir . '/php-error.log');
}

MobiStock\Core\Config::boot(MOBISTOCK_ROOT);

// Keep PHP's clock aligned with the store's timezone.
date_default_timezone_set((string) MobiStock\Core\Config::get('APP_TIMEZONE', 'Asia/Kolkata'));
mb_internal_encoding('UTF-8');
