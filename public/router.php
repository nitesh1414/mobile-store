<?php
declare(strict_types=1);

/**
 * Router for PHP's built-in server.
 *
 *   php -S localhost:80 -t public public/router.php
 *
 * The built-in server has no mod_rewrite, so without this every pretty URL
 * (/login, /sales/12) would 404. Existing files are returned untouched; the
 * rest are handed to the front controller, which is exactly what Apache's
 * .htaccess does in production.
 */

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = __DIR__ . $path;

if ($path !== '/' && is_file($file)) {
    return false; // let the server stream the asset itself
}

require __DIR__ . '/index.php';
