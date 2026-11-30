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

define('MOBISTOCK_START', microtime(true));
define('MOBISTOCK_ROOT', dirname(__DIR__));

require MOBISTOCK_ROOT . '/app/bootstrap.php';

$app = new App(MOBISTOCK_ROOT);
$app->handle()->send();
