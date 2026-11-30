<?php
declare(strict_types=1);

/**
 * Documented configuration surface. Values come from .env (see .env.example).
 * This file is reference documentation for operators; Config reads .env.
 */
return [
    'app' => [
        'env'      => 'APP_ENV            local | development | production',
        'url'      => 'APP_URL            absolute base URL, used in emails/exports',
        'timezone' => 'APP_TIMEZONE       Asia/Kolkata',
        'debug'    => 'APP_DEBUG          true shows stack traces on error pages',
    ],
    'database' => [
        'host'     => 'DB_HOST            127.0.0.1',
        'port'     => 'DB_PORT            3306',
        'name'     => 'DB_NAME            mobistock',
        'user'     => 'DB_USER            mobistock_app',
        'password' => 'DB_PASSWORD        secret',
        'socket'   => 'DB_SOCKET          optional, e.g. /var/run/mysqld/mysqld.sock',
        'driver'   => 'DB_DRIVER          pdo (default) | mysqli',
    ],
    'store' => [
        'name'     => 'STORE_NAME         MobiStock',
        'currency' => 'CURRENCY           INR',
        'gstin'    => 'STORE_GSTIN        27ABCDE1234F1Z5',
        'phone'    => 'STORE_PHONE        +91 90000 00000',
        'address'  => 'STORE_ADDRESS      12 Sitabuldi Main Road, Nagpur 440012',
        'invoice'  => 'INVOICE_PREFIX     INV',
        'low_stock' => 'LOW_STOCK_DEFAULT  5',
    ],
];
